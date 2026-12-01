<x-layout>
    <h1 class="h3 mb-3">Aset</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('asset.create') }}" class="btn btn-sm btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Aset Code</th>
                    <th>Tipe</th>
                    <th>Kondisi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($asset as $a)
                <tr>
                    <td>{{ $a->asset_code }}</td>
                    <td>{{ $a->type->name??$a->type_code }}</td>
                    <td>{{ $a->condition }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('asset.edit', $a) }}" class="btn btn-sm btn-warning">Ubah</a>

                        <form action="{{ route('asset.destroy', $a) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Nonaktifkan aset ini?')">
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