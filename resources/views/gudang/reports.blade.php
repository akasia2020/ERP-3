@extends('layouts.app')

@section('title', 'Laporan - Gudang')

@section('content')
<div class="page" id="page-gudang-reports">
  <div class="page-header">
    <div>
      <div class="page-title">Laporan Divisi Gudang</div>
      <div class="page-subtitle">Laporan bahan baku dan produk jadi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="exportReport()">📊 Export XLSX</button>
      <button class="btn btn-outline" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar" style="margin-bottom:16px">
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

  <div class="tabs" id="gdReportTabs">
    <div class="tab active" onclick="switchTab(this,'gd-report-tab','gd-report-bahan')">Bahan Baku</div>
    <div class="tab" onclick="switchTab(this,'gd-report-tab','gd-report-produk')">Produk Barang Jadi</div>
  </div>

  <!-- Bahan Baku Report -->
  <div id="gd-report-bahan" class="gd-report-tab tab-content active">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Laporan Bahan Baku</div></div>
      </div>
      <div class="table-wrapper">
        <table class="table" id="bahanReportTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode</th>
              <th>Nama Material</th>
              <th>Stock Awal</th>
              <th>Masuk</th>
              <th>Keluar</th>
              <th>Stock Akhir</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="bahanReportBody">
            @foreach($bahanReport ?? [] as $index => $item)
            <tr class="{{ $item['status'] === 'Menipis' ? 'row-stock-warning' : '' }}">
              <td>{{ $index + 1 }}</td>
              <td><strong>{{ $item['kode'] }}</strong></td>
              <td>{{ $item['nama'] }}</td>
              <td>{{ $item['stock_awal'] }}</td>
              <td>{{ $item['masuk'] }}</td>
              <td>{{ $item['keluar'] }}</td>
              <td><strong>{{ $item['stock_akhir'] }}</strong></td>
              <td>
                <span class="badge {{ $item['status'] === 'Aman' ? 'badge-success' : 'badge-warning' }}">
                  {{ $item['status'] }}
                </span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Produk Jadi Report -->
  <div id="gd-report-produk" class="gd-report-tab tab-content" style="display:none">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Laporan Produk Barang Jadi</div></div>
      </div>
      <div class="table-wrapper">
        <table class="table" id="produkReportTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode</th>
              <th>Nama Produk</th>
              <th>Plan Produksi</th>
              <th>Qty Produksi</th>
              <th>Sisa Produksi</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="produkReportBody">
            @foreach($produkReport ?? [] as $index => $item)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td><strong>{{ $item['kode'] }}</strong></td>
              <td>{{ $item['nama'] }}</td>
              <td>{{ $item['plan_produksi'] }}</td>
              <td>{{ $item['qty_produksi'] }}</td>
              <td><strong>{{ $item['sisa_produksi'] }}</strong></td>
              <td>
                <span class="badge {{ $item['sisa_produksi'] > 0 ? 'badge-warning' : 'badge-success' }}">
                  {{ $item['sisa_produksi'] > 0 ? 'Belum Komplit' : 'Selesai' }}
                </span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function switchTab(el, prefix, target) {
    document.querySelectorAll('.' + prefix).forEach(t => t.classList.remove('active'));
    document.querySelectorAll('#' + prefix.replace('tab', '') + ' .tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.getElementById(target).classList.add('active');
    loadReport();
}

function loadReport() {
    const kode = document.getElementById('reportKode').value;
    const start = document.getElementById('reportStart').value;
    const end = document.getElementById('reportEnd').value;
    const keyword = document.getElementById('reportKeyword').value;
    
    const params = new URLSearchParams();
    if (kode) params.append('kode', kode);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    if (keyword) params.append('search', keyword);
    
    fetch('/gudang/reports/data?' + params.toString())
        .then(response => response.json())
        .then(data => {
            // Update bahan report
            const bahanBody = document.getElementById('bahanReportBody');
            if (data.bahan) {
                bahanBody.innerHTML = data.bahan.map((item, i) => `
                    <tr class="${item.status === 'Menipis' ? 'row-stock-warning' : ''}">
                        <td>${i + 1}</td>
                        <td><strong>${item.kode}</strong></td>
                        <td>${item.nama}</td>
                        <td>${item.stock_awal}</td>
                        <td>${item.masuk}</td>
                        <td>${item.keluar}</td>
                        <td><strong>${item.stock_akhir}</strong></td>
                        <td><span class="badge ${item.status === 'Aman' ? 'badge-success' : 'badge-warning'}">${item.status}</span></td>
                    </tr>
                `).join('');
            }
            
            // Update produk report
            const produkBody = document.getElementById('produkReportBody');
            if (data.produk) {
                produkBody.innerHTML = data.produk.map((item, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td><strong>${item.kode}</strong></td>
                        <td>${item.nama}</td>
                        <td>${item.plan_produksi}</td>
                        <td>${item.qty_produksi}</td>
                        <td><strong>${item.sisa_produksi}</strong></td>
                        <td><span class="badge ${item.sisa_produksi > 0 ? 'badge-warning' : 'badge-success'}">${item.sisa_produksi > 0 ? 'Belum Komplit' : 'Selesai'}</span></td>
                    </tr>
                `).join('');
            }
        });
}

function exportReport() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}

// Initial load
document.addEventListener('DOMContentLoaded', loadReport);
</script>
@endpush