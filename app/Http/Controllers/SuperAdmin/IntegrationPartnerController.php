<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\IntegrationPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IntegrationPartnerController extends Controller
{
    private const SYSTEMS = [
        'penjualan' => 'PenjualanApp',
        'rentaldhyas' => 'RentalDhyas',
        'rentalapp' => 'RentalApp',
    ];

    public function index()
    {
        return view('superadmin.integrations.index', [
            'partners' => IntegrationPartner::orderBy('name')->get(),
            'systems' => self::SYSTEMS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'system_code' => ['required', 'string', Rule::in(array_keys(self::SYSTEMS)), 'unique:integration_partners,system_code'],
            'base_url' => ['nullable', 'url', 'max:500'],
            'remote_api_key' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'can_request_accessories' => ['nullable', 'boolean'],
            'can_request_items' => ['nullable', 'boolean'],
            'can_provide_accessories' => ['nullable', 'boolean'],
            'can_provide_items' => ['nullable', 'boolean'],
        ]);

        $plainKey = 'adh_' . Str::random(64);
        $partner = IntegrationPartner::create([
            'system_code' => $data['system_code'],
            'name' => self::SYSTEMS[$data['system_code']],
            'base_url' => isset($data['base_url']) ? rtrim($data['base_url'], '/') : null,
            'api_key' => $plainKey,
            'remote_api_key' => $data['remote_api_key'] ?? null,
            'api_key_hash' => hash('sha256', $plainKey),
            'is_active' => (bool) ($data['is_active'] ?? false),
            'permissions' => $this->permissions($data),
        ]);

        return redirect()->route('superadmin.integrations.index')
            ->with('new_integration_key', $plainKey)
            ->with('success', $partner->name . ' berhasil didaftarkan. Simpan API Key yang ditampilkan karena hanya ditampilkan saat dibuat.');
    }

    public function update(Request $request, IntegrationPartner $integration)
    {
        $data = $request->validate([
            'base_url' => ['nullable', 'url', 'max:500'],
            'remote_api_key' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'can_request_accessories' => ['nullable', 'boolean'],
            'can_request_items' => ['nullable', 'boolean'],
            'can_provide_accessories' => ['nullable', 'boolean'],
            'can_provide_items' => ['nullable', 'boolean'],
        ]);

        $changes = [
            'base_url' => isset($data['base_url']) ? rtrim($data['base_url'], '/') : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'permissions' => $this->permissions($data),
        ];
        if (!empty($data['remote_api_key'])) {
            $changes['remote_api_key'] = $data['remote_api_key'];
        }
        $integration->update($changes);

        return back()->with('success', 'Pengaturan koneksi ' . $integration->name . ' diperbarui.');
    }

    public function regenerateKey(IntegrationPartner $integration)
    {
        $plainKey = 'adh_' . Str::random(64);
        $integration->update([
            'api_key' => $plainKey,
            'api_key_hash' => hash('sha256', $plainKey),
        ]);

        return back()->with('new_integration_key', $plainKey)
            ->with('success', 'API Key baru berhasil dibuat. API Key lama langsung tidak berlaku.');
    }

    private function permissions(array $data): array
    {
        return [
            'request_accessories' => (bool) ($data['can_request_accessories'] ?? false),
            'request_items' => (bool) ($data['can_request_items'] ?? false),
            'provide_accessories' => (bool) ($data['can_provide_accessories'] ?? false),
            'provide_items' => (bool) ($data['can_provide_items'] ?? false),
        ];
    }
}