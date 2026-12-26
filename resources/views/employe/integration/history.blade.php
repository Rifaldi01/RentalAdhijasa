@extends('layouts.master')
@section('title', 'Riwayat Transfer')
@section('content')
<div class="mb-3"><h4 class="mb-1">Riwayat Transfer</h4><p class="text-muted mb-0">Riwayat permintaan, pengiriman, penerimaan, dan retur integrasi.</p></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-striped align-middle">
<thead><tr><th>Referensi</th><th>Arah</th><th>Barang</th><th>Status</th><th>Waktu selesai</th></tr></thead><tbody>
@forelse($transfers as $transfer)
<tr><td>{{ $transfer->reference ?: $transfer->transfer_uuid }}</td><td>{{ $transfer->direction === 'incoming' ? 'Penjualan → Rental' : 'Rental → Penjualan' }}</td><td>@foreach($transfer->lines as $line)<div>{{ $line->name }} · {{ $line->quantity }}</div>@endforeach</td><td>{{ strtoupper(str_replace('_', ' ', $transfer->status)) }}</td><td>{{ ($transfer->received_at ?: $transfer->returned_at ?: $transfer->updated_at)->format('d/m/Y H:i') }}</td></tr>
@empty <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat transfer.</td></tr> @endforelse
</tbody></table></div>{{ $transfers->links() }}</div></div>
@endsection
