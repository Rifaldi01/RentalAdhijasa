@extends('layouts.master')
@section('content')
<style>

 .role-home{--ink:#0b1b5e;--accent:#950341;--wash:#f8edf2;--line:#eadde3;font-family:'DM Sans',sans-serif;color:#292638}
 .role-home .hero{background:linear-gradient(115deg,#0b1b5e 0%,#30234f 54%,#950341 115%);border-radius:5px;padding:32px 34px;color:white;position:relative;overflow:hidden}
 .role-home .hero:after{content:"A";position:absolute;right:34px;top:-45px;font:900 220px Georgia,serif;color:#ffffff10}
 .role-home .hero-kicker{letter-spacing:.24em;font-size:10px;font-weight:800;color:#e9b8ca}.role-home h1{font:700 clamp(25px,3vw,36px) Georgia,serif;color:white;margin:12px 0}.role-home .hero p{color:#f0dfe7;max-width:620px;margin:0}
 .role-home .metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin:20px 0;background:#fff;border:1px solid var(--line)}.role-home .metric{padding:19px;border-right:1px solid var(--line);position:relative}.role-home .metric:last-child{border:0}.role-home .metric-icon{font-size:20px;color:#950341;margin-bottom:14px}.role-home .metric-label{font-size:11px;letter-spacing:.04em;text-transform:uppercase;color:#897783}.role-home .metric-value{font:700 29px Georgia,serif;color:#0b1b5e;margin-top:6px}
 .role-home .lower{display:grid;grid-template-columns:.85fr 1.15fr;gap:16px}.role-home .panel{background:#fff;border:1px solid var(--line);padding:23px;border-radius:5px}.role-home .panel h2{font:700 19px Georgia,serif;color:#0b1b5e;margin:0 0 6px}.role-home .panel-sub{font-size:12px;color:#8a7882;margin-bottom:17px}.role-home .action-link{display:flex;align-items:center;gap:12px;padding:14px 3px;border-bottom:1px solid #f0e7eb;color:#343044;text-decoration:none;font-size:13px;font-weight:600}.role-home .action-link:last-child{border:0}.role-home .action-link>i:first-child{font-size:18px;color:#950341}
 
.role-home .focus-row,.role-home .check-row{display:flex;justify-content:space-between;gap:10px;padding:13px 0;border-bottom:1px solid var(--line);font-size:13px;color:#617487}.role-home .focus-row b{color:var(--ink)}.role-home .check-row{justify-content:flex-start;align-items:center;color:#33475a}.role-home .check-row i{color:var(--accent);font-size:18px}.role-home .governance>div{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--line)}.role-home .governance b{font:800 12px 'Manrope';color:var(--accent)}.role-home .governance span{font-size:13px;font-weight:650;color:var(--ink)}
@media(max-width:900px){.role-home .metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.role-home .lower{grid-template-columns:1fr}}
@media(max-width:520px){.role-home .hero{padding:22px}.role-home .metrics{gap:8px}.role-home .metric{padding:13px}.role-home .metric-value{font-size:23px}}
</style>
<div class="role-home">
 <section class="hero mb-3"><div class="hero-kicker">ADHIJASA / MANAGER WORKSPACE</div><h1>Operations & Revenue</h1><p>Ruang kendali manager untuk evaluasi layanan, penyelesaian rental, dan arus pembayaran.</p></section>
 <section class="metrics"><div class="metric"><div class="metric-icon"><i class="bi bi-hourglass"></i></div><div class="metric-label">Rental aktif</div><div class="metric-value">{{ number_format((float) ($rental ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-check-lg"></i></div><div class="metric-label">Rental selesai</div><div class="metric-value">{{ number_format((float) ($history ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-exclamation-diamond"></i></div><div class="metric-label">Perlu evaluasi</div><div class="metric-value">{{ number_format((float) ($problem ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-person-check"></i></div><div class="metric-label">Pelanggan aktif</div><div class="metric-value">{{ number_format((float) ($customer ?? 0), 0, ',', '.') }}</div></div></section>
 <section class="lower">
  <div class="panel"><h2>Management focus</h2><div class="panel-sub">Prioritas evaluasi berdasarkan indikator operasional.</div><div class="focus-row"><span>Kelancaran rental</span><b>{{ number_format((float)($rental ?? 0),0,',','.') }} aktif</b></div><div class="focus-row"><span>Kasus yang perlu ditinjau</span><b>{{ number_format((float)($problem ?? 0),0,',','.') }} kasus</b></div><div class="focus-row"><span>Riwayat terselesaikan</span><b>{{ number_format((float)($history ?? 0),0,',','.') }} transaksi</b></div></div>
  <div class="panel"><h2>Management workspace</h2><div class="panel-sub">Akses langsung ke area kerja sesuai peran Anda.</div>@if(\Illuminate\Support\Facades\Route::has('manager.rental.index'))<a class="action-link" href="{{ route('manager.rental.index') }}"><i class="bi bi-card-list"></i><span>Daftar rental</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.rental.report'))<a class="action-link" href="{{ route('manager.rental.report') }}"><i class="bi bi-bar-chart-line"></i><span>Analisis rental</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.pembayaran.index'))<a class="action-link" href="{{ route('manager.pembayaran.index') }}"><i class="bi bi-credit-card"></i><span>Kontrol pembayaran</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.customer.index'))<a class="action-link" href="{{ route('manager.customer.index') }}"><i class="bi bi-people"></i><span>Relasi pelanggan</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif</div>
 </section>
</div>
@endsection
