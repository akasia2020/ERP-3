@extends('layouts.app')

@section('title', 'Laporan Warehouse')

@section('content')
<div class="page" id="page-reports-warehouse">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Warehouse</div>
      <div class="page-subtitle">Laporan material flow di gudang</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportWarehouse()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar" style="margin-bottom:16px">
    <label>Material:
      <select id="filterMaterial" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        <option value="">Semua Material</option>
        @foreach($materials ?? [] as $material)
          <option value="{{ $material->id }}">{{ $material->code }} - {{ $material->name }}</option>
        @endforeach
      </select>
    </label>
    <label>Periode:
      <input type="date" id="filterStart" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      -
      <input type="date" id="filterEnd" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
  </div>

  <!-- Summary -->
  <div class="report-summary" style="grid-template-columns: repeat(4, 1fr);">
    <div class="report-item">
      <div class="report-item-label">Total Incoming</div>
      <div class="report-item-value" id="totalIncoming" style="color:#22C55E">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Total Used</div>
      <div class="report-item-value" id="totalUsed" style="color:#F59E0B">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Adjustment</div>
      <div class="report-item-value" id="totalAdjustment" style="color:#3B82F6">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Current Stock</div>
      <div class="report-item-value" id="currentStock" style="color:#0B1F3A">0</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Detail Warehouse</div></div>
      <input type="text" class="form-input" style="max-width:200px" placeholder="🔍 Cari..." id="tableSearch" onkeyup="filterTable(this,'warehouseTable')">
    </div>
    <div class="table-wrapper">
      <table class="table" id="warehouseTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Material</th>
            <th>Stock Awal</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Stock Akhir</th>
          </tr>
        </thead>
        <tbody id="warehouseBody">
          <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function loadReport() {
    const material = document.getElementById('filterMaterial').value;
    const start = document.getElementById('filterStart').value;
    const end = document.getElementById('filterEnd').value;
    
    const params = new URLSearchParams();
    if (material) params.append('material_id', material);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    
    fetch('/reports/warehouse/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const summary = data.summary || {};
            document.getElementById('totalIncoming').textContent = summary.total_incoming || 0;
            document.getElementById('totalUsed').textContent = summary.total_used || 0;
            document.getElementById('totalAdjustment').textContent = (summary.total_adjustment_in || 0) + (summary.total_adjustment_out || 0);
            document.getElementById('currentStock').textContent = summary.total_stock || 0;
            
            const body = document.getElementById('warehouseBody');
            if (data.stock && data.stock.length > 0) {
                body.innerHTML = data.stock.map(item => {
                    const incoming = data.incoming.filter(i => i.material_id === item.id).reduce((sum, i) => sum + i.quantity, 0);
                    const outgoing = data.adjustments.filter(a => a.material_id === item.id).reduce((sum, a) => sum + a.quantity_out, 0);
                    return `
                        <tr>
                            <td><strong>${item.code}</strong></td>
                            <td>${item.name}</td>
                            <td>${item.stock_initial || 0}</td>
                            <td>${incoming}</td>
                            <td>${outgoing}</td>
                            <td><strong>${item.stock_current}</strong></td>
                        </tr>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportWarehouse() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush