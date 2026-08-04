@extends('layouts.app')

@section('title', 'Data Lainnya - Gudang')

@section('content')
<div class="page" id="page-gudang-other-transactions">
  <div class="page-header">
    <div>
      <div class="page-title">Data Lainnya</div>
      <div class="page-subtitle">Pencatatan mutasi bahan baku (BBK / BBM / BBR)</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openTransactionModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Data
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Transaksi Lainnya</div>
        <div class="card-subtitle">Pencatatan mutasi bahan baku</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="transactionSearch" onkeyup="filterTransaction()"/>
        <button class="btn btn-outline" onclick="importTransaction()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportTransaction()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="transactionTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Barang Keluar</th>
            <th>Barang Masuk</th>
            <th>Kebutuhan</th>
            <th>Note</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="transactionBody">
          @foreach($transactions as $index => $item)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->transaction_date }}</td>
            <td><strong>{{ $item->material->code ?? '-' }}</strong></td>
            <td>{{ $item->material_name }}</td>
            <td>{{ $item->quantity_out > 0 ? $item->quantity_out : '-' }}</td>
            <td>{{ $item->quantity_in > 0 ? $item->quantity_in : '-' }}</td>
            <td><span class="badge badge-info">{{ $item->need_type ?? '-' }}</span></td>
            <td>{{ $item->note ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editTransaction('{{ $item->id }}')">✏️</button>
              <button class="btn btn-danger btn-sm" onclick="deleteTransaction('{{ $item->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $transactions->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Transaksi -->
<div class="modal-overlay" id="transactionModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="transactionModalTitle">Tambah Data Lainnya</div>
      <button class="modal-close" onclick="closeTransactionModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="transactionForm">
        @csrf
        <input type="hidden" id="transactionId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" class="form-input" id="transactionDate" value="{{ date('Y-m-d') }}">
          </div>
          <div class="form-group">
            <label class="form-label">Kode Barang <span class="required">*</span></label>
            <select class="form-select" id="transactionMaterial" required>
              <option value="">-- Pilih Material --</option>
              @foreach($materials as $material)
                <option value="{{ $material->id }}">{{ $material->code }} - {{ $material->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Barang</label>
          <input type="text" class="form-input" id="transactionMaterialName" readonly>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Barang Masuk</label>
            <input type="number" class="form-input" id="transactionIn" value="0" min="0" onchange="clearOtherInput('transactionIn','transactionOut')">
          </div>
          <div class="form-group">
            <label class="form-label">Barang Keluar</label>
            <input type="number" class="form-input" id="transactionOut" value="0" min="0" onchange="clearOtherInput('transactionOut','transactionIn')">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kebutuhan</label>
            <select class="form-select" id="transactionNeed">
              <option value="BBK">BBK</option>
              <option value="BBM">BBM</option>
              <option value="BBR">BBR</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Note</label>
            <input type="text" class="form-input" id="transactionNote" placeholder="Catatan">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeTransactionModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveTransaction()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterTransaction() {
    const keyword = document.getElementById('transactionSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#transactionBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function clearOtherInput(sourceId, targetId) {
    const val = parseInt(document.getElementById(sourceId).value) || 0;
    if (val > 0) {
        document.getElementById(targetId).value = 0;
    }
}

function openTransactionModal() {
    document.getElementById('transactionModalTitle').textContent = 'Tambah Data Lainnya';
    document.getElementById('transactionForm').reset();
    document.getElementById('transactionId').value = '';
    document.getElementById('transactionDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('transactionIn').value = 0;
    document.getElementById('transactionOut').value = 0;
    document.getElementById('transactionModal').classList.add('active');
}

function closeTransactionModal() {
    document.getElementById('transactionModal').classList.remove('active');
}

// Auto fill material name
document.getElementById('transactionMaterial').addEventListener('change', function() {
    const select = this;
    const name = select.options[select.selectedIndex]?.text || '';
    document.getElementById('transactionMaterialName').value = name.replace(/^\d+\s*-\s*/, '');
});

function editTransaction(id) {
    fetch(`/gudang/other-transactions/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('transactionModalTitle').textContent = 'Edit Data Lainnya';
            document.getElementById('transactionId').value = data.id;
            document.getElementById('transactionDate').value = data.transaction_date;
            document.getElementById('transactionMaterial').value = data.material_id;
            document.getElementById('transactionMaterialName').value = data.material_name;
            document.getElementById('transactionIn').value = data.quantity_in || 0;
            document.getElementById('transactionOut').value = data.quantity_out || 0;
            document.getElementById('transactionNeed').value = data.need_type || 'BBK';
            document.getElementById('transactionNote').value = data.note || '';
            document.getElementById('transactionModal').classList.add('active');
        });
}

function saveTransaction() {
    const id = document.getElementById('transactionId').value;
    const url = id ? `/gudang/other-transactions/${id}` : '/gudang/other-transactions';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        material_id: document.getElementById('transactionMaterial').value,
        transaction_date: document.getElementById('transactionDate').value,
        quantity_in: parseInt(document.getElementById('transactionIn').value) || 0,
        quantity_out: parseInt(document.getElementById('transactionOut').value) || 0,
        need_type: document.getElementById('transactionNeed').value,
        note: document.getElementById('transactionNote').value
    };
    
    if (!data.material_id) {
        showToast('danger', 'Error', 'Pilih material terlebih dahulu');
        return;
    }
    
    if (data.quantity_in === 0 && data.quantity_out === 0) {
        showToast('danger', 'Error', 'Isi salah satu: Barang Masuk atau Barang Keluar');
        return;
    }
    
    if (data.quantity_in > 0 && data.quantity_out > 0) {
        showToast('danger', 'Error', 'Hanya boleh mengisi salah satu: Masuk atau Keluar');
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
            closeTransactionModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function deleteTransaction(id) {
    if (!confirm('Hapus transaksi ini?')) return;
    fetch(`/gudang/other-transactions/${id}`, {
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

function importTransaction() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportTransaction() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush