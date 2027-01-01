@php
    $rows = $rentals ?? collect();
    $categories = $itemsByCategory ?? collect();
    $maxCategory = max(1, (int) $categories->max('total'));
    $today = now()->startOfDay();
    $totalItems = (int) $categories->sum('total');
    $availableItems = (int) $categories->sum('available');
    $utilization = $totalItems > 0 ? max(0, min(100, (int) round((($totalItems - $availableItems) / $totalItems) * 100))) : 0;
    $chartCoords = [];
    $chartCategories = $categories->take(7)->values();
    $chartCount = max(1, $chartCategories->count());
    foreach ($chartCategories as $chartIndex => $chartCategory) {
        $x = $chartCount > 1 ? (int) round(($chartIndex / ($chartCount - 1)) * 700) : 350;
        $y = 112 - (int) round(((int) $chartCategory->total / $maxCategory) * 82);
        $chartCoords[] = $x . ',' . $y;
    }
    $chartLine = implode(' ', $chartCoords);
    $chartLine = $chartLine ?: '0,110 700,110';
    $chartArea = '0,130 ' . $chartLine . ' 700,130';
@endphp
<style>
.adx-v2{--a-ink:#fff;--a-muted:#d7cce9;--a-pink:#ff8fc7;--a-line:rgba(255,255,255,.17);color:var(--a-ink);font-family:'DM Sans',sans-serif;background:radial-gradient(ellipse at 78% 6%,rgba(149,3,65,.68),transparent 42%),radial-gradient(ellipse at 8% 80%,rgba(52,32,95,.9),transparent 48%),linear-gradient(120deg,#0b1b5e 0%,#34205f 52%,#950341 100%);border:1px solid rgba(255,255,255,.16);border-radius:22px;padding:clamp(12px,1.7vw,22px);min-width:0;overflow:hidden;box-shadow:0 18px 48px rgba(22,8,50,.24)}
.adx-v2 *{box-sizing:border-box}.adx-v2 .av-top{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:15px}.adx-v2 .av-greeting{font-size:clamp(22px,2.4vw,30px);font-weight:800;letter-spacing:-.04em;margin:0;color:#fff}.adx-v2 .av-sub{font-size:11px;color:var(--a-muted);margin:3px 0 0}.adx-v2 .av-tools{display:flex;align-items:center;gap:9px}.adx-v2 .av-search{width:min(200px,24vw);background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);border-radius:24px;padding:10px 15px;color:#fff;font-size:11px;outline:none}.adx-v2 .av-search::placeholder{color:#c8b8d7}.adx-v2 .av-primary{display:inline-flex;align-items:center;gap:7px;border-radius:24px;background:#f49ac8;color:#3e164b;text-decoration:none;padding:10px 16px;font-size:11px;font-weight:800;white-space:nowrap}.adx-v2 .av-primary:hover{background:#ffc0df;color:#321044}
.adx-v2 .av-hero-grid{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(280px,.95fr);gap:14px;margin-bottom:14px}.adx-v2 .av-panel{background:rgba(255,255,255,.105);border:1px solid var(--a-line);border-radius:20px;padding:17px;min-width:0;backdrop-filter:blur(10px);box-shadow:inset 0 1px rgba(255,255,255,.08)}.adx-v2 .av-panel h2{font-size:13px;font-weight:800;color:#fff;margin:0}.adx-v2 .av-panel p{font-size:9px;color:#d4c6e4;margin:4px 0 12px}.adx-v2 .av-feature{min-height:300px;display:flex;flex-direction:column}.adx-v2 .av-feature-label{font-size:10px;color:#e2d7ef}.adx-v2 .av-feature-number{font-size:clamp(28px,3.4vw,42px);font-weight:800;letter-spacing:-.05em;margin:4px 0 0;color:#fff}.adx-v2 .av-change{color:#65edc1;font-size:10px;font-weight:800;margin-left:8px;letter-spacing:0}.adx-v2 .av-chart{width:100%;height:112px;display:block;margin-top:auto;overflow:visible}.adx-v2 .av-chart .area{fill:rgba(255,143,199,.28)}.adx-v2 .av-chart .line{fill:none;stroke:#ff9acb;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}.adx-v2 .av-months{display:flex;justify-content:space-between;color:#e0d6ec;font-size:9px;margin-top:2px}.adx-v2 .av-mini-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;margin-top:13px}.adx-v2 .av-mini{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.07);border-radius:13px;padding:10px;min-width:0}.adx-v2 .av-mini span{display:block;color:#e0d6ec;font-size:9px}.adx-v2 .av-mini strong{display:block;color:#fff;font-size:17px;margin-top:3px;overflow-wrap:anywhere}
.adx-v2 .av-due-list{display:grid;gap:8px}.adx-v2 .av-due{display:flex;justify-content:space-between;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.06);border-radius:13px;padding:10px}.adx-v2 .av-due strong{display:block;font-size:10px;color:#fff}.adx-v2 .av-due small{display:block;font-size:9px;color:#d9cce8;margin-top:2px}.adx-v2 .av-badge{font-size:9px;font-weight:800;color:#431638;background:#ff9fc9;border-radius:20px;padding:6px 9px;white-space:nowrap}.adx-v2 .av-empty{font-size:10px;color:#dfd3eb;text-align:center;padding:25px 5px}
.adx-v2 .av-assets{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-bottom:14px}.adx-v2 .av-asset{background:linear-gradient(135deg,rgba(255,255,255,.15),rgba(255,255,255,.07));border:1px solid var(--a-line);border-radius:17px;padding:13px;min-width:0}.adx-v2 .av-asset-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-size:13px}.adx-v2 .av-asset small{display:block;color:#e0d4ec;font-size:9px;margin-top:8px}.adx-v2 .av-asset strong{display:block;color:#fff;font-size:12px;margin-top:4px}.adx-v2 .av-progress{height:6px;background:rgba(255,255,255,.16);border-radius:20px;overflow:hidden;margin-top:9px}.adx-v2 .av-progress span{height:100%;display:block;border-radius:20px;background:#ff8fc7}
.adx-v2 .av-lower{display:grid;grid-template-columns:minmax(0,1.8fr) minmax(250px,.8fr);gap:14px}.adx-v2 .av-schedule{display:grid;gap:8px}.adx-v2 .av-schedule-row{display:grid;grid-template-columns:minmax(90px,125px) minmax(0,1fr);gap:10px;align-items:center;border-bottom:1px solid rgba(255,255,255,.1);padding:6px 0}.adx-v2 .av-schedule-name{font-size:9px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.adx-v2 .av-schedule-track{height:13px;background:rgba(255,255,255,.1);border-radius:20px;overflow:hidden}.adx-v2 .av-schedule-fill{height:100%;border-radius:20px;background:#f36db5}.adx-v2 .av-activity{display:grid;gap:13px}.adx-v2 .av-activity-item{display:grid;grid-template-columns:9px minmax(0,1fr);gap:9px;align-items:start}.adx-v2 .av-dot{width:9px;height:9px;border-radius:50%;background:#64e6bc;margin-top:3px}.adx-v2 .av-activity-item:nth-child(2) .av-dot{background:#ffe27b}.adx-v2 .av-activity-item:nth-child(3) .av-dot{background:#71d9ff}.adx-v2 .av-activity-item:nth-child(4) .av-dot{background:#ff9acb}.adx-v2 .av-activity strong{display:block;font-size:9px;color:#fff;line-height:1.45}.adx-v2 .av-activity small{display:block;font-size:8px;color:#d7c9e7;margin-top:2px}
.adx-v2 .av-table-wrap{overflow-x:auto}
.wrapper:has(.adx-v2) .sidebar-wrapper{background:linear-gradient(180deg,#0b1b5e 0%,#34205f 52%,#700536 100%)!important;box-shadow:8px 0 28px rgba(15,4,38,.2)}
.wrapper:has(.adx-v2) .sidebar-wrapper .sidebar-header{background:rgba(255,255,255,.06);border-bottom:1px solid rgba(255,255,255,.12)}
.wrapper:has(.adx-v2) .sidebar-wrapper .logo-text,.wrapper:has(.adx-v2) .sidebar-wrapper .menu-title,.wrapper:has(.adx-v2) .sidebar-wrapper .parent-icon{color:#fff!important}
.wrapper:has(.adx-v2) .sidebar-wrapper .metismenu a{color:#e7dff1!important;border-radius:10px;margin:2px 9px}
.wrapper:has(.adx-v2) .sidebar-wrapper .metismenu a:hover,.wrapper:has(.adx-v2) .sidebar-wrapper .metismenu li.mm-active>a{background:rgba(255,143,199,.17)!important;color:#fff!important}
.wrapper:has(.adx-v2) header .navbar{background:linear-gradient(110deg,#0b1b5e 0%,#34205f 52%,#950341 100%)!important}
.wrapper:has(.adx-v2) .page-wrapper{background:#211747}
.wrapper:has(.adx-v2) .page-content{background:transparent}.adx-v2 table{width:100%;border-collapse:collapse;min-width:500px;font-size:9px}.adx-v2 th{text-align:left;color:#d9cce8;font-size:8px;text-transform:uppercase;letter-spacing:.08em;padding:9px 7px;border-bottom:1px solid var(--a-line)}.adx-v2 td{padding:10px 7px;color:#fff;border-bottom:1px solid rgba(255,255,255,.1)}.adx-v2 .av-status{display:inline-block;padding:5px 8px;border-radius:20px;background:rgba(255,143,199,.2);color:#ffc1df;font-weight:800}
@media(max-width:1050px){.adx-v2 .av-assets{grid-template-columns:repeat(3,minmax(0,1fr))}.adx-v2 .av-hero-grid{grid-template-columns:minmax(0,1.3fr) minmax(250px,.9fr)}}
@media(max-width:780px){.adx-v2 .av-hero-grid,.adx-v2 .av-lower{grid-template-columns:1fr}.adx-v2 .av-feature{min-height:270px}.adx-v2 .av-assets{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:520px){.adx-v2{padding:10px;border-radius:15px}.adx-v2 .av-top{align-items:flex-start;flex-direction:column}.adx-v2 .av-tools{width:100%}.adx-v2 .av-search{width:100%;min-width:0}.adx-v2 .av-primary{padding:10px 12px}.adx-v2 .av-mini-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.adx-v2 .av-assets{grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.adx-v2 .av-panel{padding:13px}.adx-v2 .av-schedule-row{grid-template-columns:85px minmax(0,1fr)}}

/* Adhijasa: refined ivory-and-navy business dashboard, distinct from the other rental brands. */
.adx-v2{--a-line:#e8e6ed;color:#172044;background:linear-gradient(145deg,#f7f6f9 0%,#f1edf3 100%);border:1px solid #e6e0e9;box-shadow:0 16px 42px rgba(30,20,55,.08)}
.adx-v2 .av-greeting,.adx-v2 .av-panel h2,.adx-v2 .av-feature-number,.adx-v2 .av-asset-head,.adx-v2 .av-asset strong,.adx-v2 .av-due strong,.adx-v2 .av-activity strong,.adx-v2 td{color:#172044}
.adx-v2 .av-sub,.adx-v2 .av-panel p,.adx-v2 .av-feature-label,.adx-v2 .av-mini span,.adx-v2 .av-asset small,.adx-v2 .av-due small,.adx-v2 .av-activity small,.adx-v2 .av-months{color:#777286}
.adx-v2 .av-panel{background:#fff;border:1px solid #e9e5ed;box-shadow:0 8px 22px rgba(35,22,55,.045);backdrop-filter:none}
.adx-v2 .av-feature{background:linear-gradient(135deg,#fff 0%,#fbf8fb 100%)}
.adx-v2 .av-mini,.adx-v2 .av-due,.adx-v2 .av-asset{background:#f8f6f9;border:1px solid #eee9f0}
.adx-v2 .av-mini strong{color:#172044}.adx-v2 .av-primary{background:#950341;color:#fff}.adx-v2 .av-primary:hover{background:#760235;color:#fff}
.adx-v2 .av-badge{background:#f8e5ed;color:#950341}.adx-v2 .av-progress{background:#eee8ef}.adx-v2 .av-progress span{background:linear-gradient(90deg,#0b1b5e,#950341)}
.adx-v2 .av-schedule-row{border-color:#eee9f0}.adx-v2 .av-schedule-track{background:#eeeaf0}.adx-v2 .av-schedule-fill{background:linear-gradient(90deg,#0b1b5e,#950341)}
.adx-v2 .av-dot{background:#0b1b5e}.adx-v2 .av-activity-item:nth-child(2) .av-dot{background:#950341}.adx-v2 .av-activity-item:nth-child(3) .av-dot{background:#b18a54}.adx-v2 .av-activity-item:nth-child(4) .av-dot{background:#7b6b91}
.adx-v2 th{color:#777286;border-color:#eee9f0}.adx-v2 td{border-color:#f0edf2}.adx-v2 .av-status{background:#f8e5ed;color:#950341}
.adx-v2 .av-chart .area{fill:rgba(149,3,65,.12)}.adx-v2 .av-chart .line{stroke:#950341}
.adx-v2 .av-empty{color:#777286}
.wrapper:has(.adx-v2) .sidebar-wrapper{background:linear-gradient(180deg,#0b1b5e 0%,#172653 58%,#950341 100%)!important}
.wrapper:has(.adx-v2) header .navbar{background:linear-gradient(100deg,#0b1b5e,#34205f 70%,#950341)!important}
.wrapper:has(.adx-v2) .page-wrapper{background:#f4f2f6}

</style>
<div class="adx-v2">
    <header class="av-top">
        <div><h1 class="av-greeting">Halo, {{ auth()->user()->name ?? $dashboardRoleLabel }}</h1><p class="av-sub">{{ $dashboardSubtitle }} · {{ now()->translatedFormat('l, d F Y') }}</p></div>
        <div class="av-tools">
            <input type="search" class="av-search" id="avDashboardSearch" placeholder="Cari pelanggan / PO..." aria-label="Cari data rental">
            @if(!empty($dashboardCreateRoute) && \Illuminate\Support\Facades\Route::has($dashboardCreateRoute))
                <a class="av-primary" href="{{ route($dashboardCreateRoute) }}"><i class="bi bi-plus-lg"></i> Sewa Baru</a>
            @endif
        </div>
    </header>
    <div class="av-hero-grid">
        <section class="av-panel av-feature">
            <div class="av-feature-label">{{ $dashboardHeroLabel ?? 'Ringkasan operasional' }}</div>
            <div><strong class="av-feature-number">{{ number_format((int) ($dashboardMetricPrimary ?? 0),0,',','.') }}</strong><span class="av-change">● LIVE</span></div>
            <p>{{ $dashboardMetricPrimaryLabel ?? 'Rental aktif saat ini' }}</p>
            <svg class="av-chart" viewBox="0 0 700 130" preserveAspectRatio="none" role="img" aria-label="Grafik komposisi kategori inventaris">
                <polygon class="area" points="{{ $chartArea }}"/>
                <polyline class="line" points="{{ $chartLine }}"/>
            </svg>
            <div class="av-months"><span>{{ optional($chartCategories->get(0)->cat ?? null)->name ?? 'Inventaris' }}</span><span>{{ optional($chartCategories->get(1)->cat ?? null)->name ?? 'Kategori' }}</span><span>{{ optional($chartCategories->get(2)->cat ?? null)->name ?? 'Kategori' }}</span><span>{{ optional($chartCategories->last()->cat ?? null)->name ?? 'Kategori' }}</span></div>
            <div class="av-mini-stats">
                @foreach($dashboardMiniStats as $mini)
                    <div class="av-mini"><span>{{ $mini['label'] }}</span><strong>{{ $mini['value'] }}</strong></div>
                @endforeach
            </div>
        </section>
        <section class="av-panel">
            <h2>{{ $dashboardDueTitle ?? 'Pengembalian terdekat' }}</h2><p>Rental yang masuk periode pemantauan.</p>
            <div class="av-due-list">
                @forelse($rows->take(4) as $rentalRow)
                    <div class="av-due"><div><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong><small>{{ $rentalRow->access ?: ($rentalRow->no_po ?? 'Rental aktif') }}</small></div><span class="av-badge">{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M') : 'Aktif' }}</span></div>
                @empty
                    <div class="av-empty">Tidak ada pengembalian dalam periode pemantauan.</div>
                @endforelse
            </div>
        </section>
    </div>
    <section class="av-assets">
        @forelse($categories->take(5) as $categoryRow)
            @php $categoryName = optional($categoryRow->cat)->name ?? 'Kategori'; $categoryPercent = $totalItems > 0 ? (int) round(((int) $categoryRow->total / $totalItems) * 100) : 0; @endphp
            <article class="av-asset"><div class="av-asset-head"><i class="bi bi-box-seam"></i><span>{{ number_format((int) $categoryRow->total,0,',','.') }} unit</span></div><strong>{{ \Illuminate\Support\Str::limit($categoryName,22) }}</strong><small>{{ number_format((int) $categoryRow->available,0,',','.') }} tersedia dari {{ number_format((int) $categoryRow->total,0,',','.') }}</small><div class="av-progress"><span style="width:{{ $categoryPercent }}%"></span></div></article>
        @empty
            <article class="av-asset"><strong>Inventaris belum tersedia</strong><small>Data kategori akan tampil setelah barang terdaftar.</small></article>
        @endforelse
    </section>
    <div class="av-lower">
        <section class="av-panel">
            <h2>Jadwal rental mendatang</h2><p>Jadwal rental berdasarkan data yang tersedia.</p>
            <div class="av-schedule">
                @forelse($rows->take(5) as $index => $rentalRow)
                    @php $start = $rentalRow->date_start ? \Carbon\Carbon::parse($rentalRow->date_start) : now(); $end = $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end) : $start; $duration = max(1, $start->diffInDays($end)); $barWidth = min(100, max(24, $duration * 9)); @endphp
                    <div class="av-schedule-row"><span class="av-schedule-name">{{ $rentalRow->name_company ?? 'Pelanggan' }}</span><div class="av-schedule-track"><div class="av-schedule-fill" style="width:{{ $barWidth }}%;margin-left:{{ ($index * 13) % 45 }}%"></div></div></div>
                @empty
                    <div class="av-empty">Belum ada jadwal rental untuk ditampilkan.</div>
                @endforelse
            </div>
        </section>
        <section class="av-panel">
            <h2>Aktivitas hari ini</h2><p>Ringkasan aktivitas operasional.</p>
            <div class="av-activity">
                <div class="av-activity-item"><span class="av-dot"></span><div><strong>{{ number_format((int) ($dashboardCustomerCount ?? 0),0,',','.') }} pelanggan terdata</strong><small>Ringkasan data pembayaran</small></div></div>
                <div class="av-activity-item"><span class="av-dot"></span><div><strong>{{ number_format((int) ($dashboardActiveCount ?? 0),0,',','.') }} rental sedang berjalan</strong><small>Status operasional saat ini</small></div></div>
                <div class="av-activity-item"><span class="av-dot"></span><div><strong>{{ number_format((int) ($dashboardIssueCount ?? 0),0,',','.') }} rental perlu perhatian</strong><small>Perlu tindak lanjut</small></div></div>
                <div class="av-activity-item"><span class="av-dot"></span><div><strong>{{ number_format((int) ($dashboardMaintenanceCount ?? 0),0,',','.') }} unit dalam perawatan</strong><small>Kondisi inventaris</small></div></div>
            </div>
        </section>
    </div>
    <section class="av-panel" style="margin-top:14px">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;margin-bottom:10px"><div><h2>Daftar pengembalian</h2><p>Data rental yang perlu dipantau.</p></div><span class="av-badge">{{ $rows->count() }} DATA</span></div>
        <div class="av-table-wrap"><table><thead><tr><th>Pelanggan</th><th>No. PO</th><th>Accessories</th><th>Tanggal kembali</th><th>Status</th></tr></thead><tbody id="avRentalRows">
            @forelse($rows as $rentalRow)
                <tr data-search="{{ strtolower(($rentalRow->name_company ?? '').' '.($rentalRow->no_po ?? '').' '.($rentalRow->access ?? '')) }}"><td><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong></td><td>{{ $rentalRow->no_po ?? '-' }}</td><td>{{ \Illuminate\Support\Str::limit($rentalRow->access ?? '-',30) }}</td><td>{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M Y') : '-' }}</td><td><span class="av-status">Aktif</span></td></tr>
            @empty
                <tr><td colspan="5" class="av-empty">Belum ada data pengembalian.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
</div>
<script>
(function(){const root=document.querySelector('.adx-v2');if(!root)return;const input=root.querySelector('#avDashboardSearch');const rows=[...root.querySelectorAll('#avRentalRows tr[data-search]')];input?.addEventListener('input',()=>{const q=input.value.toLowerCase().trim();rows.forEach(row=>row.hidden=!row.dataset.search.includes(q));});})();
</script>
