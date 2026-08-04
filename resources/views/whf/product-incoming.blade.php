@extends('layouts.app')

@section('title', 'Produk Masuk - WHF')

@section('content')
<div class="page" id="page-whf-product-incoming">
  <div class="page-header">
    <div>
      <div class="page-title">Produk Masuk</div>
      <div class="page-subtitle">Good Issue dari produksi</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Produk Masuk</div>
        <div class="card-subtitle">Barang jadi yang masuk ke WHF</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="incomingSearch" onkeyup="filterIncoming()"/>
        <button class="btn btn-outline" onclick="exportIncoming()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="incomingTable">
        <thead>
          <tr>
            <th>No Planning</th>
            <th>Kode Barang</th>
            <th>Nama Product</th>
            <th>No SJ</th>
            <th>No Hasil</th>
            <th>Line</th>
            <th>PIC</th>
            <th>Qty</th>
            <th>QC</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="incomingBody">
          @foreach($incomings as $item)
          <tr>
            <td><strong>{{ $item->finishGood->plan->plan_number ?? '-' }}</strong></td>
            <td>{{ $item->product->sku ?? '-' }}</td>
            <td>{{ $item->product->name ?? '-' }}</td>
            <td>{{ $item->finishGood->delivery_number ?? '-' }}</td>
            <td><strong>{{ $item->finishGood->finish_number ?? '-' }}</strong></td>
            <td>{{ $item->finishGood->line->name ?? '-' }}</td>
            <td>{{ $item->finishGood->pic ?? '-' }}</td>
            <td>{{ $item->quantity }}</td>
            <td><span class="badge badge-success">Passed</span></td>
            <td>{{ $item->incoming_date }}</td>
            <td><span class="badge badge-success">{{ $item->status }}</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $incomings->links() }}
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterIncoming() {
    const keyword = document.getElementById('incomingSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#incomingBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function exportIncoming() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush