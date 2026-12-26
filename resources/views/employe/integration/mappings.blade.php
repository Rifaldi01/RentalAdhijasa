@extends('layouts.master')
@section('title', 'Mapping Integrasi Stok')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Mapping Accessories</h4>
    <p class="text-muted mb-0">Accessories tetap memerlukan mapping antar aplikasi. Item tidak memerlukan mapping dan dipilih langsung dari katalog berdasarkan nomor seri.</p>
</div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="row"><div class="col-lg-7">
    <div class="card"><div class="card-header"><strong>Tambah Mapping Accessories</strong></div><div class="card-body">
        <form method="POST" action="{{ route('employe.integration.mapping.accessory.store') }}">@csrf
            <div class="mb-3"><label class="form-label">Accessories Rental</label><select name="accessories_id" id="mapping-accessory-id" class="form-select" required><option value="">Pilih Accessories</option>@foreach($accessories as $accessory)<option value="{{ $accessory->id }}" @selected(old('accessories_id') == $accessory->id)>{{ $accessory->name }} (ID: {{ $accessory->id }})</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">ID Accessories PenjualanApp</label><input type="number" min="1" name="remote_accessories_id" value="{{ old('remote_accessories_id') }}" class="form-control" required></div>
            <button class="btn btn-primary">Simpan Mapping Accessories</button>
        </form>
    </div></div>
    <div class="card"><div class="card-header"><strong>Daftar Mapping Accessories</strong></div><div class="card-body table-responsive">
        <table class="table table-sm align-middle"><thead><tr><th>Accessories Rental</th><th>ID Penjualan</th><th>UUID</th><th></th></tr></thead><tbody>
        @forelse($accessoryMappings as $mapping)<tr><td>{{ $mapping->accessory?->name ?? 'Barang tidak tersedia' }}</td><td>{{ $mapping->remote_accessories_id }}</td><td><small>{{ $mapping->integration_uuid }}</small></td><td><form method="POST" action="{{ route('employe.integration.mapping.accessory.destroy', $mapping) }}" onsubmit="return confirm('Hapus mapping ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted">Belum ada mapping Accessories.</td></tr>@endforelse
        </tbody></table>{{ $accessoryMappings->links() }}
    </div></div>
</div></div>
@endsection
