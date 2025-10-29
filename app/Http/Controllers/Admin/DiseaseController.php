<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    /**
     * Menampilkan daftar penyakit.
     */
    public function index()
    {
        $diseases = Disease::latest()->paginate(10);
        return view('admin.diseases.index', compact('diseases'));
    }

    /**
     * Menampilkan form untuk membuat penyakit baru.
     */
    public function create()
    {
        return view('admin.diseases.create');
    }

    /**
     * Menyimpan penyakit baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'disease_name' => 'required|string|max:255|unique:diseases',
            'description' => 'nullable|string',
            'temporary_treatment' => 'nullable|string',
        ]);

        Disease::create($request->all());

        return redirect()->route('diseases.index')->with('success', 'Penyakit berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit penyakit.
     */
    public function edit(Disease $disease)
    {
        return view('admin.diseases.edit', compact('disease'));
    }

    /**
     * Mengupdate penyakit di database.
     */
    public function update(Request $request, Disease $disease)
    {
        $request->validate([
            'disease_name' => 'required|string|max:255|unique:diseases,disease_name,' . $disease->id,
            'description' => 'nullable|string',
            'temporary_treatment' => 'nullable|string',
        ]);

        $disease->update($request->all());

        return redirect()->route('diseases.index')->with('success', 'Penyakit berhasil diperbarui.');
    }

    /**
     * Menghapus penyakit dari database.
     */
    public function destroy(Disease $disease)
    {
        $disease->delete();
        return redirect()->route('diseases.index')->with('success', 'Penyakit berhasil dihapus.');
    }
}
