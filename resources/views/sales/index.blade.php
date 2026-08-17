@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Riwayat Penjualan & Pemasukan</h4>
    <a href="{{ route('sales.create') }}" class="btn btn-success"><i class="bi bi-cart-plus me-1"></i> Transaksi Baru</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Total Item</th>
                    <th>Total Pemasukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><strong>{{ $sale->invoice_number }}</strong></td>
                    <td>{{ $sale->date }}</td>
                    <td>{{ $sale->items->sum('quantity') }} pack</td>
                    <td class="text-success fw-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info text-white">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi penjualan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection