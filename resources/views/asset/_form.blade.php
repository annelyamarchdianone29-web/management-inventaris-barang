<div class="mb-3">
    <label class="form-label">Kode Aset</label>
    <input type="text" name="asset_code" class="form-control @error('asset_code') is-invalid @enderror"
           value="{{ old('asset_code', $asset->asset_code ?? '') }}">
    @error('asset_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Tipe Aset</label>
    <select name="type_code" class="form-select @error('type_code') is-invalid @enderror">
        <option value="">-- Pilih tipe --</option>
        @foreach ($types as $t)
            <option value="{{ $t->type_code }}"
                @selected(old('type_code', $asset->type_code ?? '') == $t->type_code)>
                {{ $t->name }} ({{ $t->type_code }})
            </option>
        @endforeach
    </select>
    @error('type_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Kondisi</label>
    <select name="condition" class="form-select @error('condition') is-invalid @enderror">
        @foreach (['Good', 'Broken'] as $c)
            <option value="{{ $c }}" @selected(old('condition', $asset->condition ?? '') == $c)>{{ $c }}</option>
        @endforeach
    </select>
    @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('asset.index') }}" class="btn btn-secondary">Batal</a>