<?php

namespace App\Http\Controllers;

use App\Models\AssetInRoom;
use App\Http\Requests\StoreAssetInRoomRequest;
use App\Http\Requests\UpdateAssetInRoomRequest;
use App\Models\Asset;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;

class AssetInRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assetInRoom = AssetInRoom::with(['room'])->orderByDesc('moved_at')
            ->get();
        return view('asset_in_room.index', compact('assetInRoom'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('asset_in_room.create', [
            'rooms'  => Room::orderBy('room_code')->get(),
            'assets' => Asset::orderBy('asset_code')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssetInRoomRequest $request): RedirectResponse
    {
        // Cegah status ganda: aset yang sudah In tidak bisa In lagi (dan sebaliknya)
        $last = AssetInRoom::where('asset_code', $request->asset_code)->latest('id')->first();
        if ($last && strtolower($last->status) === strtolower($request->status)) {
            return back()->withInput()->withErrors([
                'status' => 'Aset ini sudah berstatus ' . $last->status . '.',
            ]);
        }

        AssetInRoom::create($request->validated());
        return redirect()->route('asset-in-rooms.index')->with('success', 'Penempatan aset berhasil dicatat.');
    }



    /**
     * Display the specified resource.
     */
    public function show(AssetInRoom $assetInRoom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetInRoom $assetInRoom)
    {
        return view('assetInRoom.edit', compact('asset-in-rooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssetInRoomRequest $request, AssetInRoom $assetInRoom)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetInRoom $assetInRoom)
    {
        //
    }
}
