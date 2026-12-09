<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Owner - Warkop Sumringah</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Pacifico&display=swap" rel="stylesheet">
<style>
:root{--red:#9b0f1a;--red2:#b8222d;--pink:#fde8e8;--pink2:#f8c9cc;--bg:#f6f4f4;--txt:#2b2b2b;--mut:#8a8a8a;--line:#eee}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',Arial,sans-serif}
body{background:var(--bg);color:var(--txt)}
.layout{display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{width:110px;background:var(--red);color:#fff;flex-shrink:0;display:flex;flex-direction:column;position:sticky;top:0;height:100vh}
.brand{text-align:center;padding:18px 8px 6px}
.logo{width:62px;height:62px;border-radius:50%;background:#7d0a13;margin:0 auto;display:grid;place-items:center;font-size:30px;border:2px solid #ffffff30}
.brand .name{font-family:'Pacifico',cursive;font-size:17px;margin-top:6px;font-style:italic}
.brand small{display:block;font-size:8px;letter-spacing:2px;margin-top:2px}
.nav{margin-top:14px;flex:1;overflow:auto}
.nav a{display:flex;align-items:center;gap:7px;color:#fff;text-decoration:none;padding:11px 10px;font-size:9.5px;position:relative}
.nav a i{font-style:normal;font-size:11px;width:13px;text-align:center}
.nav a:hover{background:#ffffff18}
.nav a.active{background:#c8404a;border-radius:3px;margin:0 4px}
.badge{background:#ff4b55;font-size:7px;border-radius:50%;width:11px;height:11px;display:grid;place-items:center;margin-left:auto}
.tagline{font-family:'Pacifico',cursive;font-size:10px;opacity:.35;text-align:center;padding:12px 6px;line-height:1.4}
.logout{padding:0 8px 12px}
.logout button{width:100%;padding:7px;border:1px solid #ffffff80;background:transparent;color:#fff;border-radius:5px;cursor:pointer;font-size:10px}

/* MAIN */
.main{flex:1;padding:14px 18px;min-width:0}
.topbar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px}
.topbar h1{color:var(--red);font-size:21px;font-weight:900}
.topbar p{color:var(--mut);font-size:10px;margin-top:3px}
.top-right{display:flex;align-items:center;gap:16px}
.date-select{border:1px solid #ddd;background:#fff;border-radius:5px;padding:6px 10px;font-size:9.5px;min-width:112px}
.bell{position:relative;font-size:14px;color:#555}
.bell::after{content:"";position:absolute;top:-1px;right:-3px;width:5px;height:5px;background:#e11;border-radius:50%}
.profile{display:flex;align-items:center;gap:8px;font-size:10px}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--red);display:grid;place-items:center;font-size:16px}
.profile strong{display:block;font-size:11px;color:var(--red)}
.profile small{color:var(--mut);font-size:8px}

.card{background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--line);min-width:0}
.section-title{color:var(--red);font-size:11.5px;font-weight:700;margin-bottom:10px}
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.head .section-title{margin:0}
.link{color:var(--red);font-size:8px;text-decoration:none}
.tabs{display:flex;gap:2px}
.tabs span{font-size:8px;padding:4px 8px;background:#f0f0f0;color:#777;border-radius:3px}
.tabs span.on{background:var(--red);color:#fff}

/* SUMMARY */
.summary{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:12px}
.summary-card{display:flex;align-items:center;gap:12px;padding:14px}
.card-icon{width:42px;height:42px;border-radius:8px;display:grid;place-items:center;font-size:18px;background:var(--pink);color:var(--red);flex-shrink:0}
.card-icon.green{background:#e0f4e7;color:#2e9a55}
.summary-card h4{font-size:9.5px;color:var(--red);font-weight:700}
.summary-card h4.g{color:#2e9a55}
.summary-card h2{font-size:20px;font-weight:700;margin:3px 0 2px}
.summary-card small{color:var(--mut);font-size:8px}

/* GRIDS */
.content-grid{display:grid;grid-template-columns:2.1fr 1fr 1fr;gap:12px;margin-bottom:12px}
.lower-grid{display:grid;grid-template-columns:1fr 1fr 1.5fr;gap:12px;margin-bottom:12px}
.bottom-grid{display:grid;grid-template-columns:2fr 1.35fr .8fr;gap:12px}

svg.chart{width:100%;height:auto;display:block}

.payment{display:flex;flex-direction:column}
.donut-wrap{display:flex;align-items:center;justify-content:center;gap:10px;flex:1}
.donut{width:88px;height:88px;border-radius:50%;background:conic-gradient(var(--red) 0 100%);display:grid;place-items:center}
.donut::after{content:"";width:46px;height:46px;background:#fff;border-radius:50%}
.legend{font-size:8px;color:#555;display:flex;align-items:center;gap:4px}
.legend b{width:6px;height:6px;background:var(--red);border-radius:50%;display:inline-block}
.legend em{font-style:normal;margin-left:10px;color:#999}

.table-status{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.status-box{padding:10px 6px;border-radius:6px;text-align:center;font-size:7.5px;color:#666;display:flex;flex-direction:column;align-items:center;gap:2px}
.status-box .ic{font-size:11px}
.status-box strong{font-size:17px;color:#222}
.status-box.green{background:#e3f5ea}
.status-box.yellow{background:#fff3c9}
.status-box.red{background:#fde6e6}
.status-box.gray{background:#eee}

/* LISTS */
.product-list{list-style:none}
.product-list li{display:flex;align-items:center;gap:8px;padding:5px 0;font-size:9px}
.product-list .no{width:8px;color:#444}
.thumb{width:20px;height:20px;border-radius:4px;background:linear-gradient(135deg,#d9b48a,#7a5230);flex-shrink:0}
.product-list b{display:block;font-weight:500;font-size:8.5px}
.product-list small{color:var(--mut);font-size:7px}

.order-table{width:100%;border-collapse:collapse;font-size:8px}
.order-table th,.order-table td{padding:7px 4px;text-align:left;border-bottom:1px solid var(--line)}
.order-table th{background:#f7f7f7;color:#555;font-weight:700}
.st{padding:2px 6px;border-radius:3px;font-size:7.5px;white-space:nowrap}
.st.baru{background:#fde6e6;color:var(--red)}
.st.proses{background:#e1effc;color:#2a7bd3}
.st.selesai{background:#dff4e6;color:#2e9a55}

/* BOTTOM */
.period-bars{height:100px;display:flex;align-items:flex-end;gap:10px;border-bottom:1px solid #ddd;padding:0 6px;margin-top:8px}
.period-bars div{flex:1;background:var(--pink2);border-radius:2px 2px 0 0}
.period-bars div.last{background:var(--red)}
.xlabels{display:flex;gap:10px;padding:3px 6px;font-size:7px;color:#999}
.xlabels span{flex:1;text-align:center}
.tabs.wide{width:100%;margin:6px 0}
.tabs.wide span{flex:1;text-align:center;padding:5px}

.big-stats{display:flex;gap:24px;margin-bottom:4px}
.big-stats small{font-size:8px;color:#555;display:block}
.big-stats strong{font-size:20px;display:block}
.big-stats em{font-style:normal;font-size:7px;color:var(--mut)}

.quick-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.quick-actions a{text-align:center;padding:12px 4px;color:var(--red);background:var(--pink);text-decoration:none;border-radius:6px;font-size:8px;line-height:1.6}
.quick-actions a span{font-size:15px;display:block}

@media(max-width:1100px){
 .summary{grid-template-columns:repeat(2,1fr)}
 .content-grid,.lower-grid,.bottom-grid{grid-template-columns:1fr}
}
@media(max-width:600px){
 .sidebar{width:80px}.main{padding:12px}.summary{grid-template-columns:1fr}
 .nav a{font-size:8px;padding:10px 6px}
}
</style>
</head>
<body>
<div class="layout">

<!-- SIDEBAR -->

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="brand">
    <div class="logo">
      @if(isset($setting) && $setting->logo)
        <img src="{{ asset('storage/' . $setting->logo) }}"
             alt="Logo Warkop"
             style="width:100%;height:100%;object-fit:contain;border-radius:50%;">
      @else
        ☕
      @endif
    </div>

    <small style="margin-top:6px">WARKOP</small>
    <div class="name">Sumringah</div>
  </div>

  @include('admin.navigation')

  <div class="tagline">Ngopi, Santai,<br>Sumringah!</div>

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
      <h1>Dashboard</h1>
      <p>Ringkasan operasional Warkop Sumringah.</p>
    </div>
    <div class="top-right">
      <div class="date-select">Hari Ini ({{ now(config('customer.timezone'))->locale('id')->translatedFormat('d M Y') }})</div>
      <div class="bell">🔔</div>
      <div class="profile">
        <div class="avatar">☺</div>
        <div><strong>{{ auth()->user()->name }}</strong><small>Owner Warkop Sumringah</small></div>
      </div>
    </div>
  </header>

  @include('admin.dashboard-content')

  <section class="content-grid" aria-label="Ringkasan pembayaran">
    <div class="card">
      <h2 class="section-title">Grafik Pendapatan</h2>
      <p>—</p>
    </div>
    <div class="card">
      <h2 class="section-title">Metode Pembayaran</h2>
      <p>—</p>
    </div>
  </section>

  <section class="lower-grid" aria-label="Ringkasan menu dan transaksi">
    @foreach (['Menu Terlaris Hari Ini', 'Menu Paling Jarang Dipesan', 'Transaksi & Pelanggan'] as $title)
        <div class="card">
          <h2 class="section-title">{{ $title }}</h2>
          <p>—</p>
        </div>
    @endforeach
  </section>

  <section class="bottom-grid" aria-label="Periode dan aksi admin">
    <div class="card">
      <h2 class="section-title">Pendapatan per Periode</h2>
      <p>—</p>
    </div>
    <div class="card">
      <h2 class="section-title">Aksi Cepat</h2>
      <div class="quick-actions">
        <a href="{{ route('owner.menus.index') }}"><span aria-hidden="true">＋</span>Kelola Menu</a>
        <a role="link" aria-disabled="true"><span aria-hidden="true">☕</span>Atur Promo</a>
        <a role="link" aria-disabled="true"><span aria-hidden="true">▤</span>Lihat Laporan</a>
        <a role="link" aria-disabled="true"><span aria-hidden="true">♙</span>Data Pelanggan</a>
      </div>
    </div>
  </section>
</main>
</div>
</body>
</html>
