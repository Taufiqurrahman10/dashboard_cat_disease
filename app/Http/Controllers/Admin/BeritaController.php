<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar berita.
     */
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.beritas.index', compact('beritas'));
    }

    /**
     * Menampilkan form untuk membuat berita baru.
     */
    public function create()
    {
        return view('admin.beritas.create');
    }

    /**
     * Menyimpan berita baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'url_gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload gambar ke Supabase Storage (pastikan disk 'supabase' sudah dikonfigurasi)
        $path = $request->file('url_gambar')->store('public', 'supabase');
        $url = Storage::disk('supabase')->url($path);

        Berita::create([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'url_gambar' => $url,
            'penulis' => $request->penulis,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit berita.
     */
    public function edit(Berita $berita)
    {
        return view('admin.beritas.edit', compact('berita'));
    }

    /**
     * Mengupdate berita di database.
     */
    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'url_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $url = $berita->url_gambar;

        if ($request->hasFile('url_gambar')) {
            // Hapus gambar lama dari Supabase Storage
            $oldPath = str_replace(Storage::disk('supabase')->url(''), '', $berita->url_gambar);
            Storage::disk('supabase')->delete($oldPath);

            // Upload gambar baru
            $path = $request->file('url_gambar')->store('public', 'supabase');
            $url = Storage::disk('supabase')->url($path);
        }

        $berita->update([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'url_gambar' => $url,
            'penulis' => $request->penulis,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Menghapus berita dari database.
     */
    public function destroy(Berita $berita)
    {
        // Hapus gambar dari Supabase Storage
        $oldPath = str_replace(Storage::disk('supabase')->url(''), '', $berita->url_gambar);
        Storage::disk('supabase')->delete($oldPath);

        // Hapus data dari database
        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
