@extends('layouts.app')

@section('title', 'Print Report')

@section('content')
<div class="page" id="page-reports-print">
  <div class="page-header" style="display:none">
    <div>
      <div class="page-title">Print Report</div>
    </div>
  </div>

  <div class="print-area">
    <div class="print-header">
      <div>
        <div class="print-title">ERP LOYAL MANAGEMENT SYSTEM</div>
        <div class="print-meta">Laporan Sistem</div>
      </div>
      <div>
        <div class="print-meta">Tanggal: {{ date('d-m-Y H:i') }}</div>
        <div class="print-meta">User: {{ auth()->user()->name ?? 'System' }}</div>
      </div>
    </div>

    <div class="table-wrapper">
      <table class="table" id="printTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stock</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="printBody">
          <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
        </tbody>
      </table>
    </div>

    <div style="text-align:center;font-size:10px;color:#999;margin-top:20px;border-top:1px solid #ddd;padding-top:10px">
      Dicetak dari ERP Loyal Management System V1.0.0
    </div>
  </div>

  <div style="text-align:center;margin-top:20px" class="no-print">
    <button class="btn btn-gold" onclick="window.print()">🖨️ Print</button>
    <button class="btn btn-outline" onclick="window.history.back()">Kembali</button>
  </div>
</div>
@endsection

@push('scripts')
<script>
function loadPrintData() {
    const params = new URLSearchParams(window.location.search);
    const type = params.get('type') || 'stock';
    const productId = params.get('product_id') || '';
    const startDate = params.get('start_date') || '';
    const endDate = params.get('end_date') || '';
    
    const queryParams = new URLSearchParams();
    if (productId) queryParams.append('product_id', productId);
    if (startDate) queryParams.append('start_date', startDate);
    if (endDate) queryParams.append('end_date', endDate);
    
    fetch('/reports/export?type=' + type + '&format=print&' + queryParams.toString())
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('printBody');
            if (data.data && data.data.length > 0) {
                const rows = data.data;
                // Skip header row jika ada
                const startIdx = rows.length > 0 && typeof rows[0] === 'string' ? 1 : 0;
                const dataRows = rows.slice(startIdx);
                
                if (dataRows.length > 0) {
                    tbody.innerHTML = dataRows.map((row, i) => `
                        <tr>
                            <td>${i + 1}</td>
                            ${row.map(cell => `<td>${cell}</td>`).join('')}
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
                }
            } else {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Tidak ada data</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading print data:', error);
            document.getElementById('printBody').innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-soft)">Error loading data</td></tr>';
        });
}

document.addEventListener('DOMContentLoaded', loadPrintData);
</script>
@endpush