<?php

namespace App\Http\Controllers;

use App\Models\KategoriMesin;
use App\Models\Mesin;
use App\Models\MesinPeralatan;
use Illuminate\Http\Request;

class MesinPeralatanController extends Controller
{
    public function index()
    {
        $data_mesin = MesinPeralatan::with('kategori')->latest()->get();
        $kategoris = KategoriMesin::all();
        $edit_data = null;

        return view('mesin-peralatan.index', compact('data_mesin', 'kategoris', 'edit_data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_mesin,id',
            'kode'        => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'kapasitas'   => 'required|integer|min:1',
            'status'      => 'required|in:Ready,Sedang Digunakan,Maintenance',
        ]);

        MesinPeralatan::create($validated);

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function edit(MesinPeralatan $mesin)
    {
        $data_mesin = MesinPeralatan::with('kategori')->latest()->get();
        $kategoris = KategoriMesin::all();
        $edit_data = $mesin;

        return view('mesin-peralatan.index', compact('data_mesin', 'kategoris', 'edit_data'));
    }

    public function update(Request $request, MesinPeralatan $mesin)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_mesin,id',
            'kode'        => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'kapasitas'   => 'required|integer|min:1',
            'status'      => 'required|in:Ready,Sedang Digunakan,Maintenance',
        ]);

        $mesin->update($validated);

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(MesinPeralatan $mesin)
    {
        $mesin->delete();

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil dihapus.');
    }
}