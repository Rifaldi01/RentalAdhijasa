<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IntegrationTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IntegrationTransferApiController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'transfer_uuid' => ['required', 'uuid'],
            'requester_system' => ['required', 'string', 'max:50'],
            'provider_system' => ['required', Rule::in(['rental'])],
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

        foreach ($data['lines'] as $line) {\n            if ($line['item_type'] === 'item' && (empty($line['serial_number']) || (int) $line['quantity'] !== 1)) {\n                return response()->json(['message' => 'Item harus memiliki nomor seri dan quantity satu per serial.'], 422);\n            }\n        }\n\n        $transfer = DB::transaction(function () use ($data) {
            $existing = IntegrationTransfer::where('transfer_uuid', $data['transfer_uuid'])->first();
            if ($existing) {
                return $existing->load('lines');
            }

            $transfer = IntegrationTransfer::create([
                'transfer_uuid' => $data['transfer_uuid'],
                'direction' => 'incoming',
                'requester_system' => $data['requester_system'],
                'provider_system' => 'rental',
                'status' => 'pending',
                'reference' => $data['reference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'metadata' => ['received_via_api' => true],
            ]);

            foreach ($data['lines'] as $line) {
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

        return response()->json([
            'message' => 'Transfer request accepted.',
            'transfer_uuid' => $transfer->transfer_uuid,
            'status' => $transfer->status,
        ], 202);
    }

    public function updateStatus(Request $request, string $uuid)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'preparing', 'shipped', 'received', 'returned', 'cancelled'])],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $transfer = IntegrationTransfer::where('transfer_uuid', $uuid)->firstOrFail();

        $outgoingTransitions = [
            'pending' => ['approved', 'rejected', 'cancelled'],
            'approved' => ['preparing', 'shipped', 'cancelled'],
            'preparing' => ['shipped', 'cancelled'],
            'shipped' => ['received', 'returned'],
            'received' => ['returned'],
        ];
        $incomingTransitions = [
            'shipped' => ['received'],
            'received' => ['returned'],
        ];

        $transitions = $transfer->direction === 'outgoing'
            ? $outgoingTransitions
            : $incomingTransitions;

        abort_unless(in_array($data['status'], $transitions[$transfer->status] ?? [], true), 422, 'Invalid transfer status transition.');

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'approved') $updates['approved_at'] = now();
        if ($data['status'] === 'shipped') $updates['shipped_at'] = now();
        if ($data['status'] === 'received') $updates['received_at'] = now();
        if ($data['status'] === 'returned') $updates['returned_at'] = now();
        if (isset($data['reference'])) $updates['reference'] = $data['reference'];
        if (isset($data['notes'])) $updates['notes'] = $data['notes'];

        $transfer->update($updates);

        return response()->json([
            'transfer_uuid' => $transfer->transfer_uuid,
            'status' => $transfer->status,
        ]);
    }
}
