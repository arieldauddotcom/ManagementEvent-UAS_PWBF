<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $daftarKategori = Kategori::withCount('event')->latest()->paginate(10);

        return view('admin.kategori.index', compact('daftarKategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100|unique:kategori,nama',
            'deskripsi' => 'nullable|max:500',
        ]);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => [
                'required',
                'max:100',
                Rule::unique('kategori', 'nama')->ignore($kategori->id),
            ],
            'deskripsi' => 'nullable|max:500',
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->event()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai event.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil dihapus.');
    }
}