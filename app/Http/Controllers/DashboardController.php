<?php

namespace App\Http\Controllers;

use App\Models\AssetInRoom;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bulanIni = AssetInRoom::whereBetween('moved_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ]);

        $periode = AssetInRoom::where('moved_at', '>=', now()->subDays(30));

        $total  = (clone $periode)->count();
        $masuk  = (clone $periode)->where('status', 'in')->count();
        $keluar = (clone $periode)->where('status', 'out')->count();

        $history = AssetInRoom::latest('moved_at')->limit(10)->get();

        return view('dashboard.index', compact('total', 'masuk', 'keluar', 'history'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
