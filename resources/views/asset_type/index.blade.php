<x-layout>
    <h1 class="h3 mb-3">Tipe Aset</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('asset-types.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Type Code</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Total Unit</th>
                    <th>Stok (Masuk)</th>
                    <th>Keluar</th>
                    <th>Belum Dicatat</th>
                    <th>Rusak</th>
                    <th>Harga</th>
                    <th>Transaction Date</th>
                    <th>Rincian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assetTypes as $at)
                <tr>
                    <td>{{ $at->type_code }}</td>
                    <td>{{ $at->name }}</td>
                    <td>{{ $at->brand }}</td>
                    <td>{{ $at->total }}</td>
                    <td>{{ $at->stok }}</td>
                    <td>{{ $at->keluar }}</td>
                    <td>{{ $at->belum }}</td>
                    <td>{{ $at->rusak }}</td>
                    <td>{{ $at->price }}</td>
                    <td>{{ $at->transaction_date }}</td>
                    <td><a href="{{route('asset-types.show',$at)}}" class="btn btn-primary">
                            detail
                        </a></td>
                    <td class="text-nowrap">
                        <a href="{{ route('asset-types.edit', $at) }}" class="btn btn-sm btn-warning">Ubah</a>

                        <form action="{{ route('asset-types.destroy', $at) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Nonaktifkan tipe aset ini?')">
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