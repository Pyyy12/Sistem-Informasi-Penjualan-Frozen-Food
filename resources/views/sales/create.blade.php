@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Form Transaksi Penjualan Baru</div>
    <div class="card-body">
        <form action="{{ route('sales.store') }}" method="POST">
            @csrf
            <div class="col-md-4 mb-4">
                <label class="form-label fw-bold">Tanggal Transaksi</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <h5 class="mt-4 mb-3">Item Pembelian</h5>
            <table class="table table-bordered" id="itemsTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50%;">Produk Frozen Food</th>
                        <th style="width: 25%;">Qty</th>
                        <th style="width: 25%;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="itemRows">
                    <tr>
                        <td>
                            <select name="items[0][product_id]" class="form-select" required>
                                <option value="">Pilih Produk</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} (Rp {{ number_format($product->sell_price, 0, ',', '.') }} | Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row" disabled>Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="btn btn-outline-secondary mb-4" id="addRowBtn">
                <i class="bi bi-plus-circle me-1"></i> Tambah Item Baris
            </button>

            <div class="text-end">
                <a href="{{ route('sales.index') }}" class="btn btn-light me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-4">Proses & Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let rowIndex = 1;
    const itemRows = document.getElementById('itemRows');
    const addRowBtn = document.getElementById('addRowBtn');

    addRowBtn.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select" required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Rp {{ number_format($product->sell_price, 0, ',', '.') }} | Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][quantity]" class="form-control" min="1" value="1" required>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
            </td>
        `;
        itemRows.appendChild(tr);
        rowIndex++;
    });

    itemRows.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row') && itemRows.children.length > 1) {
            e.target.closest('tr').remove();
        }
    });
</script>
@endpush
@endsection