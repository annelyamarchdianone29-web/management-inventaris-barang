<x-layout title="Input Data Aset">
    <h1 class="h3 mb-3">Input Data Aset</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('asset.store') }}">
        @csrf
        @include('asset._form', ['asset' => null])
    </form>
</x-layout>