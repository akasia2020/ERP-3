@extends('layouts.app')

@section('title', 'Laporan WHF')

@section('content')
<div class="page" id="page-reports-whf">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan WHF</div>
      <div class="page-subtitle">Laporan warehouse finished goods</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportWhf()">📊 Export XLSX</button>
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
    <label>Status:
      <select id="filterStatus" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        <option value="">Semua Status</option>
        <option value="low">Menipis</option>
        <option value="empty">Habis</option>
        <option value="normal">Aman</option>
      </select>
    </label>
    <label>Search:
      <input type="text" id="filterSearch" placeholder="Cari..." oninput="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
  </div>

  <!-- Summary -->
  <div class="report-summary" style="grid-template-columns: repeat(4, 1fr);">
    <div class="report-item">
      <div class="report-item-label">Total Products</div>
      <div class="report-item-value" id="totalProducts">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Total Stock</div>
      <div class="report-item-value" id="totalStock">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Total Incoming</div>
      <div class="report-item-value" id="totalIncoming" style="color:#22C55E">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Total Outgoing</div>
      <div class="report-item-value" id="totalOutgoing" style="color:#EF4444">0</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Detail WHF</div></div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="whfTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Stock Awal</th>
            <th>Total Masuk</th>
            <th>Total Keluar</th>
            <th>Stock Saat Ini</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="whfBody">
          <tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function loadReport() {
    const product = document.getElementById('filterProduct').value;
    const status = document.getElementById('filterStatus').value;
    const search = document.getElementById('filterSearch').value;
    
    const params = new URLSearchParams();
    if (product) params.append('product_id', product);
    if (status) params.append('status', status);
    if (search) params.append('search', search);
    
    fetch('/reports/whf/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const summary = data.summary || {};
            document.getElementById('totalProducts').textContent = summary.total_products || 0;
            document.getElementById('totalStock').textContent = summary.total_stock || 0;
            document.getElementById('totalIncoming').textContent = summary.total_incoming || 0;
            document.getElementById('totalOutgoing').textContent = summary.total_outgoing || 0;
            
            const body = document.getElementById('whfBody');
            if (data.data && data.data.length > 0) {
                body.innerHTML = data.data.map(item => {
                    const stock = item.stock_current || 0;
                    let statusText = 'Aman';
                    let badge = 'badge-success';
                    let rowClass = '';
                    if (stock <= 0) {
                        statusText = 'Habis';
                        badge = 'badge-danger';
                        rowClass = 'row-stock-danger';
                    } else if (stock < 100) {
                        statusText = 'Menipis';
                        badge = 'badge-warning';
                        rowClass = 'row-stock-warning';
                    }
                    return `
                        <tr class="${rowClass}">
                            <td><strong>${item.product ? item.product.sku : '-'}</strong></td>
                            <td>${item.product ? item.product.name : '-'}</td>
                            <td>${item.stock_initial || 0}</td>
                            <td>${item.total_in || 0}</td>
                            <td>${item.total_out || 0}</td>
                            <td><strong>${stock}</strong></td>
                            <td><span class="badge ${badge}">${statusText}</span></td>
                        </tr>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportWhf() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush    