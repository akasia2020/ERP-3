@extends('layouts.app')

@section('title', 'Stock Produk Jadi - WHF')

@section('content')
<div class="page" id="page-whf-product-stocks">
  <div class="page-header">
    <div>
      <div class="page-title">Stock Produk Jadi</div>
      <div class="page-subtitle">Data real dari master data dengan detail komponen</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Stock Produk Jadi</div>
        <div class="card-subtitle">Monitoring stock produk di WHF</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="stockSearch" onkeyup="filterStock()"/>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="stockTable">
        <thead>
          <tr>
            <th style="width:40px"></th>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stock Awal</th>
            <th>Total Masuk</th>
            <th>Total Keluar</th>
            <th>Stock Saat Ini</th>
            <th>Info</th>
          </tr>
        </thead>
        <tbody id="stockBody">
          @foreach($stocks as $index => $item)
          @php
            $stock = $item->stock_current ?? 0;
            if ($stock <= 0) {
                $info = 'Habis';
                $badge = 'badge-danger';
                $rowClass = 'row-stock-danger';
            } elseif ($stock < 100) {
                $info = 'Menipis';
                $badge = 'badge-warning';
                $rowClass = 'row-stock-warning';
            } else {
                $info = 'Aman';
                $badge = 'badge-success';
                $rowClass = '';
            }
          @endphp
          <tr class="{{ $rowClass }}">
            <td>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" onclick="toggleMaterials('{{ $item->product_id }}')" style="cursor:pointer">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </td>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $item->product->sku ?? '-' }}</strong></td>
            <td>{{ $item->product->name ?? '-' }}</td>
            <td>{{ $item->stock_initial ?? 0 }}</td>
            <td>{{ $item->total_in ?? 0 }}</td>
            <td>{{ $item->total_out ?? 0 }}</td>
            <td><strong>{{ $stock }}</strong></td>
            <td><span class="badge {{ $badge }}">{{ $info }}</span></td>
          </tr>
          <tr class="expand-row" id="materials-{{ $item->product_id }}" style="display:none">
            <td colspan="9">
              <div class="expand-content">
                <div class="expand-title">📦 Komponen Bahan Baku</div>
                <div id="materials-content-{{ $item->product_id }}">Loading...</div>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $stocks->links() }}
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterStock() {
    const keyword = document.getElementById('stockSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#stockBody tr');
    rows.forEach(row => {
        // Skip expand rows
        if (row.classList.contains('expand-row')) return;
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function toggleMaterials(productId) {
    const row = document.getElementById('materials-' + productId);
    if (!row) return;
    
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
        loadMaterials(productId);
    } else {
        row.style.display = 'none';
    }
}

function loadMaterials(productId) {
    const container = document.getElementById('materials-content-' + productId);
    fetch('/whf/product-stocks/' + productId + '/materials')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div style="padding:10px;color:var(--text-soft)">Tidak ada komponen</div>';
                return;
            }
            container.innerHTML = data.map(m => `
                <div class="component-item">
                    <div><strong>${m.name}</strong><br/><span>${m.code}</span></div>
                    <div><span>Qty/Unit</span><br/><strong>${m.qty_per_unit}</strong></div>
                    <div><span>Stok Saat Ini</span><br/><strong>${m.stock_current}</strong></div>
                    <div><span>Status</span><br/><span style="color:${m.stock_current >= m.stock_minimum ? 'var(--success)' : 'var(--danger)'}">${m.stock_current >= m.stock_minimum ? '✓ Cukup' : '✗ Kurang'}</span></div>
                </div>
            `).join('');
        });
}
</script>
@endpush