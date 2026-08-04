@extends('layouts.app')

@section('title', 'Kartu Stock - Gudang')

@section('content')
<div class="page" id="page-gudang-stock-cards">
  <div class="page-header">
    <div>
      <div class="page-title">Kartu Stock</div>
      <div class="page-subtitle">Detail pergerakan produk jadi dan komponen bahan baku</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold btn-sm" onclick="exportStockCard()">📊 Export XLSX</button>
      <button class="btn btn-outline btn-sm" onclick="window.print()">🖨️ Print</button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Kartu Stock</div>
        <div class="card-subtitle">Monitoring pergerakan stock</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="stockCardSearch" onkeyup="filterStockCard()"/>
        <div style="display:flex;gap:6px;align-items:center">
          <label style="font-size:11px;color:var(--text-soft)">Kode:</label>
          <input type="text" class="form-input" style="max-width:140px" id="stockCardKode" placeholder="Filter kode..." onkeyup="filterStockCard()"/>
        </div>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="stockCardTable">
        <thead>
          <tr>
            <th style="width:30px">🔴</th>
            <th>No</th>
            <th>Tanggal</th>
            <th>No SJ</th>
            <th>No Plan</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Stock Awal</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Total Masuk</th>
            <th>Total Keluar</th>
            <th>Sisa Stock</th>
          </tr>
        </thead>
        <tbody id="stockCardBody">
          @foreach($stockCards as $index => $item)
          <tr>
            <td>{{ $item->stock_after <= 0 ? '🔴' : '' }}</td>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->transaction_date }}</td>
            <td>{{ $item->reference_number ?? '-' }}</td>
            <td>{{ $item->reference_number ?? '-' }}</td>
            <td><strong>{{ $item->product_code }}</strong></td>
            <td>{{ $item->product_name }}</td>
            <td>{{ $item->stock_before }}</td>
            <td>{{ $item->quantity_in }}</td>
            <td>{{ $item->quantity_out }}</td>
            <td>{{ $item->total_in }}</td>
            <td>{{ $item->total_out }}</td>
            <td><strong>{{ $item->stock_after }}</strong></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $stockCards->links() }}
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterStockCard() {
    const keyword = document.getElementById('stockCardSearch').value.toLowerCase();
    const kode = document.getElementById('stockCardKode').value.toLowerCase();
    const rows = document.querySelectorAll('#stockCardBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        let show = true;
        if (keyword && !text.includes(keyword)) show = false;
        if (kode && !text.includes(kode)) show = false;
        row.style.display = show ? '' : 'none';
    });
}

function exportStockCard() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush