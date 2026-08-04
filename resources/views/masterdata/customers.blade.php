@extends('layouts.app')

@section('title', 'Master Customer')

@section('content')
<div class="page" id="page-masterdata-customers">
  <div class="page-header">
    <div>
      <div class="page-title">Master Customer</div>
      <div class="page-subtitle">Data customer untuk penjualan</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openCustomerModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Customer
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Customer</div>
        <div class="card-subtitle">Data customer untuk penjualan</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari customer..." id="customerSearch" onkeyup="filterCustomer()"/>
        <button class="btn btn-outline" onclick="importCustomer()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportCustomer()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="customerTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Customer</th>
            <th>Domisili</th>
            <th>No Hp</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="customerBody">
          @foreach($customers as $index => $customer)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $customer->name }}</strong></td>
            <td>{{ $customer->domicile ?? '-' }}</td>
            <td>{{ $customer->phone ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editCustomer('{{ $customer->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="deleteCustomer('{{ $customer->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $customers->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Customer -->
<div class="modal-overlay" id="customerModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="customerModalTitle">Tambah Customer</div>
      <button class="modal-close" onclick="closeCustomerModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="customerForm">
        @csrf
        <input type="hidden" id="customerId">
        <div class="form-group">
          <label class="form-label">Nama Customer <span class="required">*</span></label>
          <input type="text" class="form-input" id="customerName" placeholder="Nama customer" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Domisili</label>
            <input type="text" class="form-input" id="customerDomicile" placeholder="Kota">
          </div>
          <div class="form-group">
            <label class="form-label">No Hp</label>
            <input type="text" class="form-input" id="customerPhone" placeholder="081234567890">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeCustomerModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveCustomer()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterCustomer() {
    const keyword = document.getElementById('customerSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#customerBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openCustomerModal() {
    document.getElementById('customerModalTitle').textContent = 'Tambah Customer';
    document.getElementById('customerForm').reset();
    document.getElementById('customerId').value = '';
    document.getElementById('customerModal').classList.add('active');
}

function closeCustomerModal() {
    document.getElementById('customerModal').classList.remove('active');
}

function editCustomer(id) {
    fetch(`/masterdata/customers/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('customerModalTitle').textContent = 'Edit Customer';
            document.getElementById('customerId').value = data.id;
            document.getElementById('customerName').value = data.name;
            document.getElementById('customerDomicile').value = data.domicile || '';
            document.getElementById('customerPhone').value = data.phone || '';
            document.getElementById('customerModal').classList.add('active');
        });
}

function saveCustomer() {
    const id = document.getElementById('customerId').value;
    const url = id ? `/masterdata/customers/${id}` : '/masterdata/customers';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        name: document.getElementById('customerName').value,
        domicile: document.getElementById('customerDomicile').value,
        phone: document.getElementById('customerPhone').value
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
            closeCustomerModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function deleteCustomer(id) {
    if (!confirm('Hapus customer ini?')) return;
    fetch(`/masterdata/customers/${id}`, {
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

function importCustomer() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportCustomer() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush