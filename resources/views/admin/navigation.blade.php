@php($role = auth()->user()->role)

<nav class="nav" aria-label="Menu admin">
    <a href="{{ route($role.'.dashboard') }}" @class(['active' => request()->routeIs($role.'.dashboard')])><i aria-hidden="true">⌂</i> Dashboard</a>
    <a href="{{ route($role.'.dashboard') }}#pesanan-masuk"><i aria-hidden="true">▤</i> Pesanan Masuk</a>
    <a href="{{ route($role.'.menus.index') }}" @class(['active' => request()->routeIs($role.'.menus.*')])><i aria-hidden="true">☕</i> Menu &amp; Stok</a>
    <a href="{{ route($role.'.mejas.index') }}" @class(['active' => request()->routeIs($role.'.mejas.*')])><i aria-hidden="true">▦</i> Info Meja</a>
    <a role="link" aria-disabled="true"><i aria-hidden="true">▧</i> Riwayat Transaksi</a>
    <a role="link" aria-disabled="true"><i aria-hidden="true">♙</i> Data Pelanggan</a>
    @if ($role === 'owner')
        <a role="link" aria-disabled="true"><i aria-hidden="true">▥</i> Laporan</a>
        <a role="link" aria-disabled="true"><i aria-hidden="true">%</i> Promo</a>
        <a role="link" aria-disabled="true"><i aria-hidden="true">▣</i> Paket Hemat</a>
        <a href="{{ route('owner.settings.index') }}" @class(['active' => request()->routeIs('owner.settings.*')])><i aria-hidden="true">⚙</i> Pengaturan</a>
    @endif
</nav>
