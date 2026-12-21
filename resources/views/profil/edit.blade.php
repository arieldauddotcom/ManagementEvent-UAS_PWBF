@extends('layouts.app')
@section('judul', 'Edit Profil')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="mb-1">Edit Profil</h3>
        <p class="text-muted mb-0">Kelola informasi akun dan keamanan password kamu.</p>
    </div>
    <div>
        <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-primary' }} px-3 py-2">
            Role: {{ strtoupper($user->role) }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold bg-white">
                Informasi Profil
            </div>
            <div class="card-body">
                <form action="{{ route('profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP / WhatsApp <span class="text-muted small">(opsional)</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                               placeholder="Contoh: 081234567890"
                               class="form-control @error('no_hp') is-invalid @enderror">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bio Singkat <span class="text-muted small">(opsional)</span></label>
                        <textarea name="bio" rows="3"
                                  placeholder="Ceritakan singkat tentang diri kamu..."
                                  class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold bg-white">
                Ubah Password
            </div>
            <div class="card-body">
                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="password_lama"
                               class="form-control @error('password_lama') is-invalid @enderror" required>
                        @error('password_lama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Update Password
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body small text-muted">
                <div class="fw-semibold text-dark mb-1">Ringkasan Akun</div>
                <div>Terdaftar sejak: {{ $user->created_at?->format('d M Y') ?? '-' }}</div>
                <div>Terakhir diperbarui: {{ $user->updated_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
