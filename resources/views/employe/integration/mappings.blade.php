@extends('layouts.master')
@section('title', 'Mapping Integrasi Stok')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Mapping Accessories</h4>
    <p class="text-muted mb-0">Pilih aplikasi tujuan dan barang berdasarkan nama. ID database antar-aplikasi dikelola otomatis.</p>
</div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($catalogError)<div class="alert alert-warning">{{ $catalogError }}</div>@endif
<div class="row"><div class="col-lg-8">
    <div class="card"><div class="card-header"><strong>Hubungkan Accessories</strong></div><div class="card-body">
        <form method="POST" action="{{ route('employe.integration.mapping.accessory.store') }}">@csrf
            <div class="mb-3"><label class="form-label">Aplikasi Tujuan</label><select id="mapping-target-app" class="form-select select2" required><option value="">Pilih aplikasi tujuan</option><option value="penjualan">PenjualanApp</option></select></div>
            <div class="mb-3" id="mapping-division-wrap" style="display:none"><label class="form-label">Divisi PenjualanApp</label><select id="mapping-division" class="form-select select2" data-placeholder="Pilih divisi"><option value="">Pilih divisi</option>@foreach($remoteDivisions as $division)<option value="{{ $division['id'] }}">{{ $division['name'] }}</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Accessories RentalAdhijasa (Aplikasi Ini)</label><select name="accessories_id" id="mapping-local-accessory" class="form-select select2" data-placeholder="Cari Accessories RentalAdhijasa" required><option value="">Cari Accessories RentalAdhijasa</option>@foreach($accessories as $accessory)<option value="{{ $accessory->id }}" @selected(old('accessories_id') == $accessory->id)>{{ $accessory->name }}</option>@endforeach</select></div>
            <div class="mb-3" id="mapping-remote-wrap" style="display:none"><label class="form-label">Accessories PenjualanApp (Aplikasi Tujuan)</label><select name="remote_accessories_id" id="mapping-remote-accessory" class="form-select select2" data-placeholder="Pilih Accessories PenjualanApp"><option value="">Pilih barang</option>@foreach($remoteAccessories as $item)<option value="{{ $item['remote_item_id'] }}" data-division="{{ $item['division_id'] }}">{{ $item['name'] }}@if(!empty($item['code'])) — {{ $item['code'] }}@endif</option>@endforeach</select></div>
            <div class="alert alert-info py-2 small">Pilih aplikasi dan divisi terlebih dahulu. Sistem dapat menyarankan pasangan berdasarkan kemiripan nama/kode. Mapping tidak mengubah stok.</div>
            <div id="mapping-suggestion" class="small text-primary mb-3" aria-live="polite"></div>
            <button class="btn btn-primary" {{ empty($remoteAccessories) ? 'disabled' : '' }}>Konfirmasi Mapping</button>
        </form>
    </div></div>
    <div class="card"><div class="card-header"><strong>Mapping Accessories Aktif</strong></div><div class="card-body table-responsive">
        <table class="table table-sm align-middle"><thead><tr><th>Accessories RentalAdhijasa</th><th>Pasangan PenjualanApp</th><th>UUID Integrasi</th><th></th></tr></thead><tbody>
        @forelse($accessoryMappings as $mapping)<tr><td>{{ $mapping->accessory?->name ?? 'Barang tidak tersedia' }}</td><td>{{ collect($remoteAccessories)->firstWhere('remote_item_id', $mapping->remote_accessories_id)['name'] ?? 'ID '.$mapping->remote_accessories_id }}</td><td><small>{{ $mapping->integration_uuid }}</small></td><td><form method="POST" action="{{ route('employe.integration.mapping.accessory.destroy', $mapping) }}" onsubmit="return confirm('Hapus mapping ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted">Belum ada mapping Accessories.</td></tr>@endforelse
        </tbody></table>{{ $accessoryMappings->links() }}
    </div></div>
</div></div>
<script>
(function () {
    function initMappingSelectors() {
        const local = document.getElementById('mapping-local-accessory');
        const remote = document.getElementById('mapping-remote-accessory');
        const output = document.getElementById('mapping-suggestion');
        const target = document.getElementById('mapping-target-app');
        const division = document.getElementById('mapping-division');
        const divisionWrap = document.getElementById('mapping-division-wrap');
        const remoteWrap = document.getElementById('mapping-remote-wrap');

        if (!local || !remote || !output || !target || !division || !divisionWrap || !remoteWrap) return;
        if (target.dataset.mappingInitialized === '1') return;
        target.dataset.mappingInitialized = '1';

        const hasSelect2 = () => !!(window.jQuery && window.jQuery.fn && window.jQuery.fn.select2);
        // Simpan opsi awal agar daftar dapat dibangun ulang tanpa kehilangan data katalog.
        const originalRemoteOptions = Array.from(remote.options).map(option => option.cloneNode(true));
        const refreshCatalog = function () {
            const isPenjualan = target.value.trim().toLowerCase() === 'penjualan';
            const divisionSelected = isPenjualan && division.value !== '';
            const enabled = isPenjualan && divisionSelected;

            divisionWrap.style.display = isPenjualan ? '' : 'none';
            division.required = isPenjualan;
            remoteWrap.style.display = enabled ? '' : 'none';
            remote.required = enabled;

            // Hanya tampilkan placeholder sebelum divisi dipilih, lalu tampilkan
            // accessories milik divisi tersebut saja (termasuk hasil pencarian Select2).
            const visibleOptions = originalRemoteOptions.filter(option =>
                !option.value || (enabled && option.dataset.division === division.value)
            );
            remote.replaceChildren(...visibleOptions.map(option => option.cloneNode(true)));
            remote.value = '';
            output.textContent = '';

            if (hasSelect2()) {
                window.jQuery(remote).val('').trigger('change.select2');
                window.jQuery(division).trigger('change.select2');
            }
        };

        const resetDivision = function () {
            if (hasSelect2()) {
                window.jQuery(division).val('');
            } else {
                division.value = '';
            }
            refreshCatalog();
        };

        // Kedua dropdown dapat diinisialisasi oleh Select2 dari layout.
        // Gunakan event jQuery agar perubahan pilihan Select2 selalu tertangkap.
        if (hasSelect2()) {
            window.jQuery(target)
                .off('change.mappingCatalog')
                .on('change.mappingCatalog', resetDivision);

            window.jQuery(division)
                .off('change.mappingCatalog')
                .on('change.mappingCatalog', refreshCatalog);
        } else {
            target.addEventListener('change', resetDivision);
            division.addEventListener('change', refreshCatalog);
        }

        refreshCatalog();

        const normalize = value => (value || '').toLowerCase().normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, ' ').trim();
        const score = (left, right) => {
            const a = normalize(left).split(' ').filter(Boolean);
            const b = new Set(normalize(right).split(' ').filter(Boolean));
            if (!a.length || !b.size) return 0;
            return a.filter(token => b.has(token)).length / Math.max(a.length, b.size);
        };

        local.addEventListener('change', function () {
            const selected = local.options[local.selectedIndex];
            if (!selected || !selected.value) {
                output.textContent = '';
                return;
            }

            let best = null;
            let bestScore = 0;
            Array.from(remote.options).forEach(option => {
                if (!option.value || option.disabled) return;
                const currentScore = score(selected.textContent, option.textContent);
                if (currentScore > bestScore) {
                    best = option;
                    bestScore = currentScore;
                }
            });

            if (best && bestScore >= 0.5) {
                output.textContent = 'Saran kecocokan (' + Math.round(bestScore * 100) + '%): ';
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn btn-sm btn-link p-0 align-baseline';
                button.textContent = best.textContent.trim();
                button.addEventListener('click', function () {
                    remote.value = best.value;
                    if (hasSelect2()) window.jQuery(remote).trigger('change');
                    else remote.dispatchEvent(new Event('change', { bubbles: true }));
                });
                output.appendChild(button);
            } else {
                output.textContent = 'Belum ditemukan pasangan yang cukup mirip. Silakan pilih secara manual.';
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMappingSelectors, { once: true });
    } else {
        initMappingSelectors();
    }
})();
</script>
@endsection