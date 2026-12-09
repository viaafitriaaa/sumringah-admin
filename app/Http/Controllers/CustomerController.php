<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Customer\Cart;
use App\Services\Customer\Catalog;
use App\Services\Customer\Midtrans;
use App\Services\Customer\MidtransPayments;
use App\Services\Customer\MidtransUnavailable;
use App\Services\Customer\Ordering;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function __construct(
        private Catalog $catalog,
        private Cart $cart,
        private Ordering $ordering,
        private Midtrans $midtrans,
        private MidtransPayments $payments,
    ) {}

    public function home(Request $request): View
    {
        $code = $request->query('meja');

        return $this->page($request, 'home', ['suggestedTable' => is_string($code) ? mb_substr($code, 0, 255) : null]);
    }

    public function catalog(Request $request, ?string $category = null): View
    {
        return $this->page($request, 'catalog', function (array $customer) use ($category): array {
            abort_if($category !== null && !isset($customer['categories'][$category]), 404);

            return ['category' => $category ?? array_key_first($customer['categories'])];
        });
    }

    public function item(Request $request, string $item): View
    {
        return $this->page($request, 'item', function (array $customer) use ($request, $item): array {
            abort_unless(isset($customer['items'][$item]), 404);
            $category = $customer['items'][$item]['category'];
            $back = match ($request->query('dari')) {
                'pesanan' => route('customer.cart'),
                'beranda' => route('customer.home'),
                default => route('customer.catalog', $category),
            };

            return ['item' => $customer['items'][$item], 'back' => $back];
        });
    }

    public function table(Request $request): RedirectResponse
    {
        $input = $request->validate(['code' => 'required|string|max:255']);
        $this->cart->selectTable($request->session(), $input['code']);

        return redirect()->route('customer.home')->with('customer_notice', 'Nomor meja sudah dipilih.');
    }

    public function scanTable(Request $request, string $token): RedirectResponse
    {
        $table = Meja::query()->where('qr_token', $token)->first();
        if (!$table) {
            return redirect()->route('customer.home')->withErrors(['cart' => 'QR meja sudah tidak aktif. Tanyakan kode meja kepada pegawai.']);
        }

        try {
            $this->cart->selectTableRecord($request->session(), $table);
        } catch (ValidationException $exception) {
            return redirect()->route('customer.home')->withErrors($exception->errors());
        }

        return redirect()->route('customer.catalog')->with('customer_notice', 'Meja '.$table->kode_meja.' sudah dipilih.');
    }

    public function cart(Request $request): View
    {
        return $this->page($request, 'cart');
    }

    public function cartState(Request $request): JsonResponse
    {
        return response()->json($this->cart->state($request->session()));
    }

    public function updateCart(Request $request): JsonResponse
    {
        $input = $request->validate([
            'action' => ['required', Rule::in(['item', 'quantity', 'remove', 'details'])],
            'menu' => 'required_if:action,item|integer|min:1',
            'line' => 'required_if:action,quantity,remove|nullable|uuid',
            'quantity' => 'required_if:action,item,quantity|integer|min:1|max:99',
            'options' => 'nullable|array|max:20',
            'options.*' => 'integer|min:0|max:99',
            'note' => 'nullable|string|max:160',
            'type' => ['nullable', Rule::in(['dine-in', 'takeaway'])],
        ]);

        return response()->json($this->cart->change($request->session(), $input));
    }

    public function checkout(Request $request): View
    {
        return $this->page($request, 'checkout', ['provider' => $this->checkoutProvider()]);
    }

    public function storeOrder(Request $request): JsonResponse
    {
        $input = $request->validate([
            'checkout_key' => 'required|uuid',
            'quote' => 'required|string|size:64',
            'name' => 'required|string|min:2|max:80',
            'phone' => ['bail', 'nullable', 'string', 'max:24', 'regex:/^\+?[\d ()-]+$/', function ($attribute, $value, $fail) {
                $length = strlen(preg_replace('/\D/', '', $value));
                if ($length < 8 || $length > 15) {
                    $fail('Masukkan nomor ponsel 8–15 digit.');
                }
            }],
            'email' => 'nullable|email:rfc|max:100',
            'payment' => ['required', Rule::in(['qris'])],
            'consent' => 'accepted',
        ]);

        $provider = $this->checkoutProvider();
        abort_unless($provider, 503, 'Pembayaran belum tersedia.');
        $order = $this->ordering->place($request->session(), $input, $provider);
        if ($order->payment?->provider === Payment::MIDTRANS) {
            try {
                $this->payments->sync($order, allowCharge: true);
            } catch (MidtransUnavailable $failure) {
                // The saved order is still recoverable from its payment page with the same number.
                $this->logPaymentFailure($order, $failure);
            }
        }

        return response()->json(['url' => route('customer.payment', $order->number)]);
    }

    public function payment(Request $request, string $number): View|RedirectResponse
    {
        $order = $this->ordering->owned($request->session(), $number)->load('payment');
        if ($order->status !== Order::AWAITING) {
            return redirect()->route($order->status === Order::CONFIRMED ? 'customer.success' : 'customer.order', $number);
        }

        return $this->page($request, 'payment', [
            'order' => $order,
            'simulation' => $this->ordering->simulationEnabled() && $order->payment?->provider === Payment::SIMULATION,
            'sandbox' => $order->payment?->provider === Payment::MIDTRANS && $this->midtrans->ready(),
            'framedQr' => $this->midtrans->isFramedQrUrl($order->payment?->qr_url),
        ]);
    }

    public function downloadPaymentQr(Request $request, string $number): Response
    {
        $order = $this->ordering->owned($request->session(), $number)->load('payment');
        $payment = $order->payment;
        abort_unless($order->status === Order::AWAITING && $payment?->provider === Payment::MIDTRANS
            && $payment->status === 'pending' && $payment->qr_url && !$payment->expires_at?->isPast(), 404);

        try {
            $image = $this->midtrans->downloadQr($payment->qr_url);
        } catch (MidtransUnavailable $failure) {
            $this->logPaymentFailure($order, $failure);
            abort(503, 'QRIS belum dapat diunduh. Coba lagi.');
        }

        return response($image, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="QRIS-'.$order->number.'.png"',
        ]);
    }

    public function paymentStatus(Request $request, string $number): JsonResponse
    {
        $order = $this->ordering->owned($request->session(), $number);
        try {
            $payment = $this->payments->sync($order, allowCharge: $request->boolean('retry'));
        } catch (MidtransUnavailable $failure) {
            $this->logPaymentFailure($order, $failure);

            return response()->json(['message' => 'Status Midtrans belum tersedia. Coba cek kembali.'], 503);
        }

        return response()->json([
            'qrUrl' => $payment->qr_url,
            'framedQr' => $this->midtrans->isFramedQrUrl($payment->qr_url),
            'expiresAt' => $payment->expires_at?->toIso8601String(),
            'redirect' => match ($payment->status) {
                'paid' => route('customer.success', $number),
                'cancelled' => route('customer.order', $number),
                default => null,
            },
        ]);
    }

    public function pay(Request $request, string $number): RedirectResponse
    {
        $order = $this->ordering->owned($request->session(), $number);
        $this->ordering->resolveSimulation($order, true);

        return redirect()->route($order->refresh()->status === Order::CONFIRMED ? 'customer.success' : 'customer.order', $number);
    }

    public function cancel(Request $request, string $number): RedirectResponse
    {
        $order = $this->ordering->owned($request->session(), $number);
        if ($order->payment?->provider === Payment::SIMULATION) {
            $this->ordering->resolveSimulation($order, false);
        } else {
            try {
                $this->payments->sync($order, cancel: true);
            } catch (MidtransUnavailable $failure) {
                $this->logPaymentFailure($order, $failure);

                return redirect()->route('customer.payment', $number)
                    ->with('payment_error', 'Pembatalan belum dikonfirmasi oleh Midtrans. Cek status atau coba lagi.');
            }
        }

        return redirect()->route($order->refresh()->status === Order::CONFIRMED ? 'customer.success' : 'customer.order', $number);
    }

    public function success(Request $request, ?string $number = null): View|RedirectResponse
    {
        $order = $this->receiptOrder($request, $number);
        if ($order && $order->status !== Order::CONFIRMED) {
            return redirect()->route('customer.order', $order->number);
        }

        return $this->page($request, 'receipt', ['order' => $order, 'summary' => true]);
    }

    public function order(Request $request, ?string $number = null): View
    {
        return $this->page($request, 'receipt', ['order' => $this->receiptOrder($request, $number), 'summary' => false]);
    }

    public function outlet(Request $request): View
    {
        return $this->page($request, 'outlet');
    }

    private function receiptOrder(Request $request, ?string $number): ?Order
    {
        $number ??= $request->session()->get('customer.last_order');
        if (!$number) {
            return null;
        }

        return $this->ordering->owned($request->session(), $number)->load(['items', 'payment']);
    }

    private function checkoutProvider(): ?string
    {
        return match (config('payment.driver')) {
            'midtrans' => $this->midtrans->ready() ? Payment::MIDTRANS : null,
            'simulation' => $this->ordering->simulationEnabled() ? Payment::SIMULATION : null,
            default => null,
        };
    }

    private function logPaymentFailure(Order $order, MidtransUnavailable $failure): void
    {
        Log::warning($failure->getMessage(), ['order' => $order->number]);
    }

    private function page(Request $request, string $view, array|callable $extra = []): View
    {
        $customer = $this->catalog->data();
        $state = $this->cart->state($request->session());

        return view('customer.'.$view, ['customer' => $customer, 'state' => $state] + (is_callable($extra) ? $extra($customer) : $extra));
    }
}
