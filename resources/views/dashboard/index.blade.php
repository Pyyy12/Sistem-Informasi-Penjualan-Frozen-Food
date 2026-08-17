@extends('layouts.app')

@section('content')
<h3 class="mb-4">Ringkasan Operasional</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-white border-0 shadow-sm p-3">
            <div class="text-muted small">Total Jenis Produk</div>
            <div class="fs-4 fw-bold text-primary">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-0 shadow-sm p-3">
            <div class="text-muted small">Total Unit Stok</div>
            <div class="fs-4 fw-bold text-info">{{ $totalStock }} pack</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-0 shadow-sm p-3">
            <div class="text-muted small">Pemasukan Hari Ini</div>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($todayIncome, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-0 shadow-sm p-3">
            <div class="text-muted small">Total Akumulasi Pemasukan</div>
            <div class="fs-4 fw-bold text-dark">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Penjualan Terakhir</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                        <tr>
                            <td>{{ $sale->invoice_number }}</td>
                            <td>{{ $sale->date }}</td>
                            <td>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            <td><a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold text-danger">Stok Kritis (≤ 5 Pack)</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $product->name }}</strong><br>
                            <small class="text-muted">{{ $product->code }}</small>
                        </div>
                        <span class="badge bg-danger rounded-pill">{{ $product->stock }} pack</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted py-3">Semua stok produk aman</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection