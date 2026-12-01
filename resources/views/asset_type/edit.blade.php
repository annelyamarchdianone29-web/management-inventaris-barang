<x-layout title="Update Tipe Aset">
    <h1 class="h3 mb-3">Update Tipe Aset</h1>

    <form method="POST" action="{{ route('asset-types.update', $assetType) }}">
        @csrf
        @method('PUT')
        @include('asset_type._form', ['assetType' => $assetType])
    </form>
</x-layout>