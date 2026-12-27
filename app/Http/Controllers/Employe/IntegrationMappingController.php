<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\IntegrationAccessoryMapping;
use App\Models\IntegrationItemMapping;
use App\Models\IntegrationPartner;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IntegrationMappingController extends Controller
{
    public function index()
    {
        $remoteAccessories = [];
        $remoteDivisions = [];
        $catalogError = null;
        $connection = $this->penjualanConnection();
        $baseUrl = $connection['base_url'];
        $secret = $connection['api_key'];

        if ($baseUrl === '' || $secret === '') {
            $catalogError = 'Konfigurasi koneksi PenjualanApp belum lengkap.';
        } else {
            try {
                $response = Http::acceptJson()->withHeaders(['X-Integration-Key' => $secret])
                    ->timeout(15)->get($baseUrl.'/api/integration/v1/catalog');
                if ($response->successful() && $response->json('system') === 'penjualan') {
                    $remoteAccessories = $response->json('mapping_accessories', []);
                    $remoteDivisions = $response->json('divisions', []);
                } else {
                    $catalogError = 'Katalog PenjualanApp gagal dimuat (HTTP '.$response->status().').';
                }
            } catch (\Throwable $exception) {
                report($exception);
                $catalogError = 'PenjualanApp tidak dapat dihubungi. Periksa koneksi API.';
            }
        }

        return view('employe.integration.mappings', [
            'accessories' => Accessories::orderBy('name')->get(),
            'remoteAccessories' => $remoteAccessories,
            'remoteDivisions' => $remoteDivisions,
            'catalogError' => $catalogError,
            'items' => Item::orderBy('name')->get(),
            'accessoryMappings' => IntegrationAccessoryMapping::with('accessory')->where('remote_system', 'penjualan')->latest()->paginate(10, ['*'], 'accessory_page'),
            'itemMappings' => IntegrationItemMapping::with('item')->where('remote_system', 'penjualan')->latest()->paginate(10, ['*'], 'item_page'),
        ]);
    }

    public function storeAccessory(Request $request)
    {
        $data = $request->validate([
            'accessories_id' => ['required', 'integer', 'exists:accessories,id'],
            'remote_accessories_id' => ['required', 'integer', 'min:1'],
        ]);

        $existing = IntegrationAccessoryMapping::where('remote_system', 'penjualan')
            ->where('accessories_id', $data['accessories_id'])->first();
        $remoteUsed = IntegrationAccessoryMapping::where('remote_system', 'penjualan')
            ->where('remote_accessories_id', $data['remote_accessories_id'])
            ->when($existing, fn ($query) => $query->where('id', '!=', $existing->id))
            ->exists();
        if ($remoteUsed) {
            return back()->withInput()->withErrors(['remote_accessories_id' => 'ID Accessories PenjualanApp sudah dipakai mapping lain.']);
        }

        $uuid = $existing?->integration_uuid ?? (string) Str::uuid();
        $syncError = $this->syncToPenjualan([
            'item_type' => 'accessory',
            'integration_uuid' => $uuid,
            'local_item_id' => $data['remote_accessories_id'],
            'remote_item_id' => $data['accessories_id'],
        ]);

        if ($syncError) {
            return back()->withInput()->withErrors(['mapping' => $syncError]);
        }

        if ($existing) {
            $existing->update(['remote_accessories_id' => $data['remote_accessories_id']]);
        } else {
            IntegrationAccessoryMapping::create([
                'integration_uuid' => $uuid,
                'remote_system' => 'penjualan',
                'accessories_id' => $data['accessories_id'],
                'remote_accessories_id' => $data['remote_accessories_id'],
            ]);
        }

        return back()->with('success', 'Mapping Accessories berhasil disimpan dan disinkronkan ke PenjualanApp.');
    }

    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'remote_item_id' => ['required', 'integer', 'min:1'],
        ]);

        $item = Item::findOrFail($data['item_id']);
        $existing = IntegrationItemMapping::where('remote_system', 'penjualan')
            ->where('item_id', $item->id)->first();
        $remoteUsed = IntegrationItemMapping::where('remote_system', 'penjualan')
            ->where('remote_item_id', $data['remote_item_id'])
            ->when($existing, fn ($query) => $query->where('id', '!=', $existing->id))
            ->exists();
        if ($remoteUsed) {
            return back()->withInput()->withErrors(['remote_item_id' => 'ID Item PenjualanApp sudah dipakai mapping lain.']);
        }

        $uuid = $existing?->integration_uuid ?? (string) Str::uuid();
        $syncError = $this->syncToPenjualan([
            'item_type' => 'item',
            'integration_uuid' => $uuid,
            'local_item_id' => $data['remote_item_id'],
            'remote_item_id' => $item->id,
            'serial_number' => $item->no_seri,
        ]);

        if ($syncError) {
            return back()->withInput()->withErrors(['mapping' => $syncError]);
        }

        if ($existing) {
            $existing->update(['remote_item_id' => $data['remote_item_id'], 'serial_number' => $item->no_seri]);
        } else {
            IntegrationItemMapping::create([
                'integration_uuid' => $uuid,
                'remote_system' => 'penjualan',
                'item_id' => $item->id,
                'remote_item_id' => $data['remote_item_id'],
                'serial_number' => $item->no_seri,
            ]);
        }

        return back()->with('success', 'Mapping Item berhasil disimpan dan disinkronkan ke PenjualanApp.');
    }

    private function syncToPenjualan(array $mapping): ?string
    {
        $baseUrl = rtrim((string) config('services.stock_integration.penjualan_url'), '/');
        $secret = (string) config('services.stock_integration.shared_secret');

        if ($baseUrl === '' || $secret === '') {
            return 'URL PenjualanApp atau shared secret belum dikonfigurasi. Mapping tidak disimpan.';
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['X-Integration-Key' => $secret])
                ->timeout(15)
                ->post($baseUrl.'/api/integration/v1/mappings', $mapping);

            if (!$response->successful()) {
                return 'Sinkronisasi mapping ke PenjualanApp gagal (HTTP '.$response->status().'): '.substr((string) $response->json('message', $response->body()), 0, 300);
            }

            return null;
        } catch (\Throwable $exception) {
            report($exception);
            return 'PenjualanApp tidak dapat dihubungi. Mapping tidak disimpan di Rental.';
        }
    }

    private function penjualanConnection(): array
    {
        $partner = IntegrationPartner::query()
            ->where('system_code', 'penjualan')
            ->where('is_active', true)
            ->first();

        if ($partner) {
            return [
                'base_url' => rtrim((string) $partner->base_url, '/'),
                'api_key' => (string) $partner->remote_api_key,
            ];
        }

        // Backward compatibility while existing .env credentials are migrated.
        return [
            'base_url' => rtrim((string) config('services.stock_integration.penjualan_url'), '/'),
            'api_key' => (string) config('services.stock_integration.shared_secret'),
        ];
    }

    public function destroyAccessory(IntegrationAccessoryMapping $mapping)
    {
        abort_unless($mapping->remote_system === 'penjualan', 404);
        $mapping->delete();

        return back()->with('success', 'Mapping Accessories dihapus.');
    }

    public function destroyItem(IntegrationItemMapping $mapping)
    {
        abort_unless($mapping->remote_system === 'penjualan', 404);
        $mapping->delete();

        return back()->with('success', 'Mapping Item dihapus.');
    }
}
