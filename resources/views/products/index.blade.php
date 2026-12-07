@extends('layouts.app')

@section('content')
    <h1>Daftar Produk</h1>

    {{-- Menampilkan pesan sukses (Session Flash) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th> {{-- KOLOM HARGA BARU --}}
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop Data Produk --}}
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    
                    {{-- Menampilkan Harga dengan Format Rupiah --}}
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    
                    {{-- Memanggil nama kategori dari relasi database --}}
                    <td>{{ $product->category->name ?? 'Tanpa Kategori' }}</td>
                    
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        
                        {{-- Form Hapus Data --}}
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    {{-- PERHATIKAN: colspan diubah dari 4 jadi 5 karena ada tambahan 1 kolom --}}
                    <td colspan="5" class="text-center">Data produk tidak tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection