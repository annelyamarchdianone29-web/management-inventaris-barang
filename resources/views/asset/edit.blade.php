<x-layout title="Update Aset">
    <h1 class="h3 mb-3">Update Aset </h1>

    <form method="POST" action="{{ route('asset.update', $product) }}">
        @csrf
        @method('PUT')
        @include('asset._form', ['asset' => $asset])
    </form>
</x-layout>