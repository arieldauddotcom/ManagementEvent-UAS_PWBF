@extends('layouts.app')
@section('judul', 'Kategori')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kategori</h3>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah Event</th>
                <th style="width: 160px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarKategori as $kategori)
                <tr>
                    <td>{{ $daftarKategori->firstItem() + $loop->index }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td>{{ $kategori->deskripsi ?? '-' }}</td>
                    <td>{{ $kategori->event_count }}</td>
                    <td>
                        <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $daftarKategori->links() }}</div>
@endsection