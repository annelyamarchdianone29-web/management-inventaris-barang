<x-layout>
    <h1 class="h3 mb-3">Laporan Inventaris Aset per Ruangan</h1>

    <form method="GET" action="{{ route('reports.inventory') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">Ruangan</label>
            <select name="room_code" class="form-select">
                <option value="">Semua Ruangan</option>
                @foreach ($rooms as $r)
                    <option value="{{ $r->room_code }}" @selected($roomCode == $r->room_code)>
                        {{ $r->room_code }} - {{ $r->room_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Tampilkan</button>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('reports.inventory.pdf', ['room_code' => $roomCode, 'mode' => 'stream']) }}"
               target="_blank" class="btn btn-outline-dark">Lihat / Cetak PDF</a>
            <a href="{{ route('reports.inventory.pdf', ['room_code' => $roomCode]) }}"
               class="btn btn-success">Unduh PDF</a>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted">Total aset</div><div class="display-6">{{ $totalAset }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted">Aset rusak</div><div class="display-6">{{ $totalRusak }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted">Total nilai aset</div>
            <div class="display-6">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
        </div></div></div>
    </div>

    @forelse ($groups as $code => $items)
        <div class="card mb-3">
            <div class="card-header">
                {{ $code }} - {{ $items->first()->room?->room_name }}
                ({{ $items->count() }} aset)
            </div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Kode Aset</th><th>Nama</th><th>Merek</th>
                            <th>Kondisi</th><th class="text-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $i)
                            <tr>
                                <td>{{ $i->asset_code }}</td>
                                <td>{{ $i->asset?->type?->name }}</td>
                                <td>{{ $i->asset?->type?->brand }}</td>
                                <td>{{ $i->asset?->condition }}</td>
                                <td class="text-end">{{ number_format($i->asset?->type?->price ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada aset yang tercatat di ruangan.</div>
    @endforelse
</x-layout>
