@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Warehouse Inventory</h1>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="sku" class="form-control" placeholder="SKU (WID-001)" value="{{ old('sku') }}">
                    @error('sku') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Nama Produk" value="{{ old('name') }}">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-2">
                    <input type="number" name="stock" class="form-control" placeholder="Stock" value="{{ old('stock', 0) }}">
                    @error('stock') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-3">
                    <input type="text" name="description" class="form-control" placeholder="Deskripsi (opsional)" value="{{ old('description') }}">
                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <button class="btn btn-primary mt-3">Tambah Produk</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
            <tr>
                <th>SKU</th>
                <th>Nama</th>
                <th>Stock</th>
                <th>Deskripsi</th>
                <th style="width:160px;">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->description ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                              onsubmit="return confirm('Yakin mau hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center p-4 text-muted">Belum ada produk.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
