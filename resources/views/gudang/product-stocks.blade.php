@extends('layouts.app')

@section('title', 'Stock Produk Jadi - Gudang')

@section('content')
<div class="page" id="page-gudang-product-stocks">
  <div class="page-header">
    <div>
      <div class="page-title">Stock Produk Jadi</div>
      <div class="page-subtitle">Monitoring stock produk jadi dari master data</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Stock Produk Jadi</div>
        <div class="card-subtitle">Monitoring stock produk jadi</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="productStockSearch" onkeyup="filterProductStock()"/>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="productStockTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stock Awal</th>
            <th>Stock Saat Ini</th>
            <th>Sisa Line Produksi</th>
            <th>Info</th>
          </tr>
        </thead>
        <tbody id="productStockBody">
          @foreach($products as $index => $product)
          @php
            $hasSisa = ($product->sisa_produksi ?? 0) > 0;
          @endphp
          <tr class="{{ $hasSisa ? 'row-stock-warning' : '' }}">
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $product->sku }}</strong></td>
            <td>{{ $product->name }}</td>
            <td>0</td>
            <td><strong>{{ $product->stock_current ?? 0 }}</strong></td>
            <td><strong>{{ $product->sisa_produksi ?? 0 }}</strong></td>
            <td>
              <span class="badge {{ $hasSisa ? 'badge-warning' : 'badge-success' }}">
                {{ $hasSisa ? 'Belum Komplit' : 'Selesai' }}
              </span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterProductStock() {
    const keyword = document.getElementById('productStockSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#productStockBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}
</script>
@endpush