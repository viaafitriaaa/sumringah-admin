@php($role = auth()->user()->role)

<section class="summary" aria-label="Ringkasan hari ini">
    @foreach ([
        ['▤', 'Pesanan Hari Ini', $orderCount],
        ['◷', 'Menunggu Pembayaran', $pendingCount],
        ['✓', 'Pembayaran Terverifikasi', $paidCount],
        ['▭', 'Meja Terisi', $mejas->where('status', 'Terisi')->count().' / '.$mejas->count()],
    ] as [$icon, $label, $value])
        <div class="card summary-card">
            <div class="card-icon" aria-hidden="true">{{ $icon }}</div>
            <div><h4>{{ $label }}</h4><h2>{{ $value }}</h2></div>
        </div>
    @endforeach
</section>

<section class="content-grid">
    <div class="card">
        <h2 class="section-title">Pesanan Terbaru</h2>
        <div style="overflow-x:auto">
            <table class="order-table">
                <thead><tr><th>Pesanan</th><th>Meja</th><th>Waktu</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ $order->number }}</td>
                            <td>{{ $order->table_code }}</td>
                            <td>{{ $order->created_at->timezone(config('customer.timezone'))->format('d/m H.i') }}</td>
                            <td>Rp{{ \App\Services\Customer\Money::format($order->total_cents) }}</td>
                            <td>{{ match ($order->status) {
                                \App\Models\Order::CONFIRMED => 'Terverifikasi',
                                \App\Models\Order::CANCELLED => 'Dibatalkan',
                                default => 'Menunggu pembayaran',
                            } }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="head">
            <h2 class="section-title">Stok Menu</h2>
            <a class="link" href="{{ route($role.'.menus.index') }}">Kelola Stok</a>
        </div>
        <table class="order-table">
            <thead><tr><th>Menu</th><th>Tersedia</th></tr></thead>
            <tbody>
                @forelse ($stock as $menu)
                    <tr><td>{{ $menu->nama_menu }}</td><td>{{ $menu->stok }}</td></tr>
                @empty
                    <tr><td colspan="2">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 class="section-title">Manajemen Meja</h2>
        <p><a class="link" href="{{ route($role.'.mejas.index') }}">Info Meja</a></p>
        <p style="margin-top:8px"><a class="link" href="{{ route('admin.tables.index') }}">QR Meja &amp; Timer</a></p>
    </div>
</section>
