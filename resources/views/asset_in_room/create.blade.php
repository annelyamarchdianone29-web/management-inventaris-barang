<x-layout title="Penempatan Aset">
    <h1 class="h3 mb-3">Penempatan Aset</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('asset-in-rooms.store') }}">
        @csrf
        @include('asset_in_room._form', ['asset_in_room' => null])
    </form>
</x-layout>