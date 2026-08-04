@extends('layouts.app')

@section('title', 'Stock Produksi')

@section('content')
<div class="page" id="page-produksi-production-stocks">
  <div class="page-header">
    <div>
      <div class="page-title">Stock Produksi</div>
      <div class="page-subtitle">Monitoring stock per line produksi</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Stock Produksi</div>
        <div class="card-subtitle">Detail stock per line</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="stockSearch" onkeyup="filterStock()"/>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="stockTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal Planning</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Line A</th>
            <th>Line B</th>
            <th>Line C</th>
            <th>No SJ</th>
            <th>No Hasil</th>
            <th>Total QTY</th>
            <th>Sisa Qty</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="stockBody">
          @foreach($stocks as $index => $stock)
          @php
            $hasSisa = $stock->sisa > 0;
          @endphp
          <tr class="{{ $hasSisa ? 'row-stock-warning' : '' }}">
            <td>{{ $index + 1 }}</td>
            <td>{{ $stock->tanggal }}</td>
            <td><strong>{{ $stock->kode }}</strong></td>
            <td>{{ $stock->nama }}</td>
            <td>{{ $stock->lineA ?? 0 }}</td>
            <td>{{ $stock->lineB ?? 0 }}</td>
            <td>{{ $stock->lineC ?? 0 }}</td>
            <td>{{ $stock->noSJ ?? '-' }}</td>
            <td>{{ $stock->noHasil ?? '-' }}</td>
            <td><strong>{{ $stock->total }}</strong></td>
            <td><strong>{{ $stock->sisa }}</strong></td>
            <td>
              <span class="badge {{ $hasSisa ? 'badge-warning' : 'badge-success' }}">
                {{ $hasSisa ? 'Lanjutkan' : 'Selesai' }}
              </span>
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
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}
</script>
@endpush