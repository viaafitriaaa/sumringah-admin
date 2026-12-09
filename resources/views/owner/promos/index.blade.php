<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Promo - Warkop Sumringah</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Pacifico&display=swap" rel="stylesheet">

<style>
:root {
    --red: #9b0f1a;
    --red2: #b8222d;
    --pink: #fde8e8;
    --bg: #f6f4f4;
    --txt: #2b2b2b;
    --mut: #8a8a8a;
    --line: #eee;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Roboto', Arial, sans-serif;
}

body {
    background: var(--bg);
    color: var(--txt);
}

.layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 110px;
    flex-shrink: 0;
    background: var(--red);
    color: white;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
}

.brand {
    text-align: center;
    padding: 18px 8px 6px;
}

.logo {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    background: #7d0a13;
    margin: auto;
    display: grid;
    place-items: center;
    font-size: 30px;
    border: 2px solid #ffffff30;
    overflow: hidden;
}

.logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 50%;
}

.brand .name {
    font-family: 'Pacifico', cursive;
    font-size: 17px;
    margin-top: 6px;
    font-style: italic;
}

.brand small {
    display: block;
    font-size: 8px;
    letter-spacing: 2px;
    margin-top: 6px;
}

.nav {
    margin-top: 14px;
    flex: 1;
    overflow-y: auto;
}

.nav a {
    display: flex;
    align-items: center;
    gap: 7px;
    color: white;
    text-decoration: none;
    padding: 11px 10px;
    font-size: 9.5px;
}

.nav a i {
    font-style: normal;
    font-size: 11px;
    width: 13px;
    text-align: center;
}

.nav a:hover {
    background: #ffffff18;
}

.nav a.active {
    background: #c8404a;
    border-radius: 3px;
    margin: 0 4px;
}

.badge {
    background: #ff4b55;
    font-size: 7px;
    border-radius: 50%;
    width: 11px;
    height: 11px;
    display: grid;
    place-items: center;
    margin-left: auto;
}

.tagline {
    font-family: 'Pacifico', cursive;
    font-size: 10px;
    opacity: .35;
    text-align: center;
    padding: 12px 6px;
    line-height: 1.4;
}

.logout {
    padding: 0 8px 12px;
}

.logout button {
    width: 100%;
    padding: 7px;
    border: 1px solid #ffffff80;
    background: transparent;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-size: 10px;
}

/* MAIN */
.main {
    flex: 1;
    padding: 20px 24px;
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 18px;
}

.topbar h1 {
    color: var(--red);
    font-size: 24px;
    font-weight: 900;
}

.topbar p {
    color: var(--mut);
    font-size: 12px;
    margin-top: 5px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.bell {
    font-size: 17px;
    color: #555;
}

.profile {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
}

.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--red);
    display: grid;
    place-items: center;
    color: white;
    font-size: 16px;
    overflow: hidden;
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile strong {
    display: block;
    font-size: 12px;
    color: var(--red);
}

.profile small {
    color: var(--mut);
    font-size: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 14px 16px;
    border: 1px solid var(--line);
    min-width: 0;
}

.section-title {
    color: var(--red);
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 12px;
}

.btn-primary {
    background: var(--red);
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 4px;
    padding: 10px 14px;
    font-size: 11px;
    display: inline-block;
}

.btn-primary:hover {
    background: var(--red2);
}

/* SUMMARY */
.summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}

.summary-card {
    display: flex;
    align-items: center;
    padding: 16px;
    min-height: 100px;
}

.summary-card h4 {
    font-size: 13px;
    color: var(--red);
    font-weight: 700;
}

.summary-card h2 {
    font-size: 25px;
    font-weight: 700;
    margin: 5px 0;
}

.summary-card small {
    color: var(--mut);
    font-size: 10px;
}

/* CONTENT */
.content-grid {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(260px, .85fr);
    gap: 14px;
    align-items: start;
}

.left-content {
    min-width: 0;
}

.head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

/* FILTER */
.filter-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.tabs {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
}

.tabs button {
    font-size: 10px;
    padding: 8px 10px;
    background: #f0f0f0;
    color: #777;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.tabs button.active {
    background: var(--red);
    color: white;
}

.search-box {
    display: flex;
    gap: 6px;
}

.search-box input {
    width: 155px;
    border: 1px solid #eee;
    background: white;
    border-radius: 4px;
    padding: 8px;
    font-size: 10px;
    outline: none;
}

.search-box select {
    border: 1px solid #eee;
    background: white;
    border-radius: 4px;
    padding: 8px;
    font-size: 10px;
}

/* TABLE */
.table-wrap {
    overflow-x: auto;
}

.promo-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
    font-size: 11px;
}

.promo-table th {
    background: #f7f7f7;
    color: #555;
    text-align: left;
    padding: 12px 7px;
    font-weight: 700;
    font-size: 11px;
}

.promo-table td {
    padding: 12px 7px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
    font-size: 11px;
}

.promo-info {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 150px;
}

.promo-img {
    width: 42px;
    height: 38px;
    border-radius: 4px;
    object-fit: cover;
    background: #eee;
    flex-shrink: 0;
}

.promo-info strong {
    display: block;
    font-size: 11px;
    font-weight: 700;
}

.promo-info small {
    display: block;
    font-size: 9px;
    color: var(--mut);
    margin-top: 4px;
}

.status {
    padding: 4px 7px;
    border-radius: 3px;
    font-size: 9px;
    white-space: nowrap;
}

.status.aktif {
    background: #e0f4e7;
    color: #2e9a55;
}

.status.terjadwal {
    background: #fff3d7;
    color: #d9940c;
}

.status.berakhir {
    background: #eee;
    color: #777;
}

.status.nonaktif {
    background: #fde8e8;
    color: var(--red);
}

.btn-edit {
    text-decoration: none;
    color: var(--red);
    border: 1px solid #eee;
    padding: 6px 9px;
    border-radius: 3px;
    font-size: 10px;
}

.btn-delete {
    background: #fde8e8;
    color: #9b0f1a;
    border: 1px solid #f5cccc;
    padding: 6px 9px;
    border-radius: 3px;
    font-size: 10px;
    cursor: pointer;
}

.btn-delete:hover {
    background: #9b0f1a;
    color: white;
}

.empty {
    text-align: center;
    padding: 25px;
    color: var(--mut);
    font-size: 11px;
}

/* DETAIL */
.detail-card {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 15px;
    min-width: 0;
}

.detail-banner {
    height: 125px;
    display: flex;
    background: var(--red);
    color: white;
    overflow: hidden;
    border-radius: 5px;
    margin-bottom: 14px;
}

.detail-banner img {
    width: 52%;
    object-fit: cover;
}

.banner-text {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 10px;
}

.banner-text strong {
    font-size: 12px;
}

.banner-text b {
    font-size: 23px;
    margin: 5px 0;
}

.banner-text small {
    font-size: 9px;
}

.detail-name {
    font-size: 14px;
    margin-bottom: 10px;
}

.detail-row {
    display: flex;
    gap: 7px;
    padding: 9px 0;
    border-bottom: 1px solid #f1f1f1;
    font-size: 10px;
    line-height: 1.5;
}

.detail-row span:first-child {
    width: 95px;
    flex-shrink: 0;
    color: #777;
}

.detail-row span:last-child {
    flex: 1;
    overflow-wrap: anywhere;
}

.detail-actions {
    display: flex;
    gap: 6px;
    margin-top: 14px;
}

.detail-actions a {
    flex: 1;
    text-align: center;
    text-decoration: none;
    color: var(--red);
    border: 1px solid #eee;
    border-radius: 4px;
    padding: 9px 4px;
    font-size: 10px;
}

/* POPULAR */
.popular-card {
    margin-top: 14px;
}

.popular-list {
    list-style: none;
}

.popular-list li {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--line);
    border-radius: 4px;
    padding: 9px;
    margin-top: 7px;
    font-size: 10px;
}

.popular-list img {
    width: 34px;
    height: 34px;
    object-fit: cover;
    border-radius: 4px;
}

.popular-list small {
    color: var(--mut);
    display: block;
    font-size: 9px;
    margin-top: 3px;
}

.alert-success {
    background: #e0f4e7;
    color: #2e9a55;
    padding: 11px;
    border-radius: 4px;
    font-size: 11px;
    margin-bottom: 12px;
}

/* RESPONSIVE */
@media(max-width:1100px) {
    .summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .sidebar {
        width: 80px;
    }

    .main {
        padding: 12px;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .nav a {
        font-size: 8px;
        padding: 10px 6px;
    }

    .topbar {
        gap: 10px;
    }

    .profile small {
        display: none;
    }
}
</style>
</head>

<body>
<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="logo">
            @if(isset($setting) && $setting && $setting->logo)
                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Warkop">
            @else
                ☕
            @endif
        </div>

        <small>WARKOP</small>
        <div class="name">Sumringah</div>
    </div>

    <nav class="nav">

        <a href="{{ route('owner.dashboard') }}"
           class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
            <i>⌂</i> Dashboard
        </a>

        <a href="#"
           style="cursor:not-allowed;opacity:.65;"
           title="Fitur Pesanan Masuk belum tersedia">
            <i>▤</i> Pesanan Masuk
        </a>

        <a href="{{ route('owner.menus.index') }}"
           class="{{ request()->routeIs('owner.menus.*') ? 'active' : '' }}">
            <i>☕</i> Menu &amp; Stok
        </a>

        <a href="{{ route('owner.mejas.index') }}"
           class="{{ request()->routeIs('owner.mejas.*') ? 'active' : '' }}">
            <i>▦</i> Info Meja
        </a>

        <a href="#"
           style="cursor:not-allowed;opacity:.65;">
            <i>▧</i> Riwayat Transaksi
        </a>

        <a href="#"
           style="cursor:not-allowed;opacity:.65;">
            <i>♙</i> Data Pelanggan
        </a>

        <a href="#"
           style="cursor:not-allowed;opacity:.65;">
            <i>▥</i> Laporan
        </a>

        <a href="{{ route('owner.promos.index') }}"
           class="{{ request()->routeIs('owner.promos.*') ? 'active' : '' }}">
            <i>%</i> Promo
        </a>

        <a href="{{ route('owner.settings.index') }}"
           class="{{ request()->routeIs('owner.settings.*') ? 'active' : '' }}">
            <i>⚙</i> Pengaturan
        </a>

    </nav>

    <div class="tagline">
        Ngopi, Santai,<br>Sumringah!
    </div>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</aside>

<!-- MAIN -->
<main class="main">

    <header class="topbar">
        <div>
            <h1>Promo</h1>
            <p>Kelola promo diskon dan penawaran khusus untuk pelanggan.</p>
        </div>

        <div class="top-right">
            <div class="bell">♧</div>

            <div class="profile">
                <div class="avatar">
                    @if(isset($setting) && $setting && $setting->logo)
                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo">
                    @else
                        ☺
                    @endif
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Owner Warkop Sumringah</small>
                </div>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="display:flex;justify-content:flex-end;margin-bottom:14px;">
        <a href="{{ route('owner.promos.create') }}" class="btn-primary">
            + Tambah Promo
        </a>
    </div>

    <!-- SUMMARY -->
    <section class="summary">

        <div class="card summary-card">
            <div>
                <h4>Total Promo</h4>
                <h2>{{ $totalPromo }}</h2>
                <small>Semua promo tersimpan</small>
            </div>
        </div>

        <div class="card summary-card">
            <div>
                <h4>Promo Aktif</h4>
                <h2>{{ $promoAktif }}</h2>
                <small>Sedang berjalan</small>
            </div>
        </div>

        <div class="card summary-card">
            <div>
                <h4>Promo Terjadwal</h4>
                <h2>{{ $promoTerjadwal }}</h2>
                <small>Akan dimulai</small>
            </div>
        </div>

        <div class="card summary-card">
            <div>
                <h4>Promo Berakhir</h4>
                <h2>{{ $promoBerakhir }}</h2>
                <small>Sudah selesai</small>
            </div>
        </div>

    </section>

    <section class="content-grid">

        <div class="left-content">

            <!-- FILTER -->
            <div class="filter-row">

                <div class="tabs">
                    <button class="active" data-filter="semua">
                        Semua ({{ $totalPromo }})
                    </button>

                    <button data-filter="aktif">
                        Aktif ({{ $promoAktif }})
                    </button>

                    <button data-filter="terjadwal">
                        Terjadwal ({{ $promoTerjadwal }})
                    </button>

                    <button data-filter="berakhir">
                        Berakhir ({{ $promoBerakhir }})
                    </button>
                </div>

                <div class="search-box">
                    <input type="text" id="searchPromo" placeholder="Cari nama promo...">

                    <select id="filterJenis">
                        <option value="">Semua Jenis</option>
                        <option value="diskon">Diskon</option>
                        <option value="paket_menu">Paket Menu</option>
                        <option value="buy_get">Buy Get</option>
                    </select>
                </div>

            </div>

            <!-- DAFTAR PROMO -->
            <div class="card table-wrap">

                <table class="promo-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar / Nama Promo</th>
                            <th>Jenis Promo</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="promoTable">

                    @forelse($promos as $index => $promo)

                        @php
                            $hariIni = now()->startOfDay();

                            if ($promo->status === 'nonaktif') {
                                $statusTampil = 'nonaktif';
                                $labelStatus = 'Nonaktif';
                            } elseif ($promo->tanggal_mulai->gt($hariIni)) {
                                $statusTampil = 'terjadwal';
                                $labelStatus = 'Terjadwal';
                            } elseif ($promo->tanggal_selesai->lt($hariIni)) {
                                $statusTampil = 'berakhir';
                                $labelStatus = 'Berakhir';
                            } else {
                                $statusTampil = 'aktif';
                                $labelStatus = 'Aktif';
                            }

                            $jenisLabel = [
                                'diskon' => 'Diskon',
                                'paket_menu' => 'Paket Menu',
                                'buy_get' => 'Buy Get'
                            ][$promo->jenis_promo] ?? $promo->jenis_promo;
                        @endphp

                        <tr class="promo-row"
                            data-name="{{ strtolower($promo->nama_promo) }}"
                            data-status="{{ $statusTampil }}"
                            data-jenis="{{ $promo->jenis_promo }}">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="promo-info">

                                    @if($promo->gambar)
                                        <img class="promo-img"
                                             src="{{ asset('storage/' . $promo->gambar) }}"
                                             alt="{{ $promo->nama_promo }}">
                                    @else
                                        <div class="promo-img" style="display:grid;place-items:center;">
                                            ☕
                                        </div>
                                    @endif

                                    <div>
                                        <strong>{{ $promo->nama_promo }}</strong>
                                        <small>{{ \Illuminate\Support\Str::limit($promo->deskripsi ?? 'Promo Warkop Sumringah', 35) }}</small>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $jenisLabel }}</td>

                            <td>
                                {{ $promo->tanggal_mulai->format('d M Y') }}
                                -
                                {{ $promo->tanggal_selesai->format('d M Y') }}
                            </td>

                            <td>
                                <span class="status {{ $statusTampil }}">
                                    ● {{ $labelStatus }}
                                </span>
                            </td>

                            <td style="white-space:nowrap;">
                                <a href="{{ route('owner.promos.edit', $promo->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('owner.promos.destroy', $promo->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada promo. Silakan tambahkan promo pertama.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>

                <div id="noSearchResult" class="empty" style="display:none;">
                    Promo yang dicari tidak ditemukan.
                </div>

            </div>

            <!-- PROMO POPULER -->
            <div class="card popular-card">
                <div class="head">
                    <h3 class="section-title">Promo Populer</h3>
                </div>

                <p style="font-size:11px;color:var(--mut);">
                    Promo dengan transaksi terbanyak.
                </p>

                <div class="empty">
                    Data promo populer akan tersedia setelah transaksi terintegrasi.
                </div>
            </div>

        </div>

        <!-- DETAIL PROMO -->
        <aside class="detail-card">

            <h3 class="section-title">Detail Promo</h3>

            @if($promos->isNotEmpty())

                @php
                    $detailPromo = $promos->first();

                    $detailJenis = [
                        'diskon' => 'Diskon',
                        'paket_menu' => 'Paket Menu',
                        'buy_get' => 'Buy Get'
                    ][$detailPromo->jenis_promo] ?? $detailPromo->jenis_promo;
                @endphp

                <div class="detail-banner">

                    @if($detailPromo->gambar)
                        <img src="{{ asset('storage/' . $detailPromo->gambar) }}"
                             alt="{{ $detailPromo->nama_promo }}">
                    @else
                        <div style="width:52%;display:grid;place-items:center;font-size:35px;">
                            ☕
                        </div>
                    @endif

                    <div class="banner-text">
                        <strong>{{ strtoupper($detailJenis) }}</strong>

                        @if($detailPromo->jenis_promo === 'diskon')
                            <b>{{ $detailPromo->nilai_promo ?? 0 }}%</b>
                        @else
                            <b>Promo</b>
                        @endif

                        <small>WARKOP SUMRINGAH</small>
                    </div>

                </div>

                <h4 class="detail-name">
                    {{ $detailPromo->nama_promo }}
                </h4>

                <div class="detail-row">
                    <span>♧ Jenis Promo</span>
                    <span>{{ $detailJenis }}</span>
                </div>

                <div class="detail-row">
                    <span>▣ Periode</span>
                    <span>
                        {{ $detailPromo->tanggal_mulai->format('d M Y') }}
                        - {{ $detailPromo->tanggal_selesai->format('d M Y') }}
                    </span>
                </div>

                <div class="detail-row">
                    <span>Rp Minimal</span>
                    <span>
                        @if($detailPromo->minimal_transaksi)
                            Rp{{ number_format($detailPromo->minimal_transaksi, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </span>
                </div>

                <div class="detail-row">
                    <span>Nilai Promo</span>
                    <span>
                        {{ $detailPromo->nilai_promo ?? '-' }}
                        {{ $detailPromo->jenis_promo === 'diskon' ? '%' : '' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span>Deskripsi</span>
                    <span>{{ $detailPromo->deskripsi ?? '-' }}</span>
                </div>

                <div class="detail-row">
                    <span>Ketentuan</span>
                    <span>{{ $detailPromo->ketentuan ?? '-' }}</span>
                </div>

                <div class="detail-actions">
                    <a href="{{ route('owner.promos.edit', $detailPromo->id) }}">
                        ✎ Edit Promo
                    </a>
                </div>

            @else

                <div class="empty">
                    Belum ada promo untuk ditampilkan.
                </div>

                <a href="{{ route('owner.promos.create') }}"
                   class="btn-primary"
                   style="display:block;text-align:center;">
                    + Tambah Promo
                </a>

            @endif

        </aside>

    </section>

</main>
</div>

<script>
let filterStatus = 'semua';

function filterPromo() {
    const keyword = document.getElementById('searchPromo').value.toLowerCase();
    const jenis = document.getElementById('filterJenis').value;
    const rows = document.querySelectorAll('.promo-row');

    let jumlahTampil = 0;

    rows.forEach(row => {
        const cocokNama = row.dataset.name.includes(keyword);
        const cocokJenis = jenis === '' || row.dataset.jenis === jenis;
        const cocokStatus = filterStatus === 'semua' || row.dataset.status === filterStatus;

        if (cocokNama && cocokJenis && cocokStatus) {
            row.style.display = '';
            jumlahTampil++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('noSearchResult').style.display =
        jumlahTampil === 0 && rows.length > 0 ? 'block' : 'none';
}

document.getElementById('searchPromo').addEventListener('input', filterPromo);
document.getElementById('filterJenis').addEventListener('change', filterPromo);

document.querySelectorAll('.tabs button').forEach(button => {
    button.addEventListener('click', function() {
        document.querySelectorAll('.tabs button').forEach(item => {
            item.classList.remove('active');
        });

        this.classList.add('active');
        filterStatus = this.dataset.filter;
        filterPromo();
    });
});
</script>

</body>
</html>
