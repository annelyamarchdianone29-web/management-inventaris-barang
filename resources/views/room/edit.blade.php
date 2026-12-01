<x-layout title="Update Ruangan">

    <form method="POST" action="{{ route('rooms.update', $room) }}">
        <h1 class="h3 mb-3">Update Ruangan</h1>
        @csrf
        @method('PUT')
        @include('room._form', ['room' => $room])
    </form>
</x-layout>