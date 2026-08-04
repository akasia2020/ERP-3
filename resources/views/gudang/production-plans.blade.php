@extends('layouts.app')

@section('title', 'Planning Produksi - Gudang')

@section('content')
<div class="page" id="page-gudang-production-plans">
  <div class="page-header">
    <div>
      <div class="page-title">Planning Produksi</div>
      <div class="page-subtitle">Permintaan produksi yang akan dikirim ke Divisi Produksi</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="openPlanModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
        Buat Planning
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Planning Produksi</div>
        <div class="card-subtitle">Data planning produksi yang telah dibuat</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="planSearch" onkeyup="filterPlan()"/>
        <button class="btn btn-outline" onclick="exportPlan()">📊 Export</button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="planTable">
        <thead>
          <tr>
            <th>No Planning</th>
            <th>Tanggal</th>
            <th>Nama Produk</th>
            <th>QTY</th>
            <th>Sisa Planning</th>
            <th>Total Bahan</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="planBody">
          @foreach($plans as $plan)
          @php
            $statusClass = 'badge-warning';
            if($plan->status === 'Proses') $statusClass = 'badge-info';
            else if($plan->status === 'Selesai') $statusClass = 'badge-success';
            else if($plan->status === 'Batal') $statusClass = 'badge-danger';
          @endphp
          <tr class="{{ $plan->remaining_qty > 0 && $plan->status !== 'Selesai' && $plan->status !== 'Batal' ? 'row-stock-warning' : '' }}">
            <td><strong>{{ $plan->plan_number }}</strong></td>
            <td>{{ $plan->plan_date }}</td>
            <td>{{ $plan->product->name ?? '-' }}</td>
            <td>{{ $plan->quantity }}</td>
            <td><strong>{{ $plan->remaining_qty }}</strong></td>
            <td>{{ $plan->total_materials }}</td>
            <td><span class="badge {{ $statusClass }}">{{ $plan->status }}</span></td>
            <td>
              @if($plan->status === 'Draft')
                <button class="btn btn-success btn-sm" onclick="sendPlan('{{ $plan->id }}')">Kirim</button>
                <button class="btn btn-ghost btn-sm" onclick="editPlan('{{ $plan->id }}')">✏️</button>
                <button class="btn btn-danger btn-sm" onclick="deletePlan('{{ $plan->id }}')">🗑️</button>
              @elseif($plan->status === 'Proses')
                <span class="badge badge-info">Diproses</span>
                @if($plan->remaining_qty > 0)
                  <button class="btn btn-warning btn-sm" onclick="continuePlan('{{ $plan->id }}')">⏩ Lanjutkan</button>
                @endif
              @else
                <span class="badge {{ $statusClass }}">{{ $plan->status }}</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $plans->links() }}
  </div>
</div>

<!-- Modal Buat/Edit Planning -->
<div class="modal-overlay" id="planModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="planModalTitle">Buat Planning Produksi</div>
      <button class="modal-close" onclick="closePlanModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="planForm">
        @csrf
        <input type="hidden" id="planId">
        <div class="form-group">
          <label class="form-label">Pilih Produk <span class="required">*</span></label>
          <select class="form-select" id="planProduct" onchange="calculateMaterials()" required>
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $product)
              <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Qty Produksi <span class="required">*</span></label>
            <input type="number" class="form-input" id="planQuantity" value="1000" min="1" onchange="calculateMaterials()" required>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select class="form-select" id="planPriority">
              <option value="High">High</option>
              <option value="Medium" selected>Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Mulai</label>
          <input type="date" class="form-input" id="planDate" value="{{ date('Y-m-d') }}">
        </div>
        <div class="form-divider"></div>
        <div class="form-section-title">Kebutuhan Bahan Baku</div>
        <div id="materialRequirements">
          <div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Pilih produk untuk melihat kebutuhan bahan</div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <textarea class="form-textarea" id="planNotes" placeholder="Catatan planning..."></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closePlanModal()">Batal</button>
      <button class="btn btn-gold" onclick="savePlan()">Simpan</button>
    </div>
  </div>
</div>

<!-- Modal Kirim Planning (Distribusi) -->
<div class="modal-overlay" id="distribusiModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title">Kirim Planning ke Produksi</div>
      <button class="modal-close" onclick="closeDistribusiModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <form id="distribusiForm">
        @csrf
        <input type="hidden" id="distribusiPlanId">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">No Planning</label>
            <input type="text" class="form-input" id="distribusiPlanNumber" readonly>
          </div>
          <div class="form-group">
            <label class="form-label">Total Qty</label>
            <input type="text" class="form-input" id="distribusiTotalQty" readonly>
          </div>
        </div>
        <div class="form-divider"></div>
        <div class="form-section-title">Distribusi ke Line Produksi</div>
        <div id="distribusiLines">
          @foreach($lines as $line)
          <div class="material-item">
            <div>
              <div class="material-item-name">{{ $line->name }}</div>
              <div class="material-item-spec">{{ $line->code }} • PIC: {{ $line->pic ?? '-' }}</div>
            </div>
            <div>
              <input type="number" class="form-input line-dist-qty" data-line="{{ $line->id }}" value="0" min="0" style="width:100px" onchange="updateDistribusiTotal()">
            </div>
            <div style="text-align:center;font-size:11px;color:var(--text-soft)">pcs</div>
            <div></div>
          </div>
          @endforeach
        </div>
        <div style="background:var(--bg);padding:14px;border-radius:10px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;border:1px solid var(--border)">
          <div style="font-size:12px;color:var(--text-soft)">Total Terdistribusi</div>
          <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--accent)" id="distribusiTotal">0 pcs</div>
        </div>
        <div style="background:var(--bg);padding:14px;border-radius:10px;margin-top:10px;display:flex;justify-content:space-between;align-items:center;border:1px solid var(--border)">
          <div style="font-size:12px;color:var(--text-soft)">Sisa Qty</div>
          <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--warning)" id="distribusiSisa">0 pcs</div>
        </div>
        <div class="form-group" style="margin-top:14px">
          <label class="form-label">Tanggal Mulai</label>
          <input type="date" class="form-input" id="distribusiDate" value="{{ date('Y-m-d') }}">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeDistribusiModal()">Batal</button>
      <button class="btn btn-gold" onclick="saveDistribusi()">Kirim</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentPlanId = null;

function filterPlan() {
    const keyword = document.getElementById('planSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#planBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function openPlanModal() {
    document.getElementById('planModalTitle').textContent = 'Buat Planning Produksi';
    document.getElementById('planForm').reset();
    document.getElementById('planId').value = '';
    document.getElementById('planDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('planQuantity').value = 1000;
    document.getElementById('materialRequirements').innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Pilih produk untuk melihat kebutuhan bahan</div>';
    document.getElementById('planModal').classList.add('active');
}

function closePlanModal() {
    document.getElementById('planModal').classList.remove('active');
}

function calculateMaterials() {
    const productId = document.getElementById('planProduct').value;
    const quantity = parseInt(document.getElementById('planQuantity').value) || 0;
    const container = document.getElementById('materialRequirements');
    
    if (!productId || quantity <= 0) {
        container.innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-soft);font-size:12px">Pilih produk dan qty untuk melihat kebutuhan bahan</div>';
        return;
    }
    
    fetch(`/gudang/production-plans/calculate-materials/${productId}/${quantity}`)
        .then(response => response.json())
        .then(data => {
            if (!data || !data.requirements || data.requirements.length === 0) {
                container.innerHTML = '<div style="text-align:center;padding:20px;color:var(--warning);font-size:12px">⚠ Produk belum memiliki formula bahan baku</div>';
                return;
            }
            
            let html = `<div class="material-item" style="background:transparent;padding:0 10px 10px;font-weight:700;font-size:11px;color:var(--text-soft);text-transform:uppercase;border-bottom:1px solid var(--border);border-radius:0;margin-bottom:10px">
                <div>Material</div><div style="text-align:center">Qty/Unit</div><div style="text-align:center">Total</div><div style="text-align:center">Satuan</div><div style="text-align:center">Status</div>
            </div>`;
            
            data.requirements.forEach(m => {
                const isAvailable = m.is_available;
                const color = isAvailable ? 'var(--success)' : 'var(--danger)';
                const statusText = isAvailable ? '✅ Cukup' : '❌ Kurang';
                
                html += `<div class="material-item">
                    <div>
                        <div class="material-item-name">${m.name}</div>
                        <div class="material-item-spec">${m.code} • ${m.specification || ''}</div>
                    </div>
                    <div style="text-align:center">${m.qty_per_unit}</div>
                    <div style="text-align:center;font-weight:700;color:${color}">${m.total_required}</div>
                    <div style="text-align:center;font-size:11px;color:var(--text-soft)">${m.unit}</div>
                    <div style="text-align:center">
                        <span style="color:${color};font-weight:600">${statusText}</span>
                        <div style="font-size:10px;color:var(--text-soft)">Stock: ${m.stock_current}</div>
                    </div>
                </div>`;
            });
            
            container.innerHTML = html;
        });
}

function savePlan() {
    const id = document.getElementById('planId').value;
    const url = id ? `/gudang/production-plans/${id}` : '/gudang/production-plans';
    const method = id ? 'PUT' : 'POST';
    
    const data = {
        product_id: document.getElementById('planProduct').value,
        quantity: parseInt(document.getElementById('planQuantity').value) || 0,
        priority: document.getElementById('planPriority').value,
        plan_date: document.getElementById('planDate').value,
        notes: document.getElementById('planNotes').value
    };
    
    if (!data.product_id || data.quantity <= 0) {
        showToast('danger', 'Error', 'Pilih produk dan qty yang valid');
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
            closePlanModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function editPlan(id) {
    fetch(`/gudang/production-plans/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('planModalTitle').textContent = 'Edit Planning Produksi';
            document.getElementById('planId').value = data.id;
            document.getElementById('planProduct').value = data.product_id;
            document.getElementById('planQuantity').value = data.quantity;
            document.getElementById('planPriority').value = data.priority || 'Medium';
            document.getElementById('planDate').value = data.plan_date;
            document.getElementById('planNotes').value = data.notes || '';
            document.getElementById('planModal').classList.add('active');
            calculateMaterials();
        });
}

function deletePlan(id) {
    if (!confirm('Hapus planning ini?')) return;
    fetch(`/gudang/production-plans/${id}`, {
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

function sendPlan(id) {
    fetch(`/gudang/production-plans/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            currentPlanId = id;
            document.getElementById('distribusiPlanId').value = id;
            document.getElementById('distribusiPlanNumber').value = data.plan_number;
            document.getElementById('distribusiTotalQty').value = data.quantity + ' pcs';
            document.getElementById('distribusiDate').value = '{{ date("Y-m-d") }}';
            
            // Reset qty inputs
            document.querySelectorAll('.line-dist-qty').forEach(el => el.value = 0);
            updateDistribusiTotal();
            document.getElementById('distribusiModal').classList.add('active');
        });
}

function closeDistribusiModal() {
    document.getElementById('distribusiModal').classList.remove('active');
}

function updateDistribusiTotal() {
    const inputs = document.querySelectorAll('.line-dist-qty');
    let total = 0;
    inputs.forEach(inp => total += parseInt(inp.value) || 0);
    
    const totalQty = parseInt(document.getElementById('distribusiTotalQty').value) || 0;
    const sisa = Math.max(0, totalQty - total);
    
    document.getElementById('distribusiTotal').textContent = total + ' pcs';
    document.getElementById('distribusiSisa').textContent = sisa + ' pcs';
}

function saveDistribusi() {
    const planId = document.getElementById('distribusiPlanId').value;
    const inputs = document.querySelectorAll('.line-dist-qty');
    const distributions = [];
    let total = 0;
    
    inputs.forEach(inp => {
        const qty = parseInt(inp.value) || 0;
        if (qty > 0) {
            distributions.push({
                line_id: inp.dataset.line,
                quantity: qty,
                distribution_date: document.getElementById('distribusiDate').value
            });
            total += qty;
        }
    });
    
    if (distributions.length === 0) {
        showToast('danger', 'Error', 'Minimal 1 line harus didistribusi');
        return;
    }
    
    const totalQty = parseInt(document.getElementById('distribusiTotalQty').value) || 0;
    if (total > totalQty) {
        showToast('danger', 'Error', 'Total distribusi melebihi qty planning');
        return;
    }
    
    fetch(`/gudang/production-plans/${planId}/send`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ distributions: distributions })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Berhasil', result.message);
            closeDistribusiModal();
            location.reload();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function continuePlan(id) {
    // Similar to sendPlan but for continuing
    showToast('info', 'Info', 'Fitur lanjutkan sisa planning akan segera tersedia');
}

function exportPlan() {
    showToast('info', 'Info', 'Export Excel akan segera tersedia');
}
</script>
@endpush