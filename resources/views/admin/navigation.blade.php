@php($role = auth()->user()->role)

<nav class="nav" aria-label="Menu admin">
    <a href="{{ route($role.'.dashboard') }}" @class(['active' => request()->routeIs($role.'.dashboard')])><i aria-hidden="true">⌂</i> Dashboard</a>
    <a href="{{ route($role.'.menus.index') }}" @class(['active' => request()->routeIs($role.'.menus.*')])><i aria-hidden="true">☕</i> Menu &amp; Stok</a>
    <a href="{{ route($role.'.mejas.index') }}" @class(['active' => request()->routeIs($role.'.mejas.*')])><i aria-hidden="true">▦</i> Info Meja</a>
    @if ($role === 'owner')
        <a href="{{ route('owner.settings.index') }}" @class(['active' => request()->routeIs('owner.settings.*')])><i aria-hidden="true">⚙</i> Pengaturan</a>
    @endif
</nav>
