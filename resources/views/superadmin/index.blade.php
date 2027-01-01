@extends('layouts.master')
@section('content')
@php
    $metricA = (int) ($rental ?? 0);
    $metricB = (int) ($history ?? 0);
    $metricC = (int) ($problem ?? 0);
    $metricD = (int) ($customer ?? 0);
    $categoryRows = $itemsByCategory ?? collect();
    $maxCategory = max(1, (int) $categoryRows->max('total'));
    $rentalRows = $rentals ?? collect();
    $rentalCount = $rentalRows->count();
@endphp

<style>
.adx{--ink:#0b1b5e;--wine:#950341;--line:#eadde3;color:#292638;font-family:'DM Sans',sans-serif}.adx .mast{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;padding:8px 0 22px}.adx .kicker{font-size:10px;letter-spacing:.24em;font-weight:800;color:var(--wine)}.adx h1{font:700 clamp(26px,3vw,38px) Georgia,serif;color:var(--ink);margin:9px 0}.adx .sub{font-size:13px;color:#897d85;max-width:660px}.adx .datebox{border-left:3px solid var(--wine);padding:8px 13px;color:#655560;font:13px Georgia,serif}
.adx .feature{background:linear-gradient(110deg,#0b1b5e 0%,#25264e 55%,#950341 115%);padding:26px 30px;color:#fff;position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:18px}.adx .feature:after{content:"A";position:absolute;right:7%;top:-58px;font:900 220px Georgia,serif;color:#ffffff0c}.adx .feature small{letter-spacing:.25em;color:#e8b7c9;font-size:10px;font-weight:800}.adx .feature strong{display:block;font:700 25px Georgia,serif;margin:9px 0}.adx .feature p{color:#f0dfe7;font-size:13px;margin:0;max-width:660px}.adx .feature-mark{z-index:1;border:1px solid #ffffff4d;width:64px;height:64px;display:grid;place-items:center;font-size:27px}
.adx .metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:0;background:#fff;border:1px solid var(--line);margin:16px 0}.adx .metric{padding:18px;border-right:1px solid var(--line);transition:.2s}.adx .metric:last-child{border:0}.adx .metric:hover{background:#fcf6f8}.adx .metric-label{font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:#95838d}.adx .metric-value{font:700 32px Georgia,serif;color:var(--ink);margin:10px 0 4px}.adx .metric-foot{font-size:11px;color:#9b8c94}.adx .metric-icon{font-size:19px;color:var(--wine)}
.adx .columns{display:grid;grid-template-columns:.92fr 1.08fr;gap:16px}.adx .panel{background:#fff;border:1px solid var(--line);padding:22px;min-width:0}.adx .panel-title{font:700 19px Georgia,serif;color:var(--ink);margin:0}.adx .panel-desc{font-size:11px;color:#9b8c94;margin:6px 0 18px}.adx .mix-row{display:grid;grid-template-columns:105px 1fr 30px;gap:9px;align-items:center;margin:14px 0;font-size:12px;color:#71616b}.adx .mix-track{height:7px;background:#f4eaf0}.adx .mix-fill{height:100%;background:linear-gradient(90deg,#0b1b5e,#950341)}.adx .mix-row button{border:0;background:none;color:inherit;text-align:left;padding:0}.adx .mix-row button:hover,.adx .mix-row button.selected{color:#950341;font-weight:800;text-decoration:underline;text-underline-offset:4px}.adx .mix-row b{text-align:right;color:var(--ink)}
.adx .action{display:flex;align-items:center;gap:12px;padding:13px 2px;border-bottom:1px solid #f0e7eb;text-decoration:none;color:#403744;font-size:12px;font-weight:700}.adx .action:hover{color:var(--wine);padding-left:6px}.adx .action i:first-child{color:var(--wine);font-size:18px;width:25px}.adx .action i:last-child{margin-left:auto;color:#a8949e}
.adx .tablebar{display:flex;justify-content:space-between;gap:10px;align-items:center;margin-bottom:13px;flex-wrap:wrap}.adx .search{border:1px solid var(--line);padding:8px 10px;font:12px 'DM Sans';min-width:180px}.adx table{width:100%;border-collapse:collapse;font-size:12px}.adx th{text-align:left;color:#9a8791;text-transform:uppercase;font-size:10px;letter-spacing:.1em;padding:11px 8px;border-bottom:1px solid var(--line)}.adx td{padding:12px 8px;border-bottom:1px solid #f3eaee;color:#594b54}.adx .pill{background:#f8edf2;color:var(--wine);padding:5px 9px;font-size:10px}.adx .empty{padding:24px;text-align:center;color:#9b8c94;font-size:12px}
@media(max-width:900px){.adx .metrics{grid-template-columns:repeat(2,1fr)}.adx .metric:nth-child(2){border-right:0}.adx .metric{border-bottom:1px solid var(--line)}.adx .columns{grid-template-columns:1fr}.adx .mast{align-items:flex-start;flex-direction:column}}@media(max-width:520px){.adx .feature{padding:20px}.adx .metrics{margin:10px 0}.adx .metric{padding:12px}.adx .metric-value{font-size:25px}}

/* Dashboard refresh: Adhijasa identity */
.adx{--ink:#0b1b5e;--wine:#950341;--line:#e8eaf1;background:#f7f8fb;padding:18px;border-radius:18px}
.adx .feature{display:none}
.adx .mast{align-items:center;padding:4px 2px 18px}
.adx .kicker{color:#950341}
.adx h1{font-family:'DM Sans',sans-serif;font-size:clamp(24px,2.6vw,32px);font-weight:800;color:#0b1b5e}
.adx .datebox{border:1px solid #e8eaf1;border-left:3px solid #950341;border-radius:12px;background:#fff;box-shadow:0 3px 14px #0b1b5e08}
.adx .metrics{gap:14px;background:transparent;border:0;margin:0 0 16px}
.adx .metric{position:relative;background:#fff;border:1px solid #e8eaf1!important;border-radius:16px;padding:18px;box-shadow:0 4px 18px #0b1b5e08}
.adx .metric:hover{background:#fff;transform:translateY(-2px);box-shadow:0 10px 24px #0b1b5e12}
.adx .metric-icon{display:inline-grid;place-items:center;width:38px;height:38px;border-radius:11px;background:#f4edf3;color:#950341}
.adx .metric-value{font:800 29px 'DM Sans',sans-serif;color:#0b1b5e}
.adx .columns{grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr);gap:14px}
.adx .panel{border:1px solid #e8eaf1;border-radius:16px;box-shadow:0 4px 18px #0b1b5e08;padding:19px}
.adx .panel-title,.adx .panel h2{font-family:'DM Sans',sans-serif;color:#0b1b5e;font-weight:800}
.adx .mix-track{height:9px;border-radius:20px;background:#f1edf2;overflow:hidden}
.adx .mix-fill{border-radius:20px;background:linear-gradient(120deg,#0b1b5e 0%,#34205f 52%,#950341 100%)}
.adx .pill,.adx .action i:first-child{background:#f7edf2;color:#950341;border-radius:10px}
.adx .action{border-radius:11px;padding:10px 12px}
.adx .action:hover{background:#fbf7fa;color:#950341}
.adx .search{border-radius:10px;padding:9px 11px}
.adx .tablebar{margin-bottom:14px}
@media(max-width:900px){.adx .columns{grid-template-columns:1fr}}

</style>
<div class="adx">
<header class="mast"><div><div class="kicker">ADHIJASA / MANAGEMENT REPORT</div><h1>Executive Business Overview</h1><div class="sub">Executive briefing untuk memantau stabilitas layanan, portofolio rental, pelanggan, dan konektivitas aplikasi.</div></div><div class="datebox">{{ now()->translatedFormat('d F Y') }}<br><small>Operational briefing</small></div></header>
<section class="feature"><div><small>ADHIJASA · SUPER ADMIN BRIEFING</small><strong>Executive Business Overview</strong><p>Executive briefing untuk memantau stabilitas layanan, portofolio rental, pelanggan, dan konektivitas aplikasi.</p></div><div class="feature-mark"><i class="bi bi-columns-gap"></i></div></section>
<section class="metrics"><article class="metric"><div class=""><span class="metric-icon"><i class="bi bi-calendar2-check"></i></span></div><div class="metric-label">Rental berjalan</div><div class="metric-value">{{ number_format($metricA, 0, ',', '.') }}</div><div class="metric-foot">Posisi operasional saat ini</div></article><article class="metric"><div class=""><span class="metric-icon"><i class="bi bi-check2-circle"></i></span></div><div class="metric-label">Rental selesai</div><div class="metric-value">{{ number_format($metricB, 0, ',', '.') }}</div><div class="metric-foot">Akumulasi data tercatat</div></article><article class="metric"><div class=""><span class="metric-icon"><i class="bi bi-exclamation-triangle"></i></span></div><div class="metric-label">Kasus terbuka</div><div class="metric-value">{{ number_format($metricC, 0, ',', '.') }}</div><div class="metric-foot">Perlu pemantauan</div></article><article class="metric"><div class=""><span class="metric-icon"><i class="bi bi-people"></i></span></div><div class="metric-label">Pelanggan</div><div class="metric-value">{{ number_format($metricD, 0, ',', '.') }}</div><div class="metric-foot">Basis data aplikasi</div></article></section>
<div class="columns"><section class="panel"><div class="panel-head"><div><h2>Komposisi inventaris</h2><p>Distribusi unit berdasarkan kategori yang tercatat.</p></div><span class="pill">LIVE DATA</span></div>
@if($categoryRows->isEmpty())<div class="empty">Belum ada data kategori inventaris.</div>@else
@foreach($categoryRows as $categoryRow)
<div class="mix-row"><button type="button" class="category-filter" data-category="{{ strtolower(optional($categoryRow->cat)->name ?? 'tanpa kategori') }}">{{ \Illuminate\Support\Str::limit(optional($categoryRow->cat)->name ?? 'Tanpa kategori', 17) }}</button><div class="mix-track"><div class="mix-fill" style="width:{{ min(100, ((int) $categoryRow->total / $maxCategory) * 100) }}%"></div></div><b>{{ number_format((int) $categoryRow->total, 0, ',', '.') }}</b></div>
@endforeach
@endif</section><section class="panel"><div class=""><div><h2>Akses operasional</h2><p>Pintasan ke area kerja yang relevan.</p></div></div>
@if(\Illuminate\Support\Facades\Route::has('superadmin.integrations.index'))<a class="action" href="{{ route('superadmin.integrations.index') }}"><i class="bi bi-diagram-3"></i><span>Pusat integrasi</span><i class="bi bi-arrow-up-right"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('superadmin.account.index'))<a class="action" href="{{ route('superadmin.account.index') }}"><i class="bi bi-person-lock"></i><span>Administrasi akun</span><i class="bi bi-arrow-up-right"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('superadmin.rental.index'))<a class="action" href="{{ route('superadmin.rental.index') }}"><i class="bi bi-journal-text"></i><span>Arsip rental</span><i class="bi bi-arrow-up-right"></i></a>@endif
</section></div>
<section class="panel" style="margin-top:15px"><div class="tablebar"><div><h2 class="panel-title">Jadwal pengembalian terdekat</h2><p>Prioritas pemantauan rental dengan batas waktu pengembalian.</p></div><input class="search" id="rentalSearch" type="search" placeholder="Cari pelanggan / nomor PO..."></div>
<div style="overflow-x:auto"><table><thead><tr><th>Pelanggan / Perusahaan</th><th>No. PO</th><th>Accessories</th><th>Tanggal kembali</th><th>Status</th></tr></thead><tbody id="rentalRows">
@forelse($rentalRows as $rentalRow)
<tr data-search="{{ strtolower(($rentalRow->name_company ?? '').' '.($rentalRow->no_po ?? '').' '.($rentalRow->access ?? '')) }}"><td><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong></td><td>{{ $rentalRow->no_po ?? '-' }}</td><td>{{ \Illuminate\Support\Str::limit($rentalRow->access ?? '-', 35) }}</td><td>{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M Y') : '-' }}</td><td><span class="pill">Aktif</span></td></tr>
@empty<tr><td colspan="5" class="empty">Tidak ada rental yang mendekati tanggal pengembalian.</td></tr>@endforelse
</tbody></table></div><div class="panel-desc" style="margin:12px 0 0">Menampilkan {{ $rentalCount }} jadwal dari data rental aktif yang masuk rentang pemantauan.</div></section>
<div class="category-selection" aria-live="polite" style="font-size:11px;color:#8998a5;margin-top:10px">Pilih kategori pada grafik untuk menyorot fokus inventaris.</div>
</div>
<script>
(function(){
 const root=document.querySelector('.adx'); if(!root)return;
 const search=root.querySelector('#rentalSearch');
 const rows=[...root.querySelectorAll('#rentalRows tr[data-search]')];
 search?.addEventListener('input',()=>{const q=search.value.toLowerCase().trim();rows.forEach(row=>row.hidden=!row.dataset.search.includes(q));});
 root.querySelectorAll('.category-filter').forEach(btn=>btn.addEventListener('click',()=>{
   root.querySelectorAll('.category-filter').forEach(x=>x.classList.remove('selected'));
   btn.classList.add('selected');
   const label=btn.dataset.category;
   const target=root.querySelector('.category-selection');
   if(target)target.textContent='Kategori dipilih: '+label;
 }));
 const clock=root.querySelector('[data-live-clock]');
 if(clock){const tick=()=>clock.textContent=new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'});tick();setInterval(tick,1000);}
})();
</script>
@endsection
