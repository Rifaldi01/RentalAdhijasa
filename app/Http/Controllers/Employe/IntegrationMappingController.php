<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\IntegrationAccessoryMapping;
use App\Models\IntegrationItemMapping;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IntegrationMappingController extends Controller
{
    public function index()
    {
        return view('employe.integration.mappings', [
            'accessories' => Accessories::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
            'accessoryMappings' => IntegrationAccessoryMapping::with('accessory')->where('remote_system', 'penjualan')->latest()->paginate(10, ['*'], 'accessory_page'),
            'itemMappings' => IntegrationItemMapping::with('item')->where('remote_system', 'penjualan')->latest()->paginate(10, ['*'], 'item_page'),
        ]);
    }

    public function storeAccessory(Request $request)
    {
        $data = $request->validate([
            'accessories_id' => ['required', 'integer', 'exists:accessories,id', Rule::unique('integration_accessory_mappings', 'accessories_id')->where('remote_system', 'penjualan')],
            'remote_accessories_id' => ['required', 'integer', 'min:1', Rule::unique('integration_accessory_mappings', 'remote_accessories_id')->where('remote_system', 'penjualan')],
        ]);

        IntegrationAccessoryMapping::create([
            'integration_uuid' => (string) Str::uuid(),
            'remote_system' => 'penjualan',
            'accessories_id' => $data['accessories_id'],
            'remote_accessories_id' => $data['remote_accessories_id'],
        ]);

        return back()->with('success', 'Mapping Accessories berhasil ditambahkan.');
    }

    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id', Rule::unique('integration_item_mappings', 'item_id')->where('remote_system', 'penjualan')],
            'remote_item_id' => ['required', 'integer', 'min:1', Rule::unique('integration_item_mappings', 'remote_item_id')->where('remote_system', 'penjualan')],
        ]);

        $item = Item::findOrFail($data['item_id']);

        IntegrationItemMapping::create([
            'integration_uuid' => (string) Str::uuid(),
            'remote_system' => 'penjualan',
            'item_id' => $item->id,
            'remote_item_id' => $data['remote_item_id'],
            'serial_number' => $item->no_seri,
        ]);

        return back()->with('success', 'Mapping Item berhasil ditambahkan.');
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
