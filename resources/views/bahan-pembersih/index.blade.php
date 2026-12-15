
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Bahan Pembersih</h2>

    <a href="{{ route('bahan-pembersih.create') }}"
       class="btn btn-primary mb-3">
        + Tambah Bahan
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($bahanPembersih as $index => $bahan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $bahan->nama_bahan }}</td>
                    <td>{{ $bahan->kategori }}</td>
                    <td>{{ $bahan->satuan }}</td>
                    <td>{{ $bahan->stok }}</td>
                    <td>Rp {{ number_format($bahan->harga, 0, ',', '.') }}</td>
                    <td>{{ $bahan->keterangan }}</td>
                    <td>
                        <a href="{{ route('bahan-pembersih.edit', $bahan->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('bahan-pembersih.destroy', $bahan->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data bahan pembersih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
