<div class="mb-3">
    <label class="form-label">Kode Ruangan</label>
    <input type="text" name="room_code" class="form-control" @readonly($room)
       value="{{ old('room_code', $room->room_code ?? '') }}">
    @error('room_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nama Ruangan</label>
    <input type="text" name="room_name" class="form-control @error('room_name') is-invalid @enderror"
           value="{{ old('room_name', $room->room_name ?? '') }}">
    @error('room_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
           value="{{ old('location', $room->location ?? '') }}">
    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>