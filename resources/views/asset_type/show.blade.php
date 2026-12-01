<x-layout>
    <h1>{{$assetType->name}}</h1>
    <a href="{{ route('asset-types.index') }}" class="btn btn-sm btn-primary">Kembali</a>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Aset Code</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assetType->asset as $a)
                <tr>
                    <td>{{ $a->asset_code }}</td>
                    <td>{{ $a->condition }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>