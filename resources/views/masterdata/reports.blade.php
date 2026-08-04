@extends('layouts.app')

@section('title', 'Laporan Master Data')

@section('content')
<div class="page" id="page-masterdata-reports">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Master Data</div>
      <div class="page-subtitle">Ringkasan seluruh data master</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportReport()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="report-summary" style="grid-template-columns: repeat(4, 1fr);">
    <div class="report-item">
      <div class="report-item-label">Total Material</div>
      <div class="report-item-value">{{ $totalMaterials ?? 0 }}</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Total Produk Jadi</div>
      <div class="report-item-value">{{ $totalProducts ?? 0 }}</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Bahan Baku Hampir Habis</div>
      <div class="report-item-value" style="color:#F59E0B">{{ $lowStock ?? 0 }}</div>
    </div>
    <div class="report-item">
      <div class="report-item-label">Bahan Baku Habis</div>
      <div class="report-item-value" style="color:#EF4444">{{ $emptyStock ?? 0 }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Detail Data Master</div></div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="reportSearch" onkeyup="filterReport()"/>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="reportTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Stock Saat Ini</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="reportBody">
          @foreach($reportData as $item)
          <tr>
            <td><strong>{{ $item->code }}</strong></td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category ?? '-' }}</td>
            <td>{{ $item->unit ?? 'Pcs' }}</td>
            <td><strong>{{ $item->stock ?? 0 }}</strong></td>
            <td>
              <span class="badge {{ $item->status_class ?? 'badge-success' }}">
                {{ $item->status_text ?? 'Aman' }}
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
function filterReport() {
    const keyword = document.getElementById('reportSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#reportBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function exportReport() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush