<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // MENAMPILKAN DATA SUPPLIER
    public function index()
    {
        $outletId = $this->currentOutletId();

        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $data_supplier = Supplier::where('outlet_id', $outletId)
            ->latest()
            ->get();

        $edit_data = null;

        return view(
            'bahan-pembersih.supplier',
            compact('data_supplier', 'edit_data')
        );
    }

    // MENAMBAHKAN DATA SUPPLIER
    public function store(Request $request)
    {
        $outletId = $this->currentOutletId();

        abort_unless($outletId, 403, 'Outlet aktif belum tersedia.');

        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['outlet_id'] = $outletId;

        Supplier::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    // MENAMPILKAN FORM EDIT SUPPLIER
    public function edit(Supplier $supplier)
    {
        $this->authorizeOutlet($supplier);

        $data_supplier = Supplier::where(
            'outlet_id',
            $this->currentOutletId()
        )->latest()->get();

        $edit_data = $supplier;

        return view(
            'bahan-pembersih.supplier',
            compact('data_supplier', 'edit_data')
        );
    }

    // MEMPERBARUI DATA SUPPLIER
    public function update(Request $request, Supplier $supplier)
    {
        $this->authorizeOutlet($supplier);

        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    // MENGHAPUS DATA SUPPLIER
    public function destroy(Supplier $supplier)
    {
        $this->authorizeOutlet($supplier);

        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil dihapus.');
    }

    // MEMASTIKAN SUPPLIER MILIK OUTLET YANG AKTIF
    private function authorizeOutlet(Supplier $supplier): void
    {
        abort_if(
            (int) $supplier->outlet_id !==
            (int) $this->currentOutletId(),
            403
        );
    }
}
