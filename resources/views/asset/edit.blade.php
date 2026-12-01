<x-layout title="Update Aset">

    <form method="POST" action="{{ route('asset.update', $asset) }}">
        <h1 class="h3 mb-3">Update Aset </h1>
        @csrf
        @method('PUT')
        @include('asset._form', ['asset' => $asset])
    </form>
</x-layout>