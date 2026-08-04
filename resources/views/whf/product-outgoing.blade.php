@extends('layouts.app')

@section('title', 'Produk Keluar - WHF')

@section('content')
<div class="page" id="page-whf-product-outgoing">
  <div class="page-header">
    <div>
      <div class="page-title">Produk Keluar</div>
      <div class="page-subtitle">Pencatatan barang keluar dari WHF ke customer</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openOutgoingModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Barang Keluar
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Produk Keluar</div>
        <div class="card-subtitle">Barang keluar dari WHF</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="outgoingSearch" onkeyup="filterOutgoing()"/>
        <button class="btn btn-outline" onclick="exportOutgoing()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="outgoingTable">
        <thead>
          <tr>
            <th>No</th>
            <th>No Surat Jalan</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Customer</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="outgoingBody">
          @foreach($outgoings as $index => $item)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $item->delivery_number }}</strong></td>
            <td>{{ $item->product->sku ?? '-' }}</td>
            <td>{{ $item->product->name ?? '-' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->customer->name ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editOutgoing('{{ $item->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="deleteOutgoing('{{ $item->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $outgoings->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Produk Keluar -->
<div class="modal-overlay" id="outgoingModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="outgoingModalTitle">Tambah Barang Keluar</div>
      <button class="modal-close" onclick="closeOutgoingModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="outgoingForm">
        @csrf
        <input type="hidden" id="outgoingId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">No Surat Jalan <span class="required">*</span></label>
            <input type="text" class="form-input" id="outgoingDelivery" placeholder="SJ-OUT-001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Keluar</label>
            <input type="date" class="form-input" id="outgoingDate" value="{{ date('Y-m-d') }}">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Barang <span class="required">*</span></label>
            <select class="form-select" id="outgoingProduct" onchange="autoFillOutgoingProduct()" required>
              <option value="">-- Pilih Produk --</option>
              @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-input" id="outgoingProductName" readonly>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Qty <span class="required">*</span></label>
            <input type="number" class="form-input" id="outgoingQty" value="1" min="1" oninput="validateOutgoingQty()" required>
          </div>
          <div class="form-group">
            <label class="form-label">Customer</label>
            <select class="form-select" id="outgoingCustomer">
              <option value="">-- Pilih Customer --</option>
              @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div id="outgoingValidation" style="padding:10px;border-radius:8px;margin-top:10px;display:none"></div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea class="form-textarea" id="outgoingNotes" placeholder="Catatan tambahan..."></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeOutgoingModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveOutgoing()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterOutgoing() {
    const keyword = document.getElementById('outgoingSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#outgoingBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function autoFillOutgoingProduct() {
    const select = document.getElementById('outgoingProduct');
    const name = select.options[select.selectedIndex]?.text || '';
    document.getElementById('outgoingProductName').value = name.replace(/^\d+\s*-\s*/, '');
}

function validateOutgoingQty() {
    const productId = document.getElementById('outgoingProduct').value;
    const qty = parseInt(document.getElementById('outgoingQty').value) || 0;
    const valDiv = document.getElementById('outgoingValidation');
    
    if (!productId) {
        valDiv.style.display = 'none';
        return;
    }
    
    fetch('/whf/product-outgoing/validate-stock/' + productId + '/' + qty)
        .then(response => response.json())
        .then(data => {
            valDiv.style.display = 'block';
            if (data.valid) {
                valDiv.style.background = 'rgba(34,197,94,.1)';
                valDiv.style.color = 'var(--success)';
                valDiv.innerHTML = `✅ ${data.message}`;
            } else {
                valDiv.style.background = 'rgba(239,68,68,.1)';
                valDiv.style.color = 'var(--danger)';
                valDiv.innerHTML = `⚠️ ${data.message}`;
            }
        });
}

function openOutgoingModal() {
    document.getElementById('outgoingModalTitle').textContent = 'Tambah Barang Keluar';
    document.getElementById('outgoingForm').reset();
    document.getElementById('outgoingId').value = '';
    document.getElementById('outgoingDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('outgoingDelivery').value = 'SJ-OUT-{{ str_pad(rand(1,999), 3, "0", STR_PAD_LEFT) }}';
    document.getElementById('outgoingQty').value = 1;
    document.getElementById('outgoingValidation').style.display = 'none';
    document.getElementById('outgoingModal').classList.add('active');
}

function closeOutgoingModal() {
    document.getElementById('outgoingModal').classList.remove('active');
}

function editOutgoing(id) {
    fetch(`/whf/product-outgoing/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('outgoingModalTitle').textContent = 'Edit Barang Keluar';
            document.getElementById('outgoingId').value = data.id;
            document.getElementById('outgoingDelivery').value = data.delivery_number;
            document.getElementById('outgoingDate').value = data.outgoing_date;
            document.getElementById('outgoingProduct').value = data.product_id;
            document.getElementById('outgoingProductName').value = data.product?.name || '';
            document.getElementById('outgoingQty').value = data.quantity;
            document.getElementById('outgoingCustomer').value = data.customer_id || '';
            document.getElementById('outgoingNotes').value = data.notes || '';
            document.getElementById('outgoingModal').classList.add('active');
        });
}

function saveOutgoing() {
    const id = document.getElementById('outgoingId').value;
    const url = id ? `/whf/product-outgoing/${id}` : '/whf/product-outgoing';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        delivery_number: document.getElementById('outgoingDelivery').value,
        product_id: document.getElementById('outgoingProduct').value,
        quantity: parseInt(document.getElementById('outgoingQty').value) || 0,
        customer_id: document.getElementById('outgoingCustomer').value || null,
        outgoing_date: document.getElementById('outgoingDate').value,
        notes: document.getElementById('outgoingNotes').value
    };
    
    if (!data.delivery_number || !data.product_id || data.quantity <= 0) {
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
            closeOutgoingModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function deleteOutgoing(id) {
    if (!confirm('Hapus data barang keluar ini?')) return;
    fetch(`/whf/product-outgoing/${id}`, {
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

function exportOutgoing() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush