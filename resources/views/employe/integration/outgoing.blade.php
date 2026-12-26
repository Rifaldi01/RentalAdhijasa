@extends('layouts.master')
@section('title', 'Permintaan ke Penjualan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-1">Permintaan ke PenjualanApp</h4><p class="text-muted mb-0">Permintaan Accessories dan Items dari gudang Rental.</p></div>
    <a href="{{ route('employe.integration.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Buat Permintaan</a>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>UUID</th><th>Referensi</th><th>Barang</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($transfers as $transfer)
            <tr>
                <td><small>{{ $transfer->transfer_uuid }}</small></td>
                <td>{{ $transfer->reference ?: '-' }}</td>
                <td>@foreach($transfer->lines as $line)<div>{{ $line->name }} <span class="text-muted">({{ ucfirst($line->item_type) }} · {{ $line->quantity }}{{ $line->serial_number ? ' · '.$line->serial_number : '' }})</span></div>@endforeach</td>
                <td><span class="badge bg-{{ in_array($transfer->status, ['received']) ? 'success' : (in_array($transfer->status, ['rejected', 'cancelled']) ? 'danger' : 'warning') }}">{{ strtoupper(str_replace('_', ' ', $transfer->status)) }}</span></td>
                <td>{{ $transfer->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    @if(data_get($transfer->metadata, 'sync_error') || data_get($transfer->metadata, 'status_sync_error'))
                    <form method="POST" action="{{ route('employe.integration.retry-sync', $transfer) }}">@csrf<button class="btn btn-sm btn-outline-primary">Sinkronkan Ulang</button></form>
                    @endif
                    @if($transfer->status === 'shipped')
                    <form method="POST" action="{{ route('employe.integration.receive', $transfer) }}">@csrf<button class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi barang sudah diterima?')">Konfirmasi Terima</button></form>
                    @elseif($transfer->status === 'received' && !data_get($transfer->metadata, 'status_sync_error'))
                    <form method="POST" action="{{ route('employe.integration.return', $transfer) }}">@csrf<button class="btn btn-sm btn-outline-warning" onclick="return confirm('Ajukan retur ke PenjualanApp? Stok baru berubah setelah dikonfirmasi PenjualanApp.')">Ajukan Retur</button></form>
                    @elseif($transfer->status === 'return_requested')
                    <span class="text-warning">Menunggu konfirmasi retur PenjualanApp</span>
                    @elseif($transfer->status === 'return_accepted')
                    <span class="text-success">Retur dikonfirmasi kedua pihak</span>
                    @else <span class="text-muted">-</span> @endif
                </td>
            </tr>
        @empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permintaan.</td></tr> @endforelse
        </tbody>
    </table></div>
    {{ $transfers->links() }}
</div></div>
@endsection
