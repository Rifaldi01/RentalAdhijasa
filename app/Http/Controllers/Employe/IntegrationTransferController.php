<?php

namespace App\\Http\\Controllers\\Employe;

use App\\Http\\Controllers\\Controller;
use App\\Models\\IntegrationTransfer;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Http;
use Illuminate\\Support\\Str;
use Illuminate\\Validation\\Rule;

class IntegrationTransferController extends Controller
{
    public function outgoing()
    {
        $transfers = IntegrationTransfer::outgoing()->with('lines')->latest()->paginate(15);

        return view('employe.integration.outgoing', compact('transfers'));
    }

    public function incoming()
    {
        $transfers = IntegrationTransfer::incoming()->with('lines')->latest()->paginate(15);

        return view('employe.integration.incoming', compact('transfers'));
    }

    public function history()
    {
        $transfers = IntegrationTransfer::with('lines')
            ->whereIn('status', ['received', 'returned', 'rejected', 'cancelled'])
            ->latest()->paginate(20);

        return view('employe.integration.history', compact('transfers'));
    }

    public function create()
    {
        return view('employe.integration.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.item_type' => ['required', Rule::in(['accessory', 'item'])],
            'lines.*.remote_item_id' => ['required', 'integer', 'min:1'],
            'lines.*.integration_uuid' => ['required', 'uuid'],
            'lines.*.name' => ['required', 'string', 'max:255'],
            'lines.*.serial_number' => ['nullable', 'string', 'max:100'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        foreach ($validated['lines'] as $line) {
            if ($line['item_type'] === 'item' && (empty($line['serial_number']) || (int) $line['quantity'] !== 1)) {
                return back()->withInput()->withErrors([
                    'lines' => 'Setiap Item wajib memiliki nomor seri dan diajukan satu unit per nomor seri.',
                ]);
            }
        }

        $transfer = DB::transaction(function () use ($validated) {
            $transfer = IntegrationTransfer::create([
                'transfer_uuid' => (string) Str::uuid(),
                'direction' => 'outgoing',
                'requester_system' => 'rental',
                'provider_system' => 'penjualan',
                'status' => 'sync_pending',
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'requested_by' => auth()->id(),
            ]);

            foreach ($validated['lines'] as $line) {
                $transfer->lines()->create([
                    'item_type' => $line['item_type'],
                    'remote_item_id' => $line['remote_item_id'],
                    'integration_uuid' => $line['integration_uuid'],
                    'name' => $line['name'],
                    'serial_number' => $line['serial_number'] ?? null,
                    'quantity' => $line['quantity'],
                ]);
            }

            return $transfer->load('lines');
        });

        $baseUrl = rtrim((string) config('services.stock_integration.penjualan_url'), '/');
        $secret = (string) config('services.stock_integration.shared_secret');

        if ($baseUrl && $secret) {
            try {
                $response = Http::acceptJson()->withHeaders(['X-Integration-Key' => $secret])->timeout(15)
                    ->post($baseUrl . '/api/integration/v1/transfers', [
                        'transfer_uuid' => $transfer->transfer_uuid,
                        'requester_system' => 'rental',
                        'provider_system' => 'penjualan',
                        'reference' => $transfer->reference,
                        'notes' => $transfer->notes,
                        'lines' => $transfer->lines->map(fn ($line) => [
                            'item_type' => $line->item_type,
                            'remote_item_id' => $line->remote_item_id,
                            'integration_uuid' => $line->integration_uuid,
                            'name' => $line->name,
                            'serial_number' => $line->serial_number,
                            'quantity' => $line->quantity,
                        ])->values()->all(),
                    ]);

                if ($response->successful()) {
                    $transfer->update([
                        'status' => 'pending',
                        'metadata' => ['last_sync' => now()->toISOString()],
                    ]);
                    return redirect()->route('employe.integration.outgoing')
                        ->with('success', 'Permintaan berhasil dikirim ke PenjualanApp.');
                }

                $transfer->update([
                    'metadata' => ['sync_error' => 'HTTP ' . $response->status()],
                ]);
            } catch (\\Throwable $exception) {
                report($exception);
                $transfer->update([
                    'metadata' => ['sync_error' => 'PenjualanApp tidak dapat dihubungi.'],
                ]);
            }
        }

        return redirect()->route('employe.integration.outgoing')
            ->with('warning', 'Permintaan disimpan, tetapi belum terkirim. Periksa konfigurasi URL dan shared secret integrasi PenjualanApp.');
    }

    public function approve(IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'incoming', 404);
        abort_unless($transfer->status === 'pending', 422);

        $transfer->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $this->syncProviderStatus($transfer, 'approved');

        return back()->with('success', 'Permintaan disetujui. Lanjutkan persiapan barang.');
    }

    public function reject(Request $request, IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'incoming', 404);
        abort_unless($transfer->status === 'pending', 422);

        $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $transfer->update([
            'status' => 'rejected',
            'metadata' => array_merge($transfer->metadata ?? [], ['rejection_reason' => $request->reason]),
        ]);

        $this->syncProviderStatus($transfer, 'rejected');

        return back()->with('success', 'Permintaan ditolak.');
    }

    public function prepare(IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'incoming', 404);
        abort_unless($transfer->status === 'approved', 422);

        $transfer->update(['status' => 'preparing']);
        $this->syncProviderStatus($transfer, 'preparing');

        return back()->with('success', 'Persiapan barang dicatat.');
    }

    public function ship(IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'incoming', 404);
        abort_unless($transfer->status === 'preparing', 422);

        $transfer->update(['status' => 'shipped', 'shipped_at' => now()]);

        $this->syncProviderStatus($transfer, 'shipped');

        return back()->with('success', 'Pengiriman dicatat. Pihak peminta harus mengonfirmasi penerimaan.');
    }

    public function receive(IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'outgoing', 404);
        abort_unless($transfer->status === 'shipped', 422);

        // Stock is deliberately not mutated here until remote/local item mappings
        // have been verified. The receiving endpoint records the handover only.
        $transfer->update([
            'status' => 'received',
            'received_by' => auth()->id(),
            'received_at' => now(),
        ]);

        $this->syncProviderStatus($transfer, 'received');

        return back()->with('success', 'Penerimaan dicatat. Cocokkan mapping dan stok sebelum barang digunakan.');
    }

    public function returnTransfer(IntegrationTransfer $transfer)
    {
        abort_unless($transfer->direction === 'outgoing', 404);
        abort_unless($transfer->status === 'received', 422);

        $transfer->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        $this->syncProviderStatus($transfer, 'returned');

        return back()->with('success', 'Retur dicatat. Sinkronisasi status ke PenjualanApp dilakukan jika endpoint dan koneksi tersedia.');
    }

    private function syncProviderStatus(IntegrationTransfer $transfer, string $status): void
    {
        $baseUrl = rtrim((string) config('services.stock_integration.penjualan_url'), '/');
        $secret = (string) config('services.stock_integration.shared_secret');

        if (!$baseUrl || !$secret) {
            return;
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['X-Integration-Key' => $secret])
                ->timeout(15)
                ->patch($baseUrl . '/api/integration/v1/transfers/' . $transfer->transfer_uuid . '/status', [
                    'status' => $status,
                ]);

            if (!$response->successful()) {
                $transfer->update(['metadata' => array_merge($transfer->metadata ?? [], [
                    'status_sync_error' => 'HTTP ' . $response->status(),
                ])]);
            }
        } catch (\\Throwable $exception) {
            report($exception);
            $transfer->update(['metadata' => array_merge($transfer->metadata ?? [], [
                'status_sync_error' => 'Status belum tersinkron ke PenjualanApp.',
            ])]);
        }
    }
}
