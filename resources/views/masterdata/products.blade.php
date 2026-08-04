@extends('layouts.app')

@section('title', 'Master Produk Jadi')

@section('content')
<div class="page" id="page-masterdata-products">
  <div class="page-header">
    <div>
      <div class="page-title">Master Produk Jadi</div>
      <div class="page-subtitle">Data produk jadi yang diproduksi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openProductModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Produk
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Produk Jadi</div>
        <div class="card-subtitle">Data produk jadi yang diproduksi</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari produk..." id="productSearch" onkeyup="filterProduct()"/>
        <button class="btn btn-outline" onclick="importProduct()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportProduct()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="productTable">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Stock Saat Ini</th>
            <th>Kemasan</th>
            <th>Isi Kemasan</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="productBody">
          @foreach($products as $product)
          <tr>
            <td><strong>{{ $product->sku }}</strong></td>
            <td>{{ $product->name }}</td>
            <td><span class="badge badge-info">{{ $product->category ?? '-' }}</span></td>
            <td>{{ $product->unit ?? 'Pcs' }}</td>
            <td><strong>{{ $product->stock_current ?? 0 }}</strong></td>
            <td>{{ $product->packaging ?? 'Box' }}</td>
            <td>{{ $product->packaging_qty ?? 0 }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editProduct('{{ $product->id }}')">✏️</button>
              <button class="btn btn-ghost btn-sm" onclick="toggleProduct('{{ $product->id }}')">🔄</button>
              <button class="btn btn-danger btn-sm" onclick="deleteProduct('{{ $product->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $products->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Produk -->
<div class="modal-overlay" id="productModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="productModalTitle">Tambah Produk</div>
      <button class="modal-close" onclick="closeProductModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="productForm">
        @csrf
        <input type="hidden" id="productId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Produk <span class="required">*</span></label>
            <input type="text" class="form-input" id="productSku" placeholder="PRD-LA01" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kategori <span class="required">*</span></label>
            <select class="form-select" id="productCategory" required>
              @foreach($categories as $category)
                <option value="{{ $category->name }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Produk <span class="required">*</span></label>
          <input type="text" class="form-input" id="productName" placeholder="Nama produk" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Satuan</label>
            <select class="form-select" id="productUnit">
              @foreach($units as $unit)
                <option value="{{ $unit->name }}">{{ $unit->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Kemasan</label>
            <input type="text" class="form-input" id="productPackaging" value="Box">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Isi Kemasan</label>
          <input type="number" class="form-input" id="productPackagingQty" value="0" min="0">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeProductModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveProduct()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterProduct() {
    const keyword = document.getElementById('productSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#productBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openProductModal() {
    document.getElementById('productModalTitle').textContent = 'Tambah Produk';
    document.getElementById('productForm').reset();
    document.getElementById('productId').value = '';
    document.getElementById('productSku').value = '';
    document.getElementById('productModal').classList.add('active');
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('active');
}

function editProduct(id) {
    fetch(`/masterdata/products/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('productModalTitle').textContent = 'Edit Produk';
            document.getElementById('productId').value = data.id;
            document.getElementById('productSku').value = data.sku;
            document.getElementById('productName').value = data.name;
            document.getElementById('productCategory').value = data.category || '';
            document.getElementById('productUnit').value = data.unit || 'Pcs';
            document.getElementById('productPackaging').value = data.packaging || 'Box';
            document.getElementById('productPackagingQty').value = data.packaging_qty || 0;
            document.getElementById('productModal').classList.add('active');
        });
}

function saveProduct() {
    const id = document.getElementById('productId').value;
    const url = id ? `/masterdata/products/${id}` : '/masterdata/products';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        sku: document.getElementById('productSku').value,
        name: document.getElementById('productName').value,
        category: document.getElementById('productCategory').value,
        unit: document.getElementById('productUnit').value,
        packaging: document.getElementById('productPackaging').value,
        packaging_qty: parseInt(document.getElementById('productPackagingQty').value) || 0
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
            closeProductModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function toggleProduct(id) {
    if (!confirm('Ubah status produk ini?')) return;
    fetch(`/masterdata/products/${id}/toggle-status`, {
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

function deleteProduct(id) {
    if (!confirm('Hapus produk ini?')) return;
    fetch(`/masterdata/products/${id}`, {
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

function importProduct() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportProduct() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush