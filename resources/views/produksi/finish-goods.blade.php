@extends('layouts.app')

@section('title', 'Finish Good - Produksi')

@section('content')
<div class="page" id="page-produksi-finish-goods">
  <div class="page-header">
    <div>
      <div class="page-title">Finish Good WHF</div>
      <div class="page-subtitle">Barang jadi yang dikirim ke WHF</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openFinishGoodModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Kirim WHF
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Finish Good</div>
        <div class="card-subtitle">Barang jadi yang telah dikirim ke WHF</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="fgSearch" onkeyup="filterFinishGood()"/>
        <button class="btn btn-outline" onclick="importFinishGood()">📂 Import</button>
        <button class="btn btn-outline" onclick="exportFinishGood()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="fgTable">
        <thead>
          <tr>
            <th>No Planning</th>
            <th>Kode Barang</th>
            <th>Nama Product</th>
            <th>No SJ</th>
            <th>No Hasil</th>
            <th>Line</th>
            <th>PIC</th>
            <th>Qty</th>
            <th>QC</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="fgBody">
          @foreach($finishGoods as $fg)
          <tr>
            <td><strong>{{ $fg->plan->plan_number ?? '-' }}</strong></td>
            <td>{{ $fg->product->sku ?? '-' }}</td>
            <td>{{ $fg->product->name ?? '-' }}</td>
            <td>{{ $fg->delivery_number }}</td>
            <td><strong>{{ $fg->finish_number }}</strong></td>
            <td>{{ $fg->line->name ?? '-' }}</td>
            <td>{{ $fg->pic ?? '-' }}</td>
            <td>{{ $fg->quantity }}</td>
            <td><span class="badge badge-success">{{ $fg->qc_status }}</span></td>
            <td>{{ $fg->finish_date }}</td>
            <td><span class="badge badge-success">{{ $fg->status }}</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $finishGoods->links() }}
  </div>
</div>

<!-- Modal Kirim Finish Good -->
<div class="modal-overlay" id="finishGoodModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title">Kirim Finish Good ke WHF</div>
      <button class="modal-close" onclick="closeFinishGoodModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="finishGoodForm">
        @csrf
        <div class="form-group">
          <label class="form-label">Pilih Planning <span class="required">*</span></label>
          <select class="form-select" id="fgPlan" onchange="updateFgInfo()" required>
            <option value="">-- Pilih Planning --</option>
            @foreach($plans as $plan)
              <option value="{{ $plan->id }}">{{ $plan->plan_number }} - {{ $plan->product->name ?? '-' }} (sisa: {{ $plan->remaining_qty }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" class="form-input" id="fgDate" value="{{ date('Y-m-d') }}">
          </div>
          <div class="form-group">
            <label class="form-label">No Surat Jalan <span class="required">*</span></label>
            <input type="text" class="form-input" id="fgSJ" placeholder="SJ-001" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">No Hasil Selesai (Auto)</label>
          <input type="text" class="form-input" id="fgNoHasil" readonly>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Line Produksi <span class="required">*</span></label>
            <select class="form-select" id="fgLine" required>
              <option value="">-- Pilih Line --</option>
              @foreach($lines as $line)
                <option value="{{ $line->id }}">{{ $line->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">PIC</label>
            <input type="text" class="form-input" id="fgPic" placeholder="Nama PIC">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Qty <span class="required">*</span></label>
            <input type="number" class="form-input" id="fgQty" value="1" min="1" oninput="validateFgQty()" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status QC</label>
            <select class="form-select" id="fgQC">
              <option value="Passed">Passed</option>
              <option value="Failed">Failed</option>
            </select>
          </div>
        </div>
        <div id="fgValidation" style="padding:10px;border-radius:8px;margin-top:10px;display:none"></div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea class="form-textarea" id="fgNotes" placeholder="Catatan..."></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeFinishGoodModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveFinishGood()">Kirim</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let fgCounter = 1;

function filterFinishGood() {
    const keyword = document.getElementById('fgSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#fgBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openFinishGoodModal() {
    document.getElementById('finishGoodForm').reset();
    document.getElementById('fgDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('fgSJ').value = 'SJ-{{ str_pad(rand(1,999), 3, "0", STR_PAD_LEFT) }}';
    document.getElementById('fgQty').value = 1;
    document.getElementById('fgValidation').style.display = 'none';
    
    // Generate FG number
    fetch('/produksi/finish-goods/generate-number')
        .then(response => response.json())
        .then(data => {
            document.getElementById('fgNoHasil').value = data.finish_number || 'FG-2026-001';
        });
    
    document.getElementById('finishGoodModal').classList.add('active');
}

function closeFinishGoodModal() {
    document.getElementById('finishGoodModal').classList.remove('active');
}

function updateFgInfo() {
    const planId = document.getElementById('fgPlan').value;
    if (!planId) return;
    
    fetch(`/produksi/finish-goods/plan-info/${planId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('fgQty').max = data.remaining_qty;
            document.getElementById('fgQty').placeholder = `Max ${data.remaining_qty}`;
        });
}

function validateFgQty() {
    const planId = document.getElementById('fgPlan').value;
    const qty = parseInt(document.getElementById('fgQty').value) || 0;
    const valDiv = document.getElementById('fgValidation');
    
    if (!planId) {
        valDiv.style.display = 'none';
        return;
    }
    
    fetch(`/produksi/finish-goods/validate-qty/${planId}/${qty}`)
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

function saveFinishGood() {
    const data = {
        plan_id: document.getElementById('fgPlan').value,
        delivery_number: document.getElementById('fgSJ').value,
        line_id: document.getElementById('fgLine').value,
        pic: document.getElementById('fgPic').value,
        quantity: parseInt(document.getElementById('fgQty').value) || 0,
        qc_status: document.getElementById('fgQC').value,
        finish_date: document.getElementById('fgDate').value,
        notes: document.getElementById('fgNotes').value
    };
    
    if (!data.plan_id || !data.delivery_number || !data.line_id || data.quantity <= 0) {
        showToast('danger', 'Error', 'Lengkapi semua data yang wajib diisi');
        return;
    }
    
    fetch('/produksi/finish-goods', {
        method: 'POST',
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
            closeFinishGoodModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function importFinishGood() {
    showToast('info', 'Info', 'Import Excel akan segera tersedia');
}

function exportFinishGood() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush