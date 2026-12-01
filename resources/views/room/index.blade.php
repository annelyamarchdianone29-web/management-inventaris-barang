<x-layout>
    <h1 class="h3 mb-3">Ruangan</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Room Code</th>
                    <th>Nama Ruangan</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($room as $r)
                <tr>
                    <td>{{ $r->room_code }}</td>
                    <td>{{ $r->room_name }}</td>
                    <td>{{ $r->location }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('rooms.edit', $r) }}" class="btn btn-sm btn-warning">Ubah</a>

                        <form action="{{ route('rooms.destroy', $r) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Nonaktifkan ruangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>