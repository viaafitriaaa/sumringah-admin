@php($role = auth()->user()->role)

<section class="summary" aria-label="Ringkasan hari ini">
    @foreach ([
        ['▤', 'Pesanan Hari Ini', $orderCount],
        ['◷', 'Menunggu Pembayaran', $pendingCount],
        ['✓', 'Pembayaran Terverifikasi', $paidCount],
        ['▭', 'Meja Terisi', $mejas->where('status', 'Terisi')->count().' / '.$mejas->count()],
        ...($role === 'owner'
            ? [['Rp', 'Total Pendapatan', '—'], ['♙', 'Jumlah Pelanggan', '—']]
            : [['◷', 'Sedang Diproses', '—'], ['Rp', 'Pendapatan Hari Ini', '—']]),
    ] as [$icon, $label, $value])
        <div class="card summary-card">
            <div class="card-icon" aria-hidden="true">{{ $icon }}</div>
            <div><h4>{{ $label }}</h4><h2>{{ $value }}</h2></div>
        </div>
    @endforeach
</section>

<section class="content-grid">
    <div class="card" id="pesanan-masuk" tabindex="-1">
        <h2 class="section-title">Pesanan Terbaru</h2>
        <div style="overflow-x:auto">
            <table class="order-table">
                <thead><tr><th>Pesanan</th><th>Meja</th><th>Menu</th><th>Waktu</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ $order->number }}</td>
                            <td>{{ $order->table_code }}</td>
                            <td>
                                @if ($order->items->isNotEmpty())
                                    <details>
                                        <summary>Lihat Detail</summary>
                                        <ul>
                                            @foreach ($order->items as $item)
                                                <li>{{ $item->quantity }} × {{ $item->name }}</li>
                                            @endforeach
                                        </ul>
                                    </details>
                                @else
                                    &ndash;
                                @endif
                            </td>
                            <td>{{ $order->created_at->timezone(config('customer.timezone'))->format('d/m H.i') }}</td>
                            <td>Rp{{ \App\Services\Customer\Money::format($order->total_cents) }}</td>
                            <td>{{ match ($order->status) {
                                \App\Models\Order::CONFIRMED => 'Terverifikasi',
                                \App\Models\Order::CANCELLED => 'Dibatalkan',
                                default => 'Menunggu pembayaran',
                            } }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pesanan.</td></tr>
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

<section class="bottom-grid" aria-label="Operasional meja">
    <div class="card">
        <div class="head">
            <h2 class="section-title">Status Meja</h2>
            <a class="link" href="{{ route($role.'.mejas.index') }}">Lihat Semua Meja</a>
        </div>
        <div class="table-status">
            @if ($role === 'owner')
                @foreach (['Kosong' => 'green', 'Terisi' => 'yellow', 'Perlu Dibersihkan' => 'red', 'Tidak tersedia' => 'gray'] as $status => $color)
                    <div class="status-box {{ $color }}">
                        <strong>{{ $mejas->where('status', $status)->count() }}</strong>
                        {{ $status }}
                    </div>
                @endforeach
            @else
                @forelse ($mejas->take(7) as $meja)
                    <div class="table-item">
                        <strong>{{ $meja->kode_meja }}</strong>
                        <small>{{ $meja->status }}</small>
                    </div>
                @empty
                    <p>Belum ada meja.</p>
                @endforelse
            @endif
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Pemesanan via QR</h2>
        <ol class="qr-steps" style="font-size:11px;line-height:1.8;padding-left:16px">
            <li>Pindai QR meja.</li>
            <li>Pilih menu dan konfirmasi pesanan.</li>
            <li>Pantau batas waktu makan di tempat di panel timer.</li>
        </ol>
        <p style="margin-top:8px"><a class="link" href="{{ route('admin.tables.index') }}">Kelola QR Meja &amp; Timer</a></p>
    </div>
</section>
