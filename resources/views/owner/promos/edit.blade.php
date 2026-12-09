<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Promo - Warkop Sumringah</title>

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

/* SIDEBAR - mengikuti halaman Promo Owner */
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

/* MAIN - mengikuti halaman Promo Owner */
.main {
    flex: 1;
    padding: 14px 18px;
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 14px;
}

.topbar h1 {
    color: var(--red);
    font-size: 21px;
    font-weight: 900;
}

.topbar p {
    color: var(--mut);
    font-size: 10px;
    margin-top: 3px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.bell {
    font-size: 14px;
    color: #555;
}

.profile {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
}

.avatar {
    width: 34px;
    height: 34px;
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
    font-size: 11px;
    color: var(--red);
}

.profile small {
    color: var(--mut);
    font-size: 8px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 12px 14px;
    border: 1px solid var(--line);
    min-width: 0;
}

.section-title {
    color: var(--red);
    font-size: 11.5px;
    font-weight: 700;
    margin-bottom: 10px;
}

.btn-primary {
    background: var(--red);
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 4px;
    padding: 8px 12px;
    font-size: 9px;
    display: inline-block;
}

.btn-primary:hover {
    background: var(--red2);
}

.alert-success {
    background: #e0f4e7;
    color: #2e9a55;
    padding: 9px;
    border-radius: 4px;
    font-size: 9px;
    margin-bottom: 10px;
}

.alert-error {
    background: #fde8e8;
    color: var(--red);
    padding: 9px;
    border-radius: 4px;
    font-size: 9px;
    margin-bottom: 10px;
}

.form-card {
    max-width: 100%;
}

.form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.form-heading p {
    color: var(--mut);
    font-size: 9px;
    margin-top: 3px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 9px;
    font-weight: 700;
    color: #555;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #eee;
    background: #fff;
    border-radius: 4px;
    padding: 8px 9px;
    font-size: 9px;
    color: var(--txt);
    outline: none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--red);
}

.form-group textarea {
    min-height: 68px;
    resize: vertical;
}

.form-help {
    color: var(--mut);
    font-size: 8px;
}

.error {
    color: #c62828;
    font-size: 8px;
}

.current-image {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 5px;
}

.current-image img {
    width: 75px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid var(--line);
}

.current-image span {
    color: var(--mut);
    font-size: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 7px;
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid var(--line);
}

.btn-cancel,
.btn-save {
    border: none;
    border-radius: 4px;
    padding: 8px 12px;
    font-size: 9px;
    text-decoration: none;
    cursor: pointer;
}

.btn-cancel {
    background: #f0f0f0;
    color: #555;
}

.btn-save {
    background: var(--red);
    color: white;
}

.btn-save:hover {
    background: var(--red2);
}

@media(max-width:1100px) {
    .form-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width:600px) {
    .sidebar {
        width: 80px;
    }

    .main {
        padding: 12px;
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

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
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

        <a href="#"><i>▤</i> Pesanan Masuk <span class="badge">3</span></a>

        <a href="{{ route('owner.menus.index') }}"
           class="{{ request()->routeIs('owner.menus.*') ? 'active' : '' }}">
            <i>☕</i> Menu &amp; Stok
        </a>

        <a href="{{ route('owner.mejas.index') }}"
           class="{{ request()->routeIs('owner.mejas.*') ? 'active' : '' }}">
            <i>▦</i> Info Meja
        </a>

        <a href="#"><i>▧</i> Riwayat Transaksi</a>
        <a href="#"><i>♙</i> Data Pelanggan</a>
        <a href="#"><i>▥</i> Laporan</a>

        <a href="{{ route('owner.promos.index') }}"
           class="{{ request()->routeIs('owner.promos.*') ? 'active' : '' }}">
            <i>%</i> Promo
        </a>

        <a href="#"><i>▣</i> Paket Hemat</a>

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
            <h1>Edit Promo</h1>
            <p>Perbarui promo diskon dan penawaran khusus untuk pelanggan.</p>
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
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            Ada data yang belum sesuai. Periksa kembali isian formulir.
        </div>
    @endif

    <div class="card form-card">

        <div class="form-heading">
            <div>
                <h3 class="section-title" style="margin-bottom:0;">Form Edit Promo</h3>
                <p>Ubah informasi promo Warkop Sumringah.</p>
            </div>

            <a href="{{ route('owner.promos.index') }}" class="btn-primary">
                ← Kembali
            </a>
        </div>

        <form action="{{ route('owner.promos.update', $promo->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group full">
                    <label for="nama_promo">Nama Promo</label>
                    <input type="text"
                           id="nama_promo"
                           name="nama_promo"
                           value="{{ old('nama_promo', $promo->nama_promo) }}"
                           placeholder="Masukkan nama promo"
                           required>
                    @error('nama_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_promo">Jenis Promo</label>
                    <select id="jenis_promo" name="jenis_promo" required>
                        <option value="diskon" {{ old('jenis_promo', $promo->jenis_promo) == 'diskon' ? 'selected' : '' }}>Diskon</option>
                        <option value="paket_menu" {{ old('jenis_promo', $promo->jenis_promo) == 'paket_menu' ? 'selected' : '' }}>Paket Menu</option>
                        <option value="buy_get" {{ old('jenis_promo', $promo->jenis_promo) == 'buy_get' ? 'selected' : '' }}>Buy Get</option>
                    </select>
                    @error('jenis_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="nilai_promo">Nilai Promo</label>
                    <input type="number"
                           id="nilai_promo"
                           name="nilai_promo"
                           min="0"
                           step="0.01"
                           value="{{ old('nilai_promo', $promo->nilai_promo) }}"
                           placeholder="Contoh: 10">
                    <span class="form-help">Contoh nilai diskon dalam persen.</span>
                    @error('nilai_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="minimal_transaksi">Minimal Transaksi (Rp)</label>
                    <input type="number"
                           id="minimal_transaksi"
                           name="minimal_transaksi"
                           min="0"
                           step="1"
                           value="{{ old('minimal_transaksi', $promo->minimal_transaksi) }}"
                           placeholder="Contoh: 30000">
                    @error('minimal_transaksi') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Promo</label>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', $promo->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $promo->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($promo->tanggal_mulai)->format('Y-m-d')) }}"
                           required>
                    @error('tanggal_mulai') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date"
                           id="tanggal_selesai"
                           name="tanggal_selesai"
                           value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($promo->tanggal_selesai)->format('Y-m-d')) }}"
                           required>
                    @error('tanggal_selesai') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label for="deskripsi">Deskripsi Promo</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              placeholder="Tuliskan deskripsi promo...">{{ old('deskripsi', $promo->deskripsi) }}</textarea>
                    @error('deskripsi') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label for="ketentuan">Ketentuan Promo</label>
                    <textarea id="ketentuan"
                              name="ketentuan"
                              placeholder="Tuliskan ketentuan promo...">{{ old('ketentuan', $promo->ketentuan) }}</textarea>
                    @error('ketentuan') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label for="gambar">Gambar Promo</label>

                    @if($promo->gambar)
                        <div class="current-image">
                            <img src="{{ asset('storage/' . $promo->gambar) }}" alt="Gambar promo saat ini">
                            <span>Gambar promo saat ini. Pilih gambar baru jika ingin menggantinya.</span>
                        </div>
                    @endif

                    <input type="file"
                           id="gambar"
                           name="gambar"
                           accept=".jpg,.jpeg,.png">
                    <span class="form-help">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</span>
                    @error('gambar') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('owner.promos.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>

        </form>
    </div>

</main>
</div>

</body>
</html>
