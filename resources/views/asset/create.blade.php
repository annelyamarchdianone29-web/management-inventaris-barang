<x-layout title="Input Data Aset">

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
        <h1 class="h3 mb-3">Input Data Aset</h1>
        @csrf
        @include('asset._form', ['asset' => null])
    </form>
</x-layout>