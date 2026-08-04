@extends('layouts.app')

@section('title', 'Formula Produk')

@section('content')
<div class="page" id="page-masterdata-formulas">
  <div class="page-header">
    <div>
      <div class="page-title">Formula Produk</div>
      <div class="page-subtitle">Komposisi bahan baku per produk</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openFormulaModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Buat Formula
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Formula</div>
        <div class="card-subtitle">Komposisi bahan baku per produk</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari formula..." id="formulaSearch" onkeyup="filterFormula()"/>
        <button class="btn btn-outline" onclick="exportFormula()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="formulaTable">
        <thead>
          <tr>
            <th style="width:40px"></th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Komponen</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="formulaBody">
          @foreach($products as $index => $product)
          <tr class="formula-row" onclick="toggleFormula('fmd{{ $index }}')">
            <td>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" id="fmd{{ $index }}-icon">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </td>
            <td><strong>{{ $product->sku }}</strong></td>
            <td>{{ $product->name }}</td>
            <td><span class="badge badge-info">{{ $product->category ?? '-' }}</span></td>
            <td>{{ $product->formula ? $product->formula->details->count() : 0 }} Komponen</td>
            <td>
              <span class="badge {{ $product->formula && $product->formula->status === 'Active' ? 'badge-success' : 'badge-danger' }}">
                {{ $product->formula && $product->formula->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
              </span>
            </td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="event.stopPropagation();editFormula('{{ $product->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();deleteFormula('{{ $product->id }}')">🗑️</button>
            </td>
          </tr>
          <tr>
            <td colspan="7" style="padding:0">
              <div class="formula-expand" id="fmd{{ $index }}">
                <div class="formula-expand-title">📋 Komposisi - {{ $product->name }}</div>
                @if($product->formula && $product->formula->details->count() > 0)
                  @foreach($product->formula->details as $detail)
                    <div class="formula-component">
                      <div>
                        <strong>{{ $detail->material->name ?? 'Material tidak ditemukan' }}</strong>
                        <div><span>{{ $detail->material->code ?? '-' }}</span></div>
                      </div>
                      <div><span>Satuan:</span><br/><strong>{{ $detail->material->unit ?? '-' }}</strong></div>
                      <div><span>Qty/Unit:</span><br/><strong style="color:var(--accent)">{{ $detail->quantity }}</strong></div>
                      <div>
                        <span>Stok:</span><br/>
                        <strong style="color:{{ ($detail->material->stock_current ?? 0) >= ($detail->material->stock_minimum ?? 0) ? 'var(--success)' : 'var(--danger)' }}">
                          {{ $detail->material->stock_current ?? 0 }}
                        </strong>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div style="padding:10px;color:var(--text-soft)">Belum ada komposisi</div>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Formula -->
<div class="modal-overlay" id="formulaModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="formulaModalTitle">Buat Formula</div>
      <button class="modal-close" onclick="closeFormulaModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="formulaForm">
        @csrf
        <input type="hidden" id="formulaProductId">
        <div class="form-group">
          <label class="form-label">Pilih Produk <span class="required">*</span></label>
          <select class="form-select" id="formulaProductSelect" required>
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $product)
              <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-divider"></div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <div class="form-section-title" style="margin-bottom:0">Komposisi Bahan Baku</div>
          <button type="button" class="btn btn-outline btn-sm" onclick="addFormulaRow()">➕ Tambah Bahan</button>
        </div>
        <div id="formulaMaterialsContainer">
          <div class="material-list" id="formulaMaterialList">
            <div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Belum ada bahan ditambahkan</div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeFormulaModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveFormula()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let formulaMaterials = [];

function filterFormula() {
    const keyword = document.getElementById('formulaSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#formulaBody tr.formula-row');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function toggleFormula(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    if (!el) return;
    if (el.classList.contains('active')) {
        el.classList.remove('active');
        if (icon) icon.style.transform = 'rotate(0deg)';
    } else {
        el.classList.add('active');
        if (icon) icon.style.transform = 'rotate(180deg)';
    }
}

function openFormulaModal() {
    document.getElementById('formulaModalTitle').textContent = 'Buat Formula';
    document.getElementById('formulaForm').reset();
    document.getElementById('formulaProductId').value = '';
    formulaMaterials = [];
    renderFormulaMaterials();
    document.getElementById('formulaModal').classList.add('active');
}

function closeFormulaModal() {
    document.getElementById('formulaModal').classList.remove('active');
}

function addFormulaRow() {
    const materials = @json($materials);
    const options = materials.map(m => `<option value="${m.id}">${m.code} - ${m.name}</option>`).join('');
    
    const row = document.createElement('div');
    row.className = 'material-item';
    row.innerHTML = `
        <div>
            <div class="material-item-name">Bahan Baku</div>
            <select class="form-select material-select" style="width:100%">
                <option value="">-- Pilih Material --</option>
                ${options}
            </select>
        </div>
        <div>
            <label style="font-size:11px;color:var(--text-soft)">Qty/Unit</label>
            <input type="number" class="form-input material-qty" value="1" min="0.01" step="0.01" style="width:80px">
        </div>
        <div>
            <label style="font-size:11px;color:var(--text-soft)">Satuan</label>
            <span class="material-unit" style="display:block;font-weight:600;padding:6px 10px;">-</span>
        </div>
        <button type="button" class="material-item-remove" onclick="removeFormulaRow(this)">✕</button>
    `;
    
    document.getElementById('formulaMaterialList').innerHTML = '';
    document.getElementById('formulaMaterialList').appendChild(row);
    
    // Update unit when material selected
    row.querySelector('.material-select').addEventListener('change', function() {
        const material = materials.find(m => m.id == this.value);
        const unitSpan = this.closest('.material-item').querySelector('.material-unit');
        unitSpan.textContent = material ? material.unit : '-';
    });
}

function removeFormulaRow(btn) {
    const item = btn.closest('.material-item');
    item.remove();
    if (document.querySelectorAll('.material-item').length === 0) {
        document.getElementById('formulaMaterialList').innerHTML = `
            <div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Belum ada bahan ditambahkan</div>
        `;
    }
}

function renderFormulaMaterials() {
    const container = document.getElementById('formulaMaterialList');
    if (formulaMaterials.length === 0) {
        container.innerHTML = `<div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Belum ada bahan ditambahkan</div>`;
        return;
    }
    
    const materials = @json($materials);
    container.innerHTML = formulaMaterials.map((item, idx) => {
        const material = materials.find(m => m.id == item.material_id);
        return `
            <div class="material-item">
                <div>
                    <div class="material-item-name">${material ? material.name : 'Material tidak ditemukan'}</div>
                    <div class="material-item-spec">${material ? material.code : '-'}</div>
                </div>
                <div style="text-align:center;font-size:12px;color:var(--text-soft)">${material ? material.unit : '-'}</div>
                <div><input type="number" class="form-input" value="${item.quantity}" min="0.01" step="0.01" style="width:80px" onchange="updateFormulaQty(${idx}, this.value)"></div>
                <button type="button" class="material-item-remove" onclick="removeFormulaMaterial(${idx})">✕</button>
            </div>
        `;
    }).join('');
}

function updateFormulaQty(idx, value) {
    formulaMaterials[idx].quantity = parseFloat(value) || 1;
}

function removeFormulaMaterial(idx) {
    formulaMaterials.splice(idx, 1);
    renderFormulaMaterials();
}

function saveFormula() {
    const productId = document.getElementById('formulaProductSelect').value;
    if (!productId) {
        showToast('danger', 'Error', 'Pilih produk terlebih dahulu');
        return;
    }
    
    // Collect materials from UI
    const items = document.querySelectorAll('.material-item');
    const materials = [];
    items.forEach(item => {
        const select = item.querySelector('.material-select');
        const qty = item.querySelector('.material-qty');
        if (select && select.value) {
            materials.push({
                material_id: parseInt(select.value),
                quantity: parseFloat(qty.value) || 1
            });
        }
    });
    
    if (materials.length === 0) {
        showToast('danger', 'Error', 'Tambahkan minimal 1 bahan baku');
        return;
    }
    
    const url = `/masterdata/formulas/${productId}/create`;
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ materials: materials })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Berhasil', result.message);
            closeFormulaModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function editFormula(productId) {
    window.location.href = `/masterdata/formulas/${productId}/edit`;
}

function deleteFormula(productId) {
    if (!confirm('Hapus formula ini?')) return;
    fetch(`/masterdata/formulas/${productId}/delete`, {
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

function exportFormula() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush