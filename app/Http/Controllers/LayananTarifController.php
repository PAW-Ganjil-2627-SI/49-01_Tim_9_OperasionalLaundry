<?php

namespace App\Http\Controllers;

use App\Models\LayananTarif;
use Illuminate\Http\Request;

class LayananTarifController extends Controller
{
    public function index()
    {
        $data_layanan = LayananTarif::all();
        $edit_data = null;
        return view('layanan-tarif.index', compact('data_layanan', 'edit_data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_layanan' => 'required|string|max:10|unique:layanan,id_layanan',
            'kategori' => 'required|string|max:20',
            'nama_layanan' => 'required|string|max:50',
            'harga_reguler' => 'required|integer|min:0',
            'harga_express' => 'required|integer|min:0',
        ]);

        LayananTarif::create($request->all());

        return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data_layanan = LayananTarif::all();
        $edit_data = LayananTarif::where('id_layanan', $id)->firstOrFail();
        return view('layanan-tarif.index', compact('data_layanan', 'edit_data'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'id_layanan' => 'required|string|max:10|unique:layanan,id_layanan,' . $id . ',id_layanan',
        'kategori' => 'required|string|max:20',
        'nama_layanan' => 'required|string|max:50',
        'harga_reguler' => 'required|integer|min:0',
        'harga_express' => 'required|integer|min:0',
    ]);

    // Cari data berdasarkan ID lama sebelum diubah
    $layanan = LayananTarif::where('id_layanan', $id)->firstOrFail();

    // Update semua kolom termasuk id_layanan jika ada perubahan/typo
    $layanan->update([
        'id_layanan' => $request->id_layanan,
        'kategori' => $request->kategori,
        'nama_layanan' => $request->nama_layanan,
        'harga_reguler' => $request->harga_reguler,
        'harga_express' => $request->harga_express,
    ]);

    return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil diupdate!');
}

    public function destroy($id)
    {
        $layanan = LayananTarif::where('id_layanan', $id)->firstOrFail();
        $layanan->delete();

        return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil dihapus!');
    }
}