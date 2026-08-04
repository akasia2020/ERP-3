@extends('layouts.app')

@section('title', 'Bahan Masuk - Gudang')

@section('content')
<div class="page" id="page-gudang-material-incoming">
  <div class="page-header">
    <div>
      <div class="page-title">Bahan Masuk</div>
      <div class="page-subtitle">Input bahan baku yang diterima dari supplier</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openIncomingModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Bahan Masuk
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Bahan Masuk</div>
        <div class="card-subtitle">Data bahan baku yang diterima</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="incomingSearch" onkeyup="filterIncoming()"/>
        <button class="btn btn-outline" onclick="importIncoming()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportIncoming()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="incomingTable">
        <thead>
          <tr>
            <th>No Transaksi</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stock Awal</th>
            <th>Stock Masuk</th>
            <th>No PO</th>
            <th>Supplier</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="incomingBody">
          @foreach($incomings as $item)
          <tr>
            <td><strong>{{ $item->transaction_number }}</strong></td>
            <td>{{ $item->material->code ?? '-' }}</td>
            <td>{{ $item->material->name ?? '-' }}</td>
            <td>{{ $item->stock_before }}</td>
            <td><strong>{{ $item->quantity }}</strong></td>
            <td>{{ $item->po_number ?? '-' }}</td>
            <td>{{ $item->supplier->name ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editIncoming('{{ $item->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="deleteIncoming('{{ $item->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $incomings->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Bahan Masuk -->
<div class="modal-overlay" id="incomingModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="incomingModalTitle">Tambah Bahan Masuk</div>
      <button class="modal-close" onclick="closeIncomingModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="incomingForm">
        @csrf
        <input type="hidden" id="incomingId">
        <div class="form-group">
          <label class="form-label">Pilih Material <span class="required">*</span></label>
          <select class="form-select" id="incomingMaterial" required>
            <option value="">-- Pilih Material --</option>
            @foreach($materials as $material)
              <option value="{{ $material->id }}">{{ $material->code }} - {{ $material->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Stock Masuk <span class="required">*</span></label>
            <input type="number" class="form-input" id="incomingQuantity" value="1" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">No PO</label>
            <input type="text" class="form-input" id="incomingPO" placeholder="PO-001">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Supplier</label>
          <select class="form-select" id="incomingSupplier">
            <option value="">-- Pilih Supplier --</option>
            @foreach($suppliers as $supplier)
              <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Masuk</label>
          <input type="date" class="form-input" id="incomingDate" value="{{ date('Y-m-d') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea class="form-textarea" id="incomingNotes" placeholder="Catatan tambahan"></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeIncomingModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveIncoming()">Simpan</button>
    </div>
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

function openIncomingModal() {
    document.getElementById('incomingModalTitle').textContent = 'Tambah Bahan Masuk';
    document.getElementById('incomingForm').reset();
    document.getElementById('incomingId').value = '';
    document.getElementById('incomingDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('incomingModal').classList.add('active');
}

function closeIncomingModal() {
    document.getElementById('incomingModal').classList.remove('active');
}

function editIncoming(id) {
    fetch(`/gudang/material-incoming/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('incomingModalTitle').textContent = 'Edit Bahan Masuk';
            document.getElementById('incomingId').value = data.id;
            document.getElementById('incomingMaterial').value = data.material_id;
            document.getElementById('incomingQuantity').value = data.quantity;
            document.getElementById('incomingPO').value = data.po_number || '';
            document.getElementById('incomingSupplier').value = data.supplier_id || '';
            document.getElementById('incomingDate').value = data.incoming_date || '{{ date("Y-m-d") }}';
            document.getElementById('incomingNotes').value = data.notes || '';
            document.getElementById('incomingModal').classList.add('active');
        });
}

function saveIncoming() {
    const id = document.getElementById('incomingId').value;
    const url = id ? `/gudang/material-incoming/${id}` : '/gudang/material-incoming';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        material_id: document.getElementById('incomingMaterial').value,
        quantity: parseInt(document.getElementById('incomingQuantity').value) || 0,
        po_number: document.getElementById('incomingPO').value,
        supplier_id: document.getElementById('incomingSupplier').value || null,
        incoming_date: document.getElementById('incomingDate').value,
        notes: document.getElementById('incomingNotes').value
    };
    
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Berhasil', result.message);
            closeIncomingModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function deleteIncoming(id) {
    if (!confirm('Hapus data bahan masuk ini?')) return;
    fetch(`/gudang/material-incoming/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Berhasil', result.message);
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function importIncoming() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportIncoming() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush