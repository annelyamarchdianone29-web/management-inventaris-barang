<x-layout>
    <h1 class="h3 mb-3">Penempatan Aset</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('asset-in-rooms.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Moved At</th>
                    <th>Asset Code</th>
                    <th>Room Code</th>
                    <th>Nama Aset</th>
                    <th>Pengaju</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assetInRoom as $ai)
                <tr>
                    <td>{{ $ai->moved_at }}</td>
                    <td>{{ $ai->asset->type_code }}{{ $ai->asset_code }}</td>
                    <td>{{ $ai->room->room_name??$ai->room_code }}</td>
                    <td>{{ $ai->asset->type->name }}</td>
                    <td>{{ $ai->user }}</td>
                    <td>{{ $ai->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>