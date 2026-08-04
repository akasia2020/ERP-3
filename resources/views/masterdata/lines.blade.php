@extends('layouts.app')

@section('title', 'Master Line Produksi')

@section('content')
<div class="page" id="page-masterdata-lines">
  <div class="page-header">
    <div>
      <div class="page-title">Master Line Produksi</div>
      <div class="page-subtitle">Data line produksi untuk manufacturing</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openLineModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Tambah Line
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Line Produksi</div>
        <div class="card-subtitle">Data line produksi untuk manufacturing</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari line..." id="lineSearch" onkeyup="filterLine()"/>
        <button class="btn btn-outline" onclick="importLine()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportLine()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="lineTable">
        <thead>
          <tr>
            <th>Kode Line</th>
            <th>Nama Line</th>
            <th>PIC</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="lineBody">
          @foreach($lines as $line)
          <tr>
            <td><strong>{{ $line->code }}</strong></td>
            <td>{{ $line->name }}</td>
            <td>{{ $line->pic ?? '-' }}</td>
            <td><span class="badge {{ $line->status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">{{ $line->status }}</span></td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="editLine('{{ $line->id }}')">✏️</button>
              <button class="btn btn-ghost btn-sm" onclick="toggleLine('{{ $line->id }}')">🔄</button>
              <button class="btn btn-danger btn-sm" onclick="deleteLine('{{ $line->id }}')">🗑️</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $lines->links() }}
  </div>
</div>

<!-- Modal Tambah/Edit Line -->
<div class="modal-overlay" id="lineModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="lineModalTitle">Tambah Line Produksi</div>
      <button class="modal-close" onclick="closeLineModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="lineForm">
        @csrf
        <input type="hidden" id="lineId">
        <div class="form-group">
          <label class="form-label">Kode Line <span class="required">*</span></label>
          <input type="text" class="form-input" id="lineCode" placeholder="LN-A" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Line <span class="required">*</span></label>
          <input type="text" class="form-input" id="lineName" placeholder="Line Assembly A" required>
        </div>
        <div class="form-group">
          <label class="form-label">PIC Supervisor</label>
          <input type="text" class="form-input" id="linePic" placeholder="Nama supervisor">
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-select" id="lineStatus">
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeLineModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveLine()">Simpan</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterLine() {
    const keyword = document.getElementById('lineSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#lineBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openLineModal() {
    document.getElementById('lineModalTitle').textContent = 'Tambah Line Produksi';
    document.getElementById('lineForm').reset();
    document.getElementById('lineId').value = '';
    document.getElementById('lineCode').value = '';
    document.getElementById('lineModal').classList.add('active');
}

function closeLineModal() {
    document.getElementById('lineModal').classList.remove('active');
}

function editLine(id) {
    fetch(`/masterdata/lines/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('lineModalTitle').textContent = 'Edit Line Produksi';
            document.getElementById('lineId').value = data.id;
            document.getElementById('lineCode').value = data.code;
            document.getElementById('lineName').value = data.name;
            document.getElementById('linePic').value = data.pic || '';
            document.getElementById('lineStatus').value = data.status || 'Aktif';
            document.getElementById('lineModal').classList.add('active');
        });
}

function saveLine() {
    const id = document.getElementById('lineId').value;
    const url = id ? `/masterdata/lines/${id}` : '/masterdata/lines';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        code: document.getElementById('lineCode').value,
        name: document.getElementById('lineName').value,
        pic: document.getElementById('linePic').value,
        status: document.getElementById('lineStatus').value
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
            closeLineModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function toggleLine(id) {
    if (!confirm('Ubah status line ini?')) return;
    fetch(`/masterdata/lines/${id}/toggle-status`, {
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

function deleteLine(id) {
    if (!confirm('Hapus line ini?')) return;
    fetch(`/masterdata/lines/${id}`, {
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

function importLine() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportLine() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush