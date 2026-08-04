@extends('layouts.app')

@section('title', 'Laporan Produksi')

@section('content')
<div class="page" id="page-reports-production">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Produksi</div>
      <div class="page-subtitle">Laporan hasil produksi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportProduction()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar" style="margin-bottom:16px">
    <label>Status:
      <select id="filterStatus" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        <option value="">Semua Status</option>
        <option value="Draft">Draft</option>
        <option value="Proses">Proses</option>
        <option value="Selesai">Selesai</option>
        <option value="Batal">Batal</option>
      </select>
    </label>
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
  </div>

  <!-- Summary -->
  <div class="report-summary" style="grid-template-columns: repeat(4, 1fr);">
    <div class="report-item">
      <div class="report-item-label">Total Plan</div>
      <div class="report-item-value" id="totalPlan">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Target Produksi</div>
      <div class="report-item-value" id="targetProduksi">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Realisasi</div>
      <div class="report-item-value" id="realisasi" style="color:#22C55E">0</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Achievement</div>
      <div class="report-item-value" id="achievement" style="color:#D4AF37">0%</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Detail Produksi</div></div>
      <input type="text" class="form-input" style="max-width:200px" placeholder="🔍 Cari..." id="tableSearch" onkeyup="filterTable(this,'productionTable')">
    </div>
    <div class="table-wrapper">
      <table class="table" id="productionTable">
        <thead>
          <tr>
            <th>No Plan</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Target</th>
            <th>Realisasi</th>
            <th>Progress</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="productionBody">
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
    const status = document.getElementById('filterStatus').value;
    const product = document.getElementById('filterProduct').value;
    const start = document.getElementById('filterStart').value;
    const end = document.getElementById('filterEnd').value;
    
    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (product) params.append('product_id', product);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    
    fetch('/reports/production/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const summary = data.summary || {};
            document.getElementById('totalPlan').textContent = summary.total_plans || 0;
            document.getElementById('targetProduksi').textContent = summary.total_target || 0;
            document.getElementById('realisasi').textContent = summary.total_produced || 0;
            document.getElementById('achievement').textContent = (summary.achievement_percentage || 0) + '%';
            
            const body = document.getElementById('productionBody');
            if (data.data && data.data.length > 0) {
                body.innerHTML = data.data.map(item => {
                    const progress = item.progress || 0;
                    const isComplete = progress >= 100;
                    return `
                        <tr>
                            <td><strong>${item.plan_number}</strong></td>
                            <td>${item.plan_date}</td>
                            <td>${item.product ? item.product.name : '-'}</td>
                            <td>${item.quantity}</td>
                            <td><strong>${item.total_finished || 0}</strong></td>
                            <td>
                                <div class="progress" style="width:100px;">
                                    <div class="progress-bar ${isComplete ? 'success' : ''}" style="width:${progress}%"></div>
                                </div>
                                ${progress}%
                            </td>
                            <td><span class="badge ${isComplete ? 'badge-success' : 'badge-info'}">${item.status}</span></td>
                        </tr>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportProduction() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush