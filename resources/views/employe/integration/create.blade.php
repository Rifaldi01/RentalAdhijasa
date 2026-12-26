@extends('layouts.master')
@section('title', 'Buat Permintaan Stok')
@section('content')
<div class="mb-3"><h4 class="mb-1">Buat Permintaan ke PenjualanApp</h4><p class="text-muted mb-0">Masukkan ID barang pada sistem Penjualan dan identitas barang yang diminta.</p></div>
<form method="POST" action="{{ route('employe.integration.store') }}">
@csrf
<div class="card"><div class="card-body">
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Nomor Referensi</label><input name="reference" class="form-control" value="{{ old('reference') }}" placeholder="Opsional"></div><div class="col-md-6 mb-3"><label class="form-label">Catatan</label><input name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Keterangan permintaan"></div></div>
<div id="integration-lines">
<div class="border rounded p-3 mb-3 integration-line">
<div class="d-flex justify-content-between mb-2"><strong>Barang diminta</strong><button type="button" class="btn btn-sm btn-outline-danger remove-line">Hapus</button></div>
<div class="row">
<div class="col-md-2 mb-2"><label class="form-label">Jenis</label><select name="lines[0][item_type]" class="form-select"><option value="accessory">Accessories</option><option value="item">Item</option></select></div>
<div class="col-md-2 mb-2"><label class="form-label">ID Penjualan</label><input type="number" min="1" name="lines[0][remote_item_id]" class="form-control" required></div>
<div class="col-md-3 mb-2"><label class="form-label">Nama Barang</label><input name="lines[0][name]" class="form-control" required></div>
<div class="col-md-2 mb-2"><label class="form-label">No. Seri (Item)</label><input name="lines[0][serial_number]" class="form-control"></div>
<div class="col-md-1 mb-2"><label class="form-label">Qty</label><input type="number" min="1" name="lines[0][quantity]" value="1" class="form-control" required></div>
<div class="col-md-2 mb-2"><label class="form-label">UUID Mapping (wajib)</label><input name="lines[0][integration_uuid]" class="form-control" placeholder="UUID dari PenjualanApp" required></div>
</div></div>
</div>
<button type="button" id="add-line" class="btn btn-outline-primary"><i class="bx bx-plus"></i> Tambah Barang</button>
<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('employe.integration.outgoing') }}" class="btn btn-light">Batal</a><button class="btn btn-primary" type="submit">Kirim Permintaan</button></div>
</div></div>
</form>
@endsection
@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('integration-lines');
    const add = document.getElementById('add-line');
    let index = 1;
    add.addEventListener('click', function () {
        const first = wrapper.querySelector('.integration-line');
        const clone = first.cloneNode(true);
        clone.querySelectorAll('input, select').forEach(function (field) {
            field.name = field.name.replace(/lines\[0\]/, 'lines[' + index + ']');
            if (field.name.endsWith('[quantity]')) field.value = 1;
            else field.value = '';
        });
        wrapper.appendChild(clone);
        index++;
    });
    wrapper.addEventListener('click', function (event) {
        if (event.target.closest('.remove-line')) {
            const rows = wrapper.querySelectorAll('.integration-line');
            if (rows.length > 1) event.target.closest('.integration-line').remove();
        }
    });
});
</script>
@endpush
