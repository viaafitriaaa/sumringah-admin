<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Promo - Warkop Sumringah</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Pacifico&display=swap" rel="stylesheet">

<style>
:root {
    --red: #9b0f1a;
    --red2: #b8222d;
    --pink: #fde8e8;
    --bg: #f6f4f4;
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
    color: #2b2b2b;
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
}

.brand .name {
    font-family: 'Pacifico', cursive;
    font-size: 17px;
    margin-top: 6px;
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

.tagline {
    font-family: 'Pacifico', cursive;
    font-size: 10px;
    opacity: .35;
    text-align: center;
    padding: 12px 6px;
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
    min-width: 0;
    padding: 18px 22px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.topbar h1 {
    color: var(--red);
    font-size: 21px;
    font-weight: 900;
}

.topbar p {
    color: var(--mut);
    font-size: 10px;
    margin-top: 4px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 8px;
}

.avatar {
    width: 34px;
    height: 34px;
    background: var(--red);
    color: white;
    border-radius: 50%;
    display: grid;
    place-items: center;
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
    font-size: 8px;
    color: var(--mut);
}

/* FORM */
.form-card {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 20px;
    max-width: 900px;
}

.form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    padding-bottom: 13px;
    border-bottom: 1px solid var(--line);
}

.form-heading h3 {
    font-size: 13px;
    color: var(--red);
}

.form-heading p {
    color: var(--mut);
    font-size: 9px;
    margin-top: 4px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 10px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    font-size: 10px;
    outline: none;
    background: white;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--red);
}

.form-group textarea {
    min-height: 75px;
    resize: vertical;
}

.hint {
    font-size: 8px;
    color: var(--mut);
}

.error {
    font-size: 9px;
    color: #d52c37;
}

.alert-error {
    background: #fde8e8;
    color: var(--red);
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 15px;
    font-size: 10px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid var(--line);
}

.btn {
    padding: 9px 15px;
    border-radius: 4px;
    font-size: 10px;
    cursor: pointer;
    text-decoration: none;
    border: none;
}

.btn-cancel {
    background: #eee;
    color: #555;
}

.btn-save {
    background: var(--red);
    color: white;
}

.btn-save:hover {
    background: var(--red2);
}

@media(max-width: 850px) {
    .main {
        padding: 15px;
    }
}

@media(max-width: 600px) {
    .sidebar {
        width: 80px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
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
        <a href="{{ route('owner.dashboard') }}"><i>⌂</i> Dashboard</a>
        <a href="#"><i>▤</i> Pesanan Masuk</a>
        <a href="{{ route('owner.menus.index') }}"><i>☕</i> Menu &amp; Stok</a>
        <a href="{{ route('owner.mejas.index') }}"><i>▦</i> Info Meja</a>
        <a href="#"><i>▧</i> Riwayat Transaksi</a>
        <a href="#"><i>♙</i> Data Pelanggan</a>
        <a href="#"><i>▥</i> Laporan</a>

        <a href="{{ route('owner.promos.index') }}"
           class="active">
            <i>%</i> Promo
        </a>

        <a href="#"><i>▣</i> Paket Hemat</a>
        <a href="{{ route('owner.settings.index') }}"><i>⚙</i> Pengaturan</a>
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
            <h1>Tambah Promo</h1>
            <p>Tambahkan penawaran khusus untuk pelanggan Warkop Sumringah.</p>
        </div>

        <div class="top-right">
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

    <div class="form-card">

        <div class="form-heading">
            <div>
                <h3>Informasi Promo</h3>
                <p>Lengkapi informasi promo yang akan ditambahkan.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-error">
                Mohon periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('owner.promos.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nama Promo *</label>
                    <input type="text"
                           name="nama_promo"
                           value="{{ old('nama_promo') }}"
                           placeholder="Contoh: Diskon Minuman Spesial"
                           required>
                    @error('nama_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Jenis Promo *</label>
                    <select name="jenis_promo" required>
                        <option value="">Pilih jenis promo</option>
                        <option value="diskon" {{ old('jenis_promo') == 'diskon' ? 'selected' : '' }}>Diskon</option>
                        <option value="paket_menu" {{ old('jenis_promo') == 'paket_menu' ? 'selected' : '' }}>Paket Menu</option>
                        <option value="buy_get" {{ old('jenis_promo') == 'buy_get' ? 'selected' : '' }}>Buy Get</option>
                    </select>
                    @error('jenis_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nilai Promo</label>
                    <input type="number"
                           name="nilai_promo"
                           value="{{ old('nilai_promo') }}"
                           min="0"
                           step="0.01"
                           placeholder="Contoh: 20">
                    <span class="hint">Untuk diskon, masukkan nilai dalam persen.</span>
                    @error('nilai_promo') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Minimal Transaksi (Rp)</label>
                    <input type="number"
                           name="minimal_transaksi"
                           value="{{ old('minimal_transaksi') }}"
                           min="0"
                           placeholder="Contoh: 50000">
                    @error('minimal_transaksi') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Status Promo *</label>
                    <select name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai *</label>
                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ old('tanggal_mulai') }}"
                           required>
                    @error('tanggal_mulai') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Selesai *</label>
                    <input type="date"
                           name="tanggal_selesai"
                           value="{{ old('tanggal_selesai') }}"
                           required>
                    @error('tanggal_selesai') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Gambar Promo</label>
                    <input type="file"
                           name="gambar"
                           accept=".jpg,.jpeg,.png">
                    <span class="hint">Format JPG, JPEG, PNG. Maksimal 2 MB.</span>
                    @error('gambar') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Deskripsi Promo</label>
                    <textarea name="deskripsi"
                              placeholder="Tuliskan penjelasan singkat promo...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Ketentuan Promo</label>
                    <textarea name="ketentuan"
                              placeholder="Contoh: Berlaku untuk semua varian es kopi.">{{ old('ketentuan') }}</textarea>
                    @error('ketentuan') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('owner.promos.index') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Promo
                </button>
            </div>

        </form>

    </div>

</main>
</div>

</body>
</html>
