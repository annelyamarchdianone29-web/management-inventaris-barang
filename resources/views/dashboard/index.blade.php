<x-layout title="Dashboard">
    <h1 class="h3 mb-4">Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Penempatan bulan ini</div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('asset-in-rooms.create') }}" class="btn btn-outline-dark btn-sm">Catat</a>
                        <span class="display-5">{{ $total }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Aset masuk bulan ini</div>
                    <div class="display-5 mt-3">{{ $masuk }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Aset keluar bulan ini</div>
                    <div class="display-5 mt-3">{{ $keluar }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">History Penempatan Aset</div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($history as $h)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($h->moved_at)->format('d/m/Y H:i') }}</td>
                        <td>{{ $h->user }}</td>
                        <td>
                            <span class="badge text-bg-{{ $h->status === 'in' ? 'success' : 'warning' }}">
                                {{ $h->status === 'in' ? 'Masuk' : 'Keluar' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>