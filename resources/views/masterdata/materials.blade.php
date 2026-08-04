@extends('layouts.app')

@section('title', 'Master Bahan Baku')

@section('content')
<div class="page" id="page-masterdata-materials">
  <div class="page-header">
    <div>
      <div class="page-title">Master Bahan Baku</div>
      <div class="page-subtitle">Data bahan baku untuk produksi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openMaterialModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Bahan Baku
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Bahan Baku</div>
        <div class="card-subtitle">Data bahan baku untuk produksi</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari material..." id="materialSearch" onkeyup="filterMaterial()"/>
        <button class="btn btn-outline" onclick="importMaterial()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportMaterial()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="materialTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Material</th>
            <th>Spesifikasi</th>
            <th>Satuan</th>
            <th>Stock Awal</th>
            <th>Stock Min</th>
            <th>Stock Saat Ini</th>
            <th>Supplier</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="materialBody">
          @foreach($materials as $material)
          @php
            $status = $material->getStockStatus();
          @endphp
          <tr class="{{ $status['class'] }}">
            <td><strong>{{ $material->code }}</strong></td>
            <td>{{ $material->name }}</td>
            <td>{{ $material->specification ?? '-' }}</td>
            <td>{{ $material->unit }}</td>
            <td>{{ $material->stock_initial ?? 0 }}</td>
            <td>{{ $material->stock_minimum }}</td>
            <td><strong>{{ $material->stock_current }}</strong></td>
            <td>{{ $material->supplier->name ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editMaterial('{{ $material->id }}')">✏️</button>
              <button class="btn btn-ghost btn-sm" onclick="toggleMaterial('{{ $material->id }}')">🔄</button>
              <button class="btn btn-danger btn-sm" onclick="deleteMaterial('{{ $material->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $materials->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Material -->
<div class="modal-overlay" id="materialModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="materialModalTitle">Tambah Bahan Baku</div>
      <button class="modal-close" onclick="closeMaterialModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="materialForm">
        @csrf
        <input type="hidden" id="materialId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Material <span class="required">*</span></label>
            <input type="text" class="form-input" id="materialCode" placeholder="MT-001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Satuan <span class="required">*</span></label>
            <select class="form-select" id="materialUnit" required>
              @foreach($units as $unit)
                <option value="{{ $unit->name }}">{{ $unit->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Material <span class="required">*</span></label>
          <input type="text" class="form-input" id="materialName" placeholder="Nama bahan baku" required>
        </div>
        <div class="form-group">
          <label class="form-label">Spesifikasi</label>
          <input type="text" class="form-input" id="materialSpec" placeholder="Detail spesifikasi">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Stock Awal</label>
            <input type="number" class="form-input" id="materialStockInitial" value="0" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Stock Minimum</label>
            <input type="number" class="form-input" id="materialStockMin" value="100" min="0">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Supplier</label>
          <select class="form-select" id="materialSupplier">
            <option value="">-- Pilih Supplier --</option>
            @foreach($suppliers as $supplier)
              <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
            @endforeach
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeMaterialModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveMaterial()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterMaterial() {
    const keyword = document.getElementById('materialSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#materialBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openMaterialModal() {
    document.getElementById('materialModalTitle').textContent = 'Tambah Bahan Baku';
    document.getElementById('materialForm').reset();
    document.getElementById('materialId').value = '';
    document.getElementById('materialCode').value = '';
    document.getElementById('materialModal').classList.add('active');
}

function closeMaterialModal() {
    document.getElementById('materialModal').classList.remove('active');
}

function editMaterial(id) {
    fetch(`/masterdata/materials/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('materialModalTitle').textContent = 'Edit Bahan Baku';
            document.getElementById('materialId').value = data.id;
            document.getElementById('materialCode').value = data.code;
            document.getElementById('materialName').value = data.name;
            document.getElementById('materialSpec').value = data.specification || '';
            document.getElementById('materialUnit').value = data.unit;
            document.getElementById('materialStockInitial').value = data.stock_initial || 0;
            document.getElementById('materialStockMin').value = data.stock_minimum || 100;
            document.getElementById('materialSupplier').value = data.supplier_id || '';
            document.getElementById('materialModal').classList.add('active');
        });
}

function saveMaterial() {
    const id = document.getElementById('materialId').value;
    const url = id ? `/masterdata/materials/${id}` : '/masterdata/materials';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        code: document.getElementById('materialCode').value,
        name: document.getElementById('materialName').value,
        specification: document.getElementById('materialSpec').value,
        unit: document.getElementById('materialUnit').value,
        stock_initial: parseInt(document.getElementById('materialStockInitial').value) || 0,
        stock_minimum: parseInt(document.getElementById('materialStockMin').value) || 100,
        supplier_id: document.getElementById('materialSupplier').value || null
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
            closeMaterialModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function toggleMaterial(id) {
    if (!confirm('Ubah status material ini?')) return;
    fetch(`/masterdata/materials/${id}/toggle-status`, {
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

function deleteMaterial(id) {
    if (!confirm('Hapus material ini?')) return;
    fetch(`/masterdata/materials/${id}`, {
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

function importMaterial() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportMaterial() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush