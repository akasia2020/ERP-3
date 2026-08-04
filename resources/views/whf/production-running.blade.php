@extends('layouts.app')

@section('title', 'Planning Berjalan - WHF')

@section('content')
<div class="page" id="page-whf-production-running">
  <div class="page-header">
    <div>
      <div class="page-title">Planning Berjalan</div>
      <div class="page-subtitle">Monitoring data dari produksi per line</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Planning Berjalan</div>
        <div class="card-subtitle">Monitoring produksi dari WHF</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="text" class="form-input" style="max-width:260px" placeholder="🔍 Cari data..." id="runningSearch" onkeyup="filterRunning()"/>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="runningTable">
        <thead>
          <tr>
            <th>No Planning</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>LINE</th>
            <th>Status Produksi</th>
            <th>Total Qty</th>
            <th>Info</th>
          </tr>
        </thead>
        <tbody id="runningBody">
          @foreach($plans as $plan)
          @php
            $hasSisa = $plan->remaining_qty > 0;
          @endphp
          <tr class="{{ $hasSisa ? 'row-stock-warning' : '' }}">
            <td><strong>{{ $plan->plan_number }}</strong></td>
            <td>{{ $plan->product->sku ?? '-' }}</td>
            <td>{{ $plan->product->name ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="showLineDetail('{{ $plan->id }}')" style="font-size:11px;padding:4px 10px;border:1px solid var(--border);border-radius:6px;cursor:pointer">
                📋 Line
              </button>
            </td>
            <td>
              <span class="badge {{ $hasSisa ? 'badge-warning' : 'badge-success' }}">
                {{ $hasSisa ? 'Partial' : 'Full Produksi' }}
              </span>
            </td>
            <td>{{ $plan->quantity }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="showDetail('{{ $plan->id }}')">📋 Lihat</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $plans->links() }}
  </div>
</div>

<!-- Modal Detail -->
<div class="modal-overlay" id="whfDetailModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="whfDetailTitle">Detail Planning</div>
      <button class="modal-close" onclick="closeWhfDetailModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body" id="whfDetailBody">
      <!-- Content will be loaded via AJAX -->
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeWhfDetailModal()">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterRunning() {
    const keyword = document.getElementById('runningSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#runningBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}

function showDetail(id) {
    fetch(`/whf/production-running/${id}/detail`)
        .then(response => response.json())
        .then(data => {
            const body = document.getElementById('whfDetailBody');
            const plan = data.plan;
            
            let lineHtml = '';
            if (data.distributions && data.distributions.length > 0) {
                lineHtml = data.distributions.map(d => `
                    <div style="display:flex;justify-content:space-between;padding:10px 16px;background:var(--card);border-radius:10px;border:1px solid var(--border);margin-bottom:8px;align-items:center">
                        <span style="font-weight:600;color:var(--text);font-size:14px">${d.line_name}</span>
                        <span style="font-weight:700;color:var(--accent);font-size:15px">${d.assigned_qty} pcs</span>
                        <span style="font-weight:600;color:${d.status === 'Selesai' ? 'var(--success)' : 'var(--warning)'}">${d.status}</span>
                    </div>
                `).join('');
            } else {
                lineHtml = '<div style="color:var(--text-soft);font-size:13px;padding:12px;text-align:center">Belum ada distribusi</div>';
            }
            
            body.innerHTML = `
                <div class="form-section-title" style="font-size:18px;margin-bottom:18px">🏭 ${plan.plan_number}</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
                    <div style="background:var(--bg);padding:14px 18px;border-radius:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Kode Barang</div>
                        <div style="font-weight:700;font-size:16px;margin-top:2px">${plan.product ? plan.product.sku : '-'}</div>
                    </div>
                    <div style="background:var(--bg);padding:14px 18px;border-radius:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Nama Barang</div>
                        <div style="font-weight:700;font-size:16px;margin-top:2px">${plan.product ? plan.product.name : '-'}</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:18px">
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Total Qty</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:var(--text)">${plan.quantity}</div>
                    </div>
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Sudah Diproduksi</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:var(--success)">${data.total_finished || 0}</div>
                    </div>
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Sisa Qty</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">${plan.remaining_qty}</div>
                    </div>
                </div>
                <div class="form-divider"></div>
                <div class="form-section-title" style="margin-bottom:14px;font-size:15px">📊 Distribusi per Line</div>
                <div style="background:var(--bg);padding:16px;border-radius:12px;border:1px solid var(--border)">
                    ${lineHtml}
                </div>
                <div style="margin-top:16px;padding:14px 18px;background:${plan.remaining_qty > 0 ? 'var(--alert-warning-bg)' : 'var(--alert-success-bg)'};border-radius:10px;border-left:4px solid ${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">
                    <div style="font-size:15px;font-weight:600;color:${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">
                        ${plan.remaining_qty > 0 ? '⚠️ Masih ada sisa produksi' : '✅ Full produksi selesai'}
                    </div>
                </div>
            `;
            
            document.getElementById('whfDetailTitle').textContent = `Detail - ${plan.plan_number}`;
            document.getElementById('whfDetailModal').classList.add('active');
        });
}

function showLineDetail(id) {
    // Similar to showDetail but focused on lines
    showDetail(id);
}

function closeWhfDetailModal() {
    document.getElementById('whfDetailModal').classList.remove('active');
}
</script>
@endpush