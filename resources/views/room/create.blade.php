<x-layout title="Input Data Ruangan">

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('rooms.store') }}">
        <h1 class="h3 mb-3">Input Data Ruangan</h1>
        @csrf
        @include('room._form', ['room' => null])
    </form>
</x-layout>