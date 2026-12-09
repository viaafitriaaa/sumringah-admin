<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $today = now(config('customer.timezone'))->startOfDay();
        $orders = Order::query()->when(
            app()->isProduction(),
            fn ($query) => $query->whereRelation('payment', 'provider', Payment::MIDTRANS),
        );
        $counts = (clone $orders)->where('created_at', '>=', $today->copy()->utc())
            ->where('created_at', '<', $today->copy()->addDay()->utc())
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view($request->user()->role.'.dashboard', [
            'mejas' => Meja::query()->orderBy('area')->orderBy('kode_meja')->get(),
            'setting' => Setting::first(),
            'recentOrders' => $orders->with('items:id,order_id,name,quantity')->latest('id')->limit(8)
                ->get(['id', 'number', 'table_code', 'total_cents', 'status', 'created_at']),
            'stock' => Menu::query()->orderBy('stok')->orderBy('nama_menu')
                ->limit(6)->get(['nama_menu', 'stok']),
            'orderCount' => $counts->sum(),
            'paidCount' => $counts->get(Order::CONFIRMED, 0),
            'pendingCount' => $counts->get(Order::AWAITING, 0),
        ]);
    }
}
