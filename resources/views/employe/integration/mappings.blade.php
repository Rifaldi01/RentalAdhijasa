@extends('layouts.master')
@section('title', 'Mapping Integrasi Stok')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Mapping Barang Integrasi</h4>
    <p class="text-muted mb-0">Hubungkan barang Rental dengan ID barang di PenjualanApp. Item dicocokkan menggunakan nomor seri.</p>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><strong>Mapping Accessories</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('employe.integration.mapping.accessory.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Accessories Rental</label>
                        <select name="accessories_id" id="mapping-accessory-id" class="form-select" required>
                            <option value="" data-id="">Pilih Accessories</option>
                            @foreach($accessories as $accessory)
                                <option value="{{ $accessory->id }}" data-id="{{ $accessory->id }}" @selected(old('accessories_id') == $accessory->id)>{{ $accessory->name }} (ID: {{ $accessory->id }})</option>
                            @endforeach
                        </select>
                        <small class="text-primary d-block mt-1">ID Accessories Rental terpilih: <strong id="selected-accessory-id">-</strong></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ID Accessories PenjualanApp</label>
                        <input type="number" min="1" name="remote_accessories_id" value="{{ old('remote_accessories_id') }}" class="form-control" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Simpan Mapping</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><strong>Daftar Mapping Accessories</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Accessories Rental</th><th>ID Penjualan</th><th>UUID</th><th></th></tr></thead>
                    <tbody>
                    @forelse($accessoryMappings as $mapping)
                        <tr>
                            <td>{{ $mapping->accessory?->name ?? 'Barang tidak tersedia' }}</td>
                            <td>{{ $mapping->remote_accessories_id }}</td>
                            <td><small>{{ $mapping->integration_uuid }}</small></td>
                            <td>
                                <form method="POST" action="{{ route('employe.integration.mapping.accessory.destroy', $mapping) }}" onsubmit="return confirm('Hapus mapping ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada mapping Accessories.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                {{ $accessoryMappings->links() }}
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><strong>Mapping Item</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('employe.integration.mapping.item.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Item Rental</label>
                        <select name="item_id" id="mapping-item-id" class="form-select" required>
                            <option value="" data-id="">Pilih Item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" data-id="{{ $item->id }}" @selected(old('item_id') == $item->id)>{{ $item->name }} — {{ $item->no_seri }} (ID: {{ $item->id }})</option>
                            @endforeach
                        </select>
                        <small class="text-primary d-block mt-1">ID Item Rental terpilih: <strong id="selected-item-id">-</strong></small>
                        <small class="text-muted">Nomor seri diambil otomatis dari data Item Rental.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ID Item PenjualanApp</label>
                        <input type="number" min="1" name="remote_item_id" value="{{ old('remote_item_id') }}" class="form-control" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Simpan Mapping</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><strong>Daftar Mapping Item</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Item Rental</th><th>ID Penjualan</th><th>No. Seri</th><th>UUID</th><th></th></tr></thead>
                    <tbody>
                    @forelse($itemMappings as $mapping)
                        <tr>
                            <td>{{ $mapping->item?->name ?? 'Barang tidak tersedia' }}</td>
                            <td>{{ $mapping->remote_item_id }}</td>
                            <td>{{ $mapping->serial_number }}</td>
                            <td><small>{{ $mapping->integration_uuid }}</small></td>
                            <td>
                                <form method="POST" action="{{ route('employe.integration.mapping.item.destroy', $mapping) }}" onsubmit="return confirm('Hapus mapping ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada mapping Item.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                {{ $itemMappings->links() }}
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    [
        ['mapping-accessory-id', 'selected-accessory-id'],
        ['mapping-item-id', 'selected-item-id']
    ].forEach(function ([selectId, outputId]) {
        const select = document.getElementById(selectId);
        const output = document.getElementById(outputId);
        if (!select || !output) return;
        const updateId = () => output.textContent = select.value || '-';
        select.addEventListener('change', updateId);
        updateId();
    });
});
</script>
@endsection
