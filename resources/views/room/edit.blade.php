<x-layout title="Update Ruangan">
    <h1 class="h3 mb-3">Update Ruangan</h1>

    <form method="POST" action="{{ route('rooms.update', $room) }}">
        @csrf
        @method('PUT')
        @include('room._form', ['room' => $room])
    </form>
</x-layout>