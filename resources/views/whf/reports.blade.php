@extends('layouts.app')

@section('title', 'Laporan - WHF')

@section('content')
<div class="page" id="page-whf-reports">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan WHF</div>
      <div class="page-subtitle">Laporan warehouse finished goods</div>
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
      <div><div class="card-title">Laporan WHF</div></div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="reportTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Tgl</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stock Awal</th>
            <th>Qty Masuk</th>
            <th>Qty Keluar</th>
            <th>Total Stock</th>
            <th>Info</th>
          </tr>
        </thead>
        <tbody id="reportBody">
          @foreach($reports ?? [] as $index => $item)
          @php
            $stock = $item->stock_current ?? 0;
            $box = $item->box_count ?? 0;
          @endphp
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>-</td>
            <td><strong>{{ $item->product->sku ?? '-' }}</strong></td>
            <td>{{ $item->product->name ?? '-' }}</td>
            <td>{{ $item->stock_initial ?? 0 }}</td>
            <td>{{ $item->total_in ?? 0 }}</td>
            <td>{{ $item->total_out ?? 0 }}</td>
            <td><strong>{{ $stock }}</strong></td>
            <td>Box: {{ $box }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $reports->links() ?? '' }}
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
    
    fetch('/whf/reports/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('reportBody');
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map((item, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td>-</td>
                        <td><strong>${item.product ? item.product.sku : '-'}</strong></td>
                        <td>${item.product ? item.product.name : '-'}</td>
                        <td>${item.stock_initial || 0}</td>
                        <td>${item.total_in || 0}</td>
                        <td>${item.total_out || 0}</td>
                        <td><strong>${item.stock_current || 0}</strong></td>
                        <td>Box: ${item.box_count || 0}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        });
}

function exportReport() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush