@extends('layouts.app')

@section('title', 'Retur Barang - Produksi')

@section('content')
<div class="page" id="page-produksi-returns">
  <div class="page-header">
    <div>
      <div class="page-title">Retur Barang</div>
      <div class="page-subtitle">Pencatatan retur barang dari toko/konsumen</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openReturnModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Retur
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Retur</div>
        <div class="card-subtitle">Data retur barang dari toko/konsumen</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="returnSearch" onkeyup="filterReturn()"/>
        <button class="btn btn-outline" onclick="importReturn()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportReturn()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="returnTable">
        <thead>
          <tr>
            <th>No</th>
            <th>No Surat Jalan</th>
            <th>Tanggal</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Toko Retur</th>
            <th>Qty</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="returnBody">
          @foreach($returns as $index => $return)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $return->delivery_number }}</strong></td>
            <td>{{ $return->return_date }}</td>
            <td>{{ $return->product->sku ?? '-' }}</td>
            <td>{{ $return->product->name ?? '-' }}</td>
            <td>{{ $return->store_name }}</td>
            <td>{{ $return->quantity }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editReturn('{{ $return->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="deleteReturn('{{ $return->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $returns->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Retur -->
<div class="modal-overlay" id="returnModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="returnModalTitle">Tambah Retur Barang</div>
      <button class="modal-close" onclick="closeReturnModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="returnForm">
        @csrf
        <input type="hidden" id="returnId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">No Surat Jalan <span class="required">*</span></label>
            <input type="text" class="form-input" id="returnDelivery" placeholder="SJ-RET-001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" class="form-input" id="returnDate" value="{{ date('Y-m-d') }}">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Barang <span class="required">*</span></label>
            <select class="form-select" id="returnProduct" onchange="autoFillReturnProduct()" required>
              <option value="">-- Pilih Produk --</option>
              @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-input" id="returnProductName" readonly>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Toko Retur <span class="required">*</span></label>
            <input type="text" class="form-input" id="returnStore" placeholder="Nama toko" required>
          </div>
          <div class="form-group">
            <label class="form-label">Qty <span class="required">*</span></label>
            <input type="number" class="form-input" id="returnQty" value="1" min="1" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea class="form-textarea" id="returnNotes" placeholder="Catatan retur..."></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeReturnModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveReturn()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterReturn() {
    const keyword = document.getElementById('returnSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#returnBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function autoFillReturnProduct() {
    const select = document.getElementById('returnProduct');
    const name = select.options[select.selectedIndex]?.text || '';
    document.getElementById('returnProductName').value = name.replace(/^\d+\s*-\s*/, '');
}

function openReturnModal() {
    document.getElementById('returnModalTitle').textContent = 'Tambah Retur Barang';
    document.getElementById('returnForm').reset();
    document.getElementById('returnId').value = '';
    document.getElementById('returnDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('returnDelivery').value = 'SJ-RET-{{ str_pad(rand(1,999), 3, "0", STR_PAD_LEFT) }}';
    document.getElementById('returnModal').classList.add('active');
}

function closeReturnModal() {
    document.getElementById('returnModal').classList.remove('active');
}

function editReturn(id) {
    fetch(`/produksi/returns/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('returnModalTitle').textContent = 'Edit Retur Barang';
            document.getElementById('returnId').value = data.id;
            document.getElementById('returnDelivery').value = data.delivery_number;
            document.getElementById('returnDate').value = data.return_date;
            document.getElementById('returnProduct').value = data.product_id;
            document.getElementById('returnProductName').value = data.product?.name || '';
            document.getElementById('returnStore').value = data.store_name;
            document.getElementById('returnQty').value = data.quantity;
            document.getElementById('returnNotes').value = data.notes || '';
            document.getElementById('returnModal').classList.add('active');
        });
}

function saveReturn() {
    const id = document.getElementById('returnId').value;
    const url = id ? `/produksi/returns/${id}` : '/produksi/returns';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        delivery_number: document.getElementById('returnDelivery').value,
        product_id: document.getElementById('returnProduct').value,
        store_name: document.getElementById('returnStore').value,
        quantity: parseInt(document.getElementById('returnQty').value) || 0,
        return_date: document.getElementById('returnDate').value,
        notes: document.getElementById('returnNotes').value
    };
    
    if (!data.delivery_number || !data.product_id || !data.store_name || data.quantity <= 0) {
        showToast('danger', 'Error', 'Lengkapi semua data yang wajib diisi');
        return;
    }
    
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
            closeReturnModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function deleteReturn(id) {
    if (!confirm('Hapus retur ini?')) return;
    fetch(`/produksi/returns/${id}`, {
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

function importReturn() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportReturn() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush