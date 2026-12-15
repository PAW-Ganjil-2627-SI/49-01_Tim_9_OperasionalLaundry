<?php

namespace App\Http\Controllers;

use App\Models\BahanPembersih;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanPembersihController extends Controller
{
    // MENAMPILKAN DATA BAHAN PEMBERSIH
    public function index()
    {
        $outletId = $this->currentOutletId();

        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $data_bahan = BahanPembersih::with('supplier')
            ->where('outlet_id', $outletId)
            ->latest()
            ->get();

        $suppliers = Supplier::where('outlet_id', $outletId)
            ->orderBy('nama_supplier')
            ->get();

        $edit_data = null;

        return view('bahan-pembersih.index',
            compact('data_bahan', 'suppliers', 'edit_data')
        );
    }

    // MENAMBAHKAN DATA BAHAN PEMBERSIH
    public function store(Request $request)
    {
        $outletId = $this->currentOutletId();

        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $validated = $this->validateBahan($request, $outletId);

        $validated['outlet_id'] = $outletId;

        BahanPembersih::create($validated);

        return redirect()->route('bahan-pembersih.index')
            ->with('success', 'Data bahan pembersih berhasil ditambahkan.');
    }

    // MENAMPILKAN FORM EDIT
    public function edit(BahanPembersih $bahan_pembersih)
    {
        $this->authorizeOutlet($bahan_pembersih);

        $outletId = $this->currentOutletId();

        $data_bahan = BahanPembersih::with('supplier')
            ->where('outlet_id', $outletId)
            ->latest()
            ->get();

        $suppliers = Supplier::where('outlet_id', $outletId)
            ->orderBy('nama_supplier')
            ->get();

        $edit_data = $bahan_pembersih;

        return view('bahan-pembersih.index',
            compact('data_bahan', 'suppliers', 'edit_data')
        );
    }

    // MEMPERBARUI DATA BAHAN PEMBERSIH
    public function update(Request $request, BahanPembersih $bahan_pembersih)
    {
        $this->authorizeOutlet($bahan_pembersih);

        $outletId = $this->currentOutletId();

        $validated = $this->validateBahan($request, $outletId);

        $bahan_pembersih->update($validated);

        return redirect()->route('bahan-pembersih.index')
            ->with('success', 'Data bahan pembersih berhasil diperbarui.');
    }

    // MENGHAPUS DATA BAHAN PEMBERSIH
    public function destroy(BahanPembersih $bahan_pembersih)
    {
        $this->authorizeOutlet($bahan_pembersih);

        $bahan_pembersih->delete();

        return redirect()->route('bahan-pembersih.index')
            ->with('success', 'Data bahan pembersih berhasil dihapus.');
    }

    // VALIDASI DATA
    private function validateBahan(Request $request, int $outletId): array
    {
        return $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],

            'kategori' => [
                'required',
                Rule::in(['Deterjen', 'Pewangi', 'Pelembut'])
            ],

            'merek' => ['required', 'string', 'max:100'],

            'stok' => ['required', 'integer', 'min:0'],

            'satuan' => [
                'required',
                Rule::in(['Liter', 'Kg', 'Botol', 'Pcs'])
            ],

            'id_supplier' => [
                'nullable',
                Rule::exists('supplier', 'id_supplier')
                    ->where('outlet_id', $outletId),
            ],
        ]);
    }

    // MEMASTIKAN DATA MILIK OUTLET YANG AKTIF
    private function authorizeOutlet(BahanPembersih $bahan): void
    {
        abort_if(
            (int) $bahan->outlet_id !== (int) $this->currentOutletId(),
            403
        );
    }
}
