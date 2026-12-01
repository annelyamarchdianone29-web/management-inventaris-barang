<div class="mb-3">
    <label class="form-label">Kode Tipe</label>
    <input type="text" name="type_code" class="form-control @error('type_code') is-invalid @enderror"
           value="{{ old('type_code', $assetType->type_code ?? '') }}">
    @error('type_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $assetType->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Merek</label>
    <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
           value="{{ old('brand', $assetType->brand ?? '') }}">
    @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Jumlah</label>
    <input type="number" name="quantity" min="0" class="form-control @error('quantity') is-invalid @enderror"
           value="{{ old('quantity', $assetType->quantity ?? '') }}">
    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="price" min="0" class="form-control @error('price') is-invalid @enderror"
           value="{{ old('price', $assetType->price ?? '') }}">
    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Tanggal Transaksi</label>
    <input type="date" name="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror"
           value="{{ old('transaction_date', substr($assetType->transaction_date ?? '', 0, 10)) }}">
    @error('transaction_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('asset-types.index') }}" class="btn btn-secondary">Batal</a>