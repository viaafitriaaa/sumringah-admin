<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Order;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class TableQrController extends Controller
{
    public function index(): View
    {
        return view('admin.tables.index', [
            'tables' => Meja::query()->orderBy('area')->orderBy('kode_meja')->get(),
            'timers' => $this->openTimers(),
        ]);
    }

    public function timers(): Response
    {
        return response()->view('admin.tables.timers', ['timers' => $this->openTimers()])
            ->header('Cache-Control', 'private, no-store');
    }

    public function closeTimer(Order $order): RedirectResponse
    {
        abort_unless($order->dine_in_deadline_at && $order->status === Order::CONFIRMED, 404);
        Order::query()->whereKey($order->id)->whereNull('dine_in_closed_at')
            ->update(['dine_in_closed_at' => now()]);

        return redirect(route('admin.tables.index').'#timer')->with('success', 'Pemantauan pesanan selesai.');
    }

    public function store(Meja $meja): RedirectResponse
    {
        Meja::query()->whereKey($meja->id)->whereNull('qr_token')
            ->update(['qr_token' => bin2hex(random_bytes(16))]);

        return redirect()->route('admin.tables.show', $meja)->with('success', 'QR meja aktif.');
    }

    public function show(Meja $meja): View
    {
        return view('admin.tables.show', ['table' => $meja, 'scanUrl' => $this->scanUrl($meja)]);
    }

    public function image(Request $request, Meja $meja): Response
    {
        $url = $this->scanUrl($meja);
        $writer = new Writer(new ImageRenderer(new RendererStyle(420), new SvgImageBackEnd));
        $response = response($writer->writeString($url), 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);

        if ($request->boolean('download')) {
            $response->header('Content-Disposition', 'attachment; filename="qr-meja-'.$meja->id.'.svg"');
        }

        return $response;
    }

    public function update(Meja $meja): RedirectResponse
    {
        $updated = Meja::query()->whereKey($meja->id)->whereNotNull('qr_token')
            ->update(['qr_token' => bin2hex(random_bytes(16))]);
        abort_unless($updated, 404);

        return redirect()->route('admin.tables.show', $meja)->with('success', 'QR meja diganti. Cetak ulang untuk meja ini.');
    }

    public function destroy(Meja $meja): RedirectResponse
    {
        Meja::query()->whereKey($meja->id)->update(['qr_token' => null]);

        return redirect()->route('admin.tables.index')->with('success', 'QR meja dinonaktifkan.');
    }

    private function scanUrl(Meja $meja): string
    {
        abort_unless($meja->qr_token, 404);

        return rtrim(config('app.url'), '/').route('customer.table.scan', ['token' => $meja->qr_token], false);
    }

    private function openTimers(): Collection
    {
        return Order::query()->where('status', Order::CONFIRMED)->whereNotNull('dine_in_deadline_at')
            ->whereNull('dine_in_closed_at')->orderBy('dine_in_deadline_at')
            ->get(['id', 'number', 'table_code', 'dine_in_deadline_at']);
    }
}
