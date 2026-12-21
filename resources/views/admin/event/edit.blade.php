@extends('layouts.app')
@section('judul', 'Ubah Event')

@section('isi')
<h3>Ubah Event</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.event.update', $event) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ old('kategori_id', $event->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $event->judul) }}"
                       class="form-control @error('judul') is-invalid @enderror">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}"
                       class="form-control @error('lokasi') is-invalid @enderror">
                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
    <label class="form-label">Harga Tiket (Rp, isi 0 jika gratis)</label>
    <input type="number" name="harga" value="{{ old('harga', $event->harga) }}"
           class="form-control @error('harga') is-invalid @enderror">
    @error('harga')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal & Jam</label>
                    <input type="datetime-local" name="tanggal_event"
                           value="{{ old('tanggal_event', $event->tanggal_event->format('Y-m-d\TH:i')) }}"
                           class="form-control @error('tanggal_event') is-invalid @enderror">
                    @error('tanggal_event')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Kuota</label>
                    <input type="number" name="kuota" value="{{ old('kuota', $event->kuota) }}"
                           class="form-control @error('kuota') is-invalid @enderror">
                    @error('kuota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>draft</option>
                        <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>published</option>
                        <option value="closed" {{ old('status', $event->status) == 'closed' ? 'selected' : '' }}>closed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <div class="d-flex align-items-start gap-3">
                    <img src="{{ $event->urlGambar() }}" alt="Gambar {{ $event->judul }}"
                         class="rounded border object-fit-cover flex-shrink-0" width="180" height="100">
                    <div class="flex-grow-1">
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format JPG, PNG, atau WebP, maksimal 5 MB. Biarkan kosong jika tidak ingin mengganti gambar.</div>
                        @if ($event->gambar)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus-gambar">
                                <label class="form-check-label" for="hapus-gambar">Hapus gambar (kembali ke gambar default)</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.event.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection