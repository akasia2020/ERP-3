@extends('layouts.app')

@section('title', 'Laporan - Produksi')

@section('content')
<div class="page" id="page-produksi-reports">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Produksi</div>
      <div class="page-subtitle">Laporan hasil produksi per line</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportReport()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar" style="margin-bottom:16px">
    <label>Line:
      <select id="reportLine" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        <option value="">Semua Line</option>
        <option value="Line A">Line A</option>
        <option value="Line B">Line B</option>
        <option value="Line C">Line C</option>
      </select>
    </label>
    <label>Kode Barang:
      <input type="text" id="reportKode" placeholder="Cari kode..." oninput="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
    <label>Periode:
      <input type="date" id="reportStart" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      -
      <input type="date" id="reportEnd" onchange="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
    <label>Keyword:
      <input type="text" id="reportKeyword" placeholder="Cari..." oninput="loadReport()" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
    </label>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Laporan Produksi</div></div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="reportTable">
        <thead>
          <tr>
            <th>Tgl</th>
            <th>No Hasil Selesai</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Line Produksi</th>
            <th>Qty</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="reportBody">
          @foreach($reports ?? [] as $item)
          <tr>
            <td>{{ $item->finish_date }}</td>
            <td><strong>{{ $item->finish_number }}</strong></td>
            <td>{{ $item->product->sku ?? '-' }}</td>
            <td>{{ $item->product->name ?? '-' }}</td>
            <td>{{ $item->line->name ?? '-' }}</td>
            <td>{{ $item->quantity }}</td>
            <td><span class="badge badge-success">Selesai</span></td>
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
function loadReport() {
    const line = document.getElementById('reportLine').value;
    const kode = document.getElementById('reportKode').value;
    const start = document.getElementById('reportStart').value;
    const end = document.getElementById('reportEnd').value;
    const keyword = document.getElementById('reportKeyword').value;
    
    const params = new URLSearchParams();
    if (line) params.append('line', line);
    if (kode) params.append('kode', kode);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    if (keyword) params.append('search', keyword);
    
    fetch('/produksi/reports/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('reportBody');
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map(item => `
                    <tr>
                        <td>${item.finish_date}</td>
                        <td><strong>${item.finish_number}</strong></td>
                        <td>${item.product ? item.product.sku : '-'}</td>
                        <td>${item.product ? item.product.name : '-'}</td>
                        <td>${item.line ? item.line.name : '-'}</td>
                        <td>${item.quantity}</td>
                        <td><span class="badge badge-success">Selesai</span></td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportReport() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush