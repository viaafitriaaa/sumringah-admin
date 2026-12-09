<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Meja;

class CustomerDemoController extends Controller
{
    public function home(string $token): View
    {
        return $this->page('home', $token);
    }

    public function catalog(string $token, ?string $category = null): View
    {
        return $this->page('catalog', $token, function (array $demo) use ($category): array {
            $category ??= array_key_first($demo['categories']);
            abort_unless(isset($demo['categories'][$category]), 404);

            return ['category' => $category];
        });
    }

    public function item(Request $request, string $token, string $item): View
    {
        return $this->page('item', $token, function (array $demo) use ($request, $item, $token): array {
            abort_unless(isset($demo['items'][$item]), 404);

            $category = $request->query('kategori');

            $category = is_string($category) && isset($demo['categories'][$category])
                ? $category
                : $demo['items'][$item]['category'];

            $back = match ($request->query('dari')) {
                'pesanan' => route('customer.cart', ['token' => $token]),
                'beranda' => route('customer.home', ['token' => $token]),
                default => route('customer.catalog', [
                    'token' => $token,
                    'category' => $category
                ]),
            };

            return [
                'item' => $demo['items'][$item],
                'back' => $back
            ];
        });
    }

    public function cart(string $token): View
    {
        return $this->page('cart', $token);
    }

    public function checkout(string $token): View
    {
        return $this->page('checkout', $token);
    }

    public function success(string $token): View
    {
        return $this->page('receipt', $token, fn () => ['summary' => true]);
    }

    public function order(string $token): View
    {
        return $this->page('receipt', $token, fn () => ['summary' => false]);
    }

    public function outlet(string $token): View
    {
        return $this->page('outlet', $token);
    }

    private function page(string $view, string $token, ?callable $extra = null): View
    {
        $meja = Meja::where('qr_token', $token)->firstOrFail();

        abort_if(
            !in_array($meja->status, ['Kosong', 'Terisi']),
            403,
            'Meja sedang tidak tersedia.'
        );

        session([
            'customer_table_id' => $meja->id,
            'customer_table_code' => $meja->kode_meja,
        ]);

        $demo = require resource_path('demo/customer.php');

        return view('customer.'.$view, [
            'demo' => $demo,
            'token' => $token,
            'meja' => $meja,
        ] + ($extra ? $extra($demo) : []));
    }
}
