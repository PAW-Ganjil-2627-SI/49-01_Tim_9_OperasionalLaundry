<?php

namespace App\Http\Controllers;

use App\Models\KategoriMesin;
use App\Models\MesinPeralatan;
use Illuminate\Http\Request;

class MesinPeralatanController extends Controller
{
    public function index()
    {
        $outletId = $this->currentOutletId();
        $data_mesin = MesinPeralatan::with('kategori')
            ->where('outlet_id', $outletId)
            ->latest()
            ->get();
        $kategoris = KategoriMesin::all();
        $edit_data = null;

        return view('mesin-peralatan.index', compact('data_mesin', 'kategoris', 'edit_data'));
    }

    public function store(Request $request)
    {
        $outletId = $this->currentOutletId();
        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_mesin,id',
            'kode'        => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'kapasitas'   => 'required|integer|min:1',
            'status'      => 'required|in:Ready,Sedang Digunakan,Maintenance',
        ]);

        $validated['outlet_id'] = $outletId;

        MesinPeralatan::create($validated);

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function edit(MesinPeralatan $mesin_peralatan)
    {
        abort_if((int) $mesin_peralatan->outlet_id !== (int) $this->currentOutletId(), 403);

        $outletId = $this->currentOutletId();
        $data_mesin = MesinPeralatan::with('kategori')
            ->where('outlet_id', $outletId)
            ->latest()
            ->get();
        $kategoris = KategoriMesin::all();
        $edit_data = $mesin_peralatan;

        return view('mesin-peralatan.index', compact('data_mesin', 'kategoris', 'edit_data'));
    }

    public function update(Request $request, MesinPeralatan $mesin_peralatan)
    {
        abort_if((int) $mesin_peralatan->outlet_id !== (int) $this->currentOutletId(), 403);

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_mesin,id',
            'kode'        => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'kapasitas'   => 'required|integer|min:1',
            'status'      => 'required|in:Ready,Sedang Digunakan,Maintenance',
        ]);

        $mesin_peralatan->update($validated);

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(MesinPeralatan $mesin_peralatan)
    {
        abort_if((int) $mesin_peralatan->outlet_id !== (int) $this->currentOutletId(), 403);

        $mesin_peralatan->delete();

        return redirect()->route('mesin-peralatan.index')->with('success', 'Data mesin berhasil dihapus.');
    }
}