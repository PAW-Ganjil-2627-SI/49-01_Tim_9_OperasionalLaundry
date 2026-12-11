<?php

namespace App\Http\Controllers;

use App\Models\DataPelanggan;
use Illuminate\Http\Request;

class DataPelangganController extends Controller
{
    public function index()
    {
        $outletId = $this->currentOutletId();

        $pelanggans = DataPelanggan::where('outlet_id', $outletId)
            ->orderByDesc('id')
            ->get();

        return view('data-pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('data-pelanggan.create');
    }

    public function store(Request $request)
    {
        $outletId = $this->currentOutletId();
        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'catatan_khusus' => ['nullable', 'string'],
        ]);

        $validated['outlet_id'] = $outletId;

        DataPelanggan::create($validated);

        return redirect()
            ->route('data-pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(DataPelanggan $pelanggan)
    {
        abort_if((int) $pelanggan->outlet_id !== (int) $this->currentOutletId(), 403);

        return view('data-pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, DataPelanggan $pelanggan)
    {
        abort_if((int) $pelanggan->outlet_id !== (int) $this->currentOutletId(), 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'catatan_khusus' => ['nullable', 'string'],
        ]);

        $pelanggan->update($validated);

        return redirect()
            ->route('data-pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(DataPelanggan $pelanggan)
    {
        abort_if((int) $pelanggan->outlet_id !== (int) $this->currentOutletId(), 403);

        $pelanggan->delete();

        return redirect()
            ->route('data-pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}