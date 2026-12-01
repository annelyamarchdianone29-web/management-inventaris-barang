<div class="mb-3">
    <label class="form-label">Ruangan</label>
    <select name="room_code" class="form-select @error('room_code') is-invalid @enderror">
        <option value="">-- Pilih ruangan --</option>
        @foreach ($rooms as $r)
        <option value="{{ $r->room_code }}"
            @selected(old('room_code', $assetInRoom->room_code ?? '') == $r->room_code)>
            {{ $r->room_name }} ({{ $r->room_code }})
        </option>
        @endforeach
    </select>
    @error('room_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Aset</label>
    <select name="asset_code" class="form-select @error('asset_code') is-invalid @enderror">
        <option value="">-- Pilih aset --</option>
        @foreach ($assets as $a)
        <option value="{{ $a->asset_code }}"
            @selected(old('asset_code', $assetInRoom->asset_code ?? '') == $a->asset_code)>
            {{ $a->asset_code }}
        </option>
        @endforeach
    </select>
    @error('asset_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Pemohon</label>
    <input type="text" name="user" class="form-control @error('status') is-invalid @enderror"
        value="{{ old('user', $assetInRoom->user ?? '') }}">
    @error('user') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (['In', 'Out'] as $c)
        <option value="{{ $c }}" @selected(old('status', $asset->status ?? '') == $c)>{{ $c }}</option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('asset-in-rooms.index') }}" class="btn btn-secondary">Batal</a>