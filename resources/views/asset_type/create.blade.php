<x-layout title="Input Data Tipe Aset">
    <h1 class="h3 mb-3">Input Data Tipe Aset</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('asset-types.store') }}">
        @csrf
        @include('asset_type._form', ['assetType' => null])
    </form>
</x-layout>