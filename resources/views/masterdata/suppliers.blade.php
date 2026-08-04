@extends('layouts.app')

@section('title', 'Master Supplier')

@section('content')
<div class="page" id="page-masterdata-suppliers">
  <div class="page-header">
    <div>
      <div class="page-title">Master Supplier</div>
      <div class="page-subtitle">Data supplier bahan baku</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openSupplierModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Supplier
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Supplier</div>
        <div class="card-subtitle">Data supplier bahan baku</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari supplier..." id="supplierSearch" onkeyup="filterSupplier()"/>
        <button class="btn btn-outline" onclick="importSupplier()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportSupplier()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="supplierTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Supplier</th>
            <th>Kategori</th>
            <th>Kontak</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="supplierBody">
          @foreach($suppliers as $supplier)
          <tr>
            <td><strong>{{ $supplier->code }}</strong></td>
            <td>{{ $supplier->name }}</td>
            <td><span class="badge badge-gold">{{ $supplier->category ?? '-' }}</span></td>
            <td>{{ $supplier->contact ?? '-' }}</td>
            <td>{{ $supplier->location ?? '-' }}</td>
            <td><span class="badge {{ $supplier->status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">{{ $supplier->status }}</span></td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editSupplier('{{ $supplier->id }}')">✏️</button>
              <button class="btn btn-ghost btn-sm" onclick="toggleSupplier('{{ $supplier->id }}')">🔄</button>
              <button class="btn btn-danger btn-sm" onclick="deleteSupplier('{{ $supplier->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $suppliers->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Supplier -->
<div class="modal-overlay" id="supplierModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="supplierModalTitle">Tambah Supplier</div>
      <button class="modal-close" onclick="closeSupplierModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="supplierForm">
        @csrf
        <input type="hidden" id="supplierId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Supplier <span class="required">*</span></label>
            <input type="text" class="form-input" id="supplierCode" placeholder="SUP-001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kategori <span class="required">*</span></label>
            <select class="form-select" id="supplierCategory" required>
              <option value="Kabel">Kabel</option>
              <option value="Socket">Socket</option>
              <option value="Cover">Cover</option>
              <option value="Besi">Besi</option>
              <option value="Chip LED">Chip LED</option>
              <option value="PCB">PCB</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Supplier <span class="required">*</span></label>
          <input type="text" class="form-input" id="supplierName" placeholder="Nama supplier" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kontak</label>
            <input type="text" class="form-input" id="supplierContact" placeholder="021-xxxxxxx">
          </div>
          <div class="form-group">
            <label class="form-label">Kota</label>
            <input type="text" class="form-input" id="supplierLocation" placeholder="Jakarta">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-select" id="supplierStatus">
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeSupplierModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveSupplier()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterSupplier() {
    const keyword = document.getElementById('supplierSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#supplierBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openSupplierModal() {
    document.getElementById('supplierModalTitle').textContent = 'Tambah Supplier';
    document.getElementById('supplierForm').reset();
    document.getElementById('supplierId').value = '';
    document.getElementById('supplierCode').value = '';
    document.getElementById('supplierModal').classList.add('active');
}

function closeSupplierModal() {
    document.getElementById('supplierModal').classList.remove('active');
}

function editSupplier(id) {
    fetch(`/masterdata/suppliers/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('supplierModalTitle').textContent = 'Edit Supplier';
            document.getElementById('supplierId').value = data.id;
            document.getElementById('supplierCode').value = data.code;
            document.getElementById('supplierName').value = data.name;
            document.getElementById('supplierCategory').value = data.category || 'Lainnya';
            document.getElementById('supplierContact').value = data.contact || '';
            document.getElementById('supplierLocation').value = data.location || '';
            document.getElementById('supplierStatus').value = data.status || 'Aktif';
            document.getElementById('supplierModal').classList.add('active');
        });
}

function saveSupplier() {
    const id = document.getElementById('supplierId').value;
    const url = id ? `/masterdata/suppliers/${id}` : '/masterdata/suppliers';
    const method = id ? 'PUT' : 'POST';
    
    const formData = new FormData(document.getElementById('supplierForm'));
    const data = Object.fromEntries(formData.entries());
    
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
            closeSupplierModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function toggleSupplier(id) {
    if (!confirm('Ubah status supplier ini?')) return;
    fetch(`/masterdata/suppliers/${id}/toggle-status`, {
        method: 'POST',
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

function deleteSupplier(id) {
    if (!confirm('Hapus supplier ini?')) return;
    fetch(`/masterdata/suppliers/${id}`, {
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

function importSupplier() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportSupplier() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush