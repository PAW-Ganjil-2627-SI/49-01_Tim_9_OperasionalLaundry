<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\LayananTarif;
use Illuminate\Http\Request;

class LayananTarifController extends Controller
{
    public function index()
    {
        $outletId = $this->currentOutletId();
        $data_layanan = LayananTarif::with('jenisLayanan')
            ->where('outlet_id', $outletId)
            ->get();
        $jenis_layanan = JenisLayanan::orderBy('id')->get();
        $edit_data = null;

        return view('layanan-tarif.index', compact('data_layanan', 'jenis_layanan', 'edit_data'));
    }

    public function store(Request $request)
    {
        $outletId = $this->currentOutletId();
        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $request->validate([
            'id_layanan'       => 'required|string|max:10|unique:layanan_tarif,id_layanan',
            'jenis_layanan_id' => 'required|exists:jenis_layanan,id',
            'nama_layanan'     => 'required|string|max:50',
            'harga_reguler'    => 'required|integer|min:0',
            'harga_express'    => 'required|integer|min:0',
        ]);

        LayananTarif::create([
            'outlet_id'        => $outletId,
            'id_layanan'       => $request->id_layanan,
            'jenis_layanan_id' => $request->jenis_layanan_id,
            'nama_layanan'     => $request->nama_layanan,
            'harga_reguler'    => $request->harga_reguler,
            'harga_express'    => $request->harga_express,
        ]);

        return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $outletId = $this->currentOutletId();
        $data_layanan = LayananTarif::with('jenisLayanan')
            ->where('outlet_id', $outletId)
            ->get();
        $jenis_layanan = JenisLayanan::orderBy('id')->get();
        $edit_data = LayananTarif::where('outlet_id', $outletId)
            ->where('id_layanan', $id)
            ->firstOrFail();

        return view('layanan-tarif.index', compact('data_layanan', 'jenis_layanan', 'edit_data'));
    }

    public function update(Request $request, $id)
    {
        $outletId = $this->currentOutletId();
        $layanan = LayananTarif::where('outlet_id', $outletId)
            ->where('id_layanan', $id)
            ->firstOrFail();

        $request->validate([
            'id_layanan'       => 'required|string|max:10|unique:layanan_tarif,id_layanan,' . $layanan->id_layanan . ',id_layanan',
            'jenis_layanan_id' => 'required|exists:jenis_layanan,id',
            'nama_layanan'     => 'required|string|max:50',
            'harga_reguler'    => 'required|integer|min:0',
            'harga_express'    => 'required|integer|min:0',
        ]);

        $layanan->update([
            'id_layanan'       => $request->id_layanan,
            'jenis_layanan_id' => $request->jenis_layanan_id,
            'nama_layanan'     => $request->nama_layanan,
            'harga_reguler'    => $request->harga_reguler,
            'harga_express'    => $request->harga_express,
        ]);

        return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $outletId = $this->currentOutletId();
        $layanan = LayananTarif::where('outlet_id', $outletId)
            ->where('id_layanan', $id)
            ->firstOrFail();
        $layanan->delete();

        return redirect()->route('layanan-tarif.index')->with('success', 'Data layanan berhasil dihapus!');
    }
}