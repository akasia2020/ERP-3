@extends('layouts.app')

@section('title', 'Laporan Stock')

@section('content')
<div class="page" id="page-reports-stock">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Stock</div>
      <div class="page-subtitle">Laporan stock bahan baku dan produk jadi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportStock()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar" style="margin-bottom:16px">
    <label>Produk:
      <select id="filterProduct" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        <option value="">Semua Produk</option>
        @foreach($products ?? [] as $product)
          <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
        @endforeach
      </select>
    </label>
    <label>Periode:
      <input type="date" id="filterStart" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      -
      <input type="date" id="filterEnd" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
    <label>Search:
      <input type="text" id="filterSearch" placeholder="Cari..." oninput="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
  </div>

  <div class="tabs">
    <div class="tab active" onclick="switchTab(this,'report-tab','report-material')">Material Stock</div>
    <div class="tab" onclick="switchTab(this,'report-tab','report-product')">Product Stock</div>
  </div>

  <!-- Material Stock -->
  <div id="report-material" class="report-tab tab-content active">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Laporan Stock Material</div></div>
      </div>
      <div class="table-wrapper">
        <table class="table" id="materialTable">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Nama Material</th>
              <th>Stock Awal</th>
              <th>Total Masuk</th>
              <th>Total Keluar</th>
              <th>Stock Akhir</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="materialBody">
            <tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Product Stock -->
  <div id="report-product" class="report-tab tab-content" style="display:none">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Laporan Stock Produk</div></div>
      </div>
      <div class="table-wrapper">
        <table class="table" id="productTable">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Nama Produk</th>
              <th>Total Produksi</th>
              <th>Total Terjual</th>
              <th>Stock Saat Ini</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="productBody">
            <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function loadReport() {
    const product = document.getElementById('filterProduct').value;
    const start = document.getElementById('filterStart').value;
    const end = document.getElementById('filterEnd').value;
    const search = document.getElementById('filterSearch').value;
    
    const params = new URLSearchParams();
    if (product) params.append('product_id', product);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    if (search) params.append('search', search);
    
    // Load material report
    fetch('/reports/stock/material/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const body = document.getElementById('materialBody');
            if (data.data && data.data.length > 0) {
                body.innerHTML = data.data.map(item => {
                    const isLow = item.stock_akhir < item.stock_minimum;
                    return `
                        <tr class="${isLow ? 'row-stock-warning' : ''}">
                            <td><strong>${item.kode}</strong></td>
                            <td>${item.nama}</td>
                            <td>${item.stock_awal}</td>
                            <td>${item.total_masuk}</td>
                            <td>${item.total_keluar}</td>
                            <td><strong>${item.stock_akhir}</strong></td>
                            <td><span class="badge ${isLow ? 'badge-warning' : 'badge-success'}">${isLow ? 'Menipis' : 'Aman'}</span></td>
                        </tr>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
    
    // Load product report
    fetch('/reports/stock/product/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const body = document.getElementById('productBody');
            if (data.data && data.data.length > 0) {
                body.innerHTML = data.data.map(item => {
                    const isLow = item.stock < 100;
                    return `
                        <tr class="${isLow ? 'row-stock-warning' : ''}">
                            <td><strong>${item.kode}</strong></td>
                            <td>${item.nama}</td>
                            <td>${item.total_produksi}</td>
                            <td>${item.total_terjual}</td>
                            <td><strong>${item.stock}</strong></td>
                            <td><span class="badge ${isLow ? 'badge-warning' : 'badge-success'}">${isLow ? 'Menipis' : 'Aman'}</span></td>
                        </tr>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportStock() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush