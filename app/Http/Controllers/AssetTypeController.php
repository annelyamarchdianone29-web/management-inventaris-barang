<?php

namespace App\Http\Controllers;

use App\Models\AssetType;
use App\Models\AssetInRoom;
use App\Http\Requests\StoreAssetTypeRequest;
use App\Http\Requests\UpdateAssetTypeRequest;
use Illuminate\Http\RedirectResponse;


class AssetTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Status terakhir tiap aset = catatan transaksi dengan id terbesar
        $latestIds = AssetInRoom::selectRaw('MAX(id)')->groupBy('asset_code');
        $latest = AssetInRoom::whereIn('id', $latestIds)->get()->keyBy('asset_code');

        $assetTypes = AssetType::with('asset')->get()->map(function ($t) use ($latest) {
            $status = fn ($a) => strtolower($latest[$a->asset_code]->status ?? '');

            $t->total = $t->asset->count();                                              // total unit
            $t->stok  = $t->asset->filter(fn ($a) => $status($a) === 'in')->count();     // stok (masuk)
            $t->keluar = $t->asset->filter(fn ($a) => $status($a) === 'out')->count();   // keluar
            $t->belum = $t->total - $t->stok - $t->keluar;                               // belum ada transaksi
            $t->rusak = $t->asset->filter(fn ($a) => strtolower($a->condition) === 'broken')->count();
            return $t;
        });

        return view('asset_type.index', compact('assetTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('asset_type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssetTypeRequest $request): RedirectResponse
    {
        AssetType::create($request->validated());
        return redirect()->route('asset-types.index')->with('success', 'Tipe aset berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetType $assetType)
    {
        $assetType->load('asset');
        return view('asset_type.show', compact('assetType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetType $assetType)
    {
        return view('asset_type.edit', compact('assetType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssetTypeRequest $request, AssetType $assetType)
    {
        $assetType->update($request->validated());
        return redirect()->route('asset-types.index')->with('success', 'Tipe aset berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetType $assetType)
    {
        if ($assetType->asset()->exists()) {
            return back()->with('error', 'Tipe aset masih dipakai oleh aset, tidak bisa dihapus.');
        }

        $assetType->delete();
        return redirect()->route('asset-types.index')->with('success', 'Tipe aset berhasil dihapus.');
    }
}
