@extends('layouts.master')
@section('title', 'Permintaan dari Penjualan')
@section('content')
<div class="mb-3"><h4 class="mb-1">Permintaan dari PenjualanApp</h4><p class="text-muted mb-0">Tinjau permintaan stok yang masuk dari sistem Penjualan.</p></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-striped align-middle">
<thead><tr><th>Referensi</th><th>Barang</th><th>Catatan</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
@forelse($transfers as $transfer)
<tr>
<td>{{ $transfer->reference ?: $transfer->transfer_uuid }}</td>
<td>@foreach($transfer->lines as $line)<div>{{ $line->name }} <small class="text-muted">({{ ucfirst($line->item_type) }} · {{ $line->quantity }}{{ $line->serial_number ? ' · '.$line->serial_number : '' }})</small></div>@endforeach</td>
<td>{{ $transfer->notes ?: '-' }}</td>
<td><span class="badge bg-warning">{{ strtoupper(str_replace('_', ' ', $transfer->status)) }}</span></td>
<td>{{ $transfer->created_at->format('d/m/Y H:i') }}</td>
<td class="text-nowrap">
                    @if(data_get($transfer->metadata, 'sync_error') || data_get($transfer->metadata, 'status_sync_error'))
                    <form method="POST" action="{{ route('employe.integration.retry-sync', $transfer) }}">@csrf<button class="btn btn-sm btn-outline-primary">Sinkronkan Ulang</button></form>
                    @endif
@if($transfer->status === 'return_requested')
<form method="POST" action="{{ route('employe.integration.confirm-return', $transfer) }}">@csrf<button class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi barang retur sudah diterima dan sesuai?')">Konfirmasi Retur</button></form>
@elseif($transfer->status === 'pending')
<form class="d-inline" method="POST" action="{{ route('employe.integration.approve', $transfer) }}">@csrf<button class="btn btn-sm btn-success">Setujui</button></form>
<form class="d-inline" method="POST" action="{{ route('employe.integration.reject', $transfer) }}">@csrf<input type="hidden" name="reason" value="Stok tidak dapat dipenuhi"><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak permintaan ini?')">Tolak</button></form>
@elseif($transfer->status === 'approved')
<form class="d-inline" method="POST" action="{{ route('employe.integration.prepare', $transfer) }}">@csrf<button class="btn btn-sm btn-info">Mulai Persiapan</button></form>
@elseif($transfer->status === 'preparing')
<form method="POST" action="{{ route('employe.integration.ship', $transfer) }}">@csrf<button class="btn btn-sm btn-primary">Catat Pengiriman</button></form>
@else <span class="text-muted">-</span> @endif
</td>
</tr>
@empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permintaan masuk dari PenjualanApp.</td></tr> @endforelse
</tbody></table></div>{{ $transfers->links() }}</div></div>
@endsection
