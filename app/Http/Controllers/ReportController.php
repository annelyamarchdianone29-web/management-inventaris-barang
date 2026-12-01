<?php

namespace App\Http\Controllers;

use App\Models\AssetInRoom;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Ambil posisi terakhir tiap aset. Aset dianggap "ada di ruangan"
     * jika catatan terakhirnya berstatus 'in'.
     */
    private function inventoryData(?string $roomCode): array
    {
        $latestIds = AssetInRoom::selectRaw('MAX(id)')->groupBy('asset_code');

        $items = AssetInRoom::with(['room', 'asset.type'])
            ->whereIn('id', $latestIds)
            ->where('status', 'in')
            ->when($roomCode, fn($q) => $q->where('room_code', $roomCode))
            ->orderBy('room_code')
            ->orderBy('asset_code')
            ->get();

        return [
            'groups'      => $items->groupBy('room_code'),
            'totalAset'   => $items->count(),
            'totalNilai'  => $items->sum(fn($i) => $i->asset?->type?->price ?? 0),
            'totalRusak'  => $items->filter(fn($i) => strtolower($i->asset?->condition ?? '') === 'broken')->count(),
            'roomLabel'   => $roomCode
                ? (Room::withTrashed()->where('room_code', $roomCode)->value('room_name') ?? $roomCode)
                : 'Semua Ruangan',
            'printedAt'   => now()->format('d-m-Y H:i'),
        ];
    }

    /* Halaman pratinjau + filter ruangan. */
    public function inventory(Request $request)
    {
        $roomCode = $request->query('room_code');

        return view('report.index', $this->inventoryData($roomCode) + [
            'rooms'    => Room::orderBy('room_code')->get(),
            'roomCode' => $roomCode,
        ]);
    }

    /** Unduh (atau buka di tab baru dengan ?mode=stream) laporan dalam PDF. */
    public function inventoryPdf(Request $request)
    {
        $pdf = Pdf::loadView('report.inventory_pdf', $this->inventoryData($request->query('room_code')))
            ->setPaper('a4', 'portrait');

        $name = 'laporan-inventaris-' . now()->format('Ymd-His') . '.pdf';

        return $request->query('mode') === 'stream'
            ? $pdf->stream($name)
            : $pdf->download($name);
    }
}
