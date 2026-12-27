@extends('layouts.master')
@section('title', 'Mapping Integrasi Stok')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Mapping Accessories</h4>
    <p class="text-muted mb-0">Pilih barang berdasarkan nama. ID PenjualanApp diambil otomatis dari katalog API, tidak perlu diketahui atau diketik.</p>
</div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($catalogError)<div class="alert alert-warning">{{ $catalogError }}</div>@endif
<div class="row"><div class="col-lg-8">
    <div class="card"><div class="card-header"><strong>Hubungkan Accessories</strong></div><div class="card-body">
        <form method="POST" action="{{ route('employe.integration.mapping.accessory.store') }}">@csrf
            <div class="mb-3"><label class="form-label">Accessories RentalAdhijasa</label><select name="accessories_id" class="form-select select2" data-placeholder="Cari nama Accessories RentalAdhijasa" required><option value="">Cari Accessories RentalAdhijasa</option>@foreach($accessories as $accessory)<option value="{{ $accessory->id }}" @selected(old('accessories_id') == $accessory->id)>{{ $accessory->name }}</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Pasangan Accessories PenjualanApp</label><select name="remote_accessories_id" class="form-select select2" data-placeholder="Cari nama atau kode Accessories PenjualanApp" required><option value="">Cari Accessories PenjualanApp</option>@foreach($remoteAccessories as $item)<option value="{{ $item['remote_item_id'] }}" @selected(old('remote_accessories_id') == $item['remote_item_id'])>{{ $item['name'] }}@if(!empty($item['code'])) — {{ $item['code'] }}@endif</option>@endforeach</select></div>
            <div class="alert alert-info py-2 small">Periksa kesamaan barang sebelum konfirmasi. Nomor ID dan UUID dikelola otomatis. Proses mapping tidak mengubah stok.</div>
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
@endsection
