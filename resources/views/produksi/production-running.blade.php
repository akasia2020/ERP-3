@extends('layouts.app')

@section('title', 'Planning Berjalan - Produksi')

@section('content')
<div class="page" id="page-produksi-production-running">
  <div class="page-header">
    <div>
      <div class="page-title">Planning Berjalan</div>
      <div class="page-subtitle">Detail produk per line produksi dengan status line</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Planning Berjalan</div>
        <div class="card-subtitle">Monitoring produksi per line</div>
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
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>LINE</th>
            <th>Status Produksi</th>
            <th>Total Qty</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="runningBody">
          @foreach($plans as $plan)
          @php
            $hasSisa = $plan->remaining_qty > 0;
            $statusProduksi = $hasSisa ? 'Partial' : 'Full Produksi';
          @endphp
          <tr class="{{ $hasSisa ? 'row-stock-warning' : '' }}">
            <td><strong>{{ $plan->plan_number }}</strong></td>
            <td>{{ $plan->product->sku ?? '-' }}</td>
            <td>{{ $plan->product->name ?? '-' }}</td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="showLineDetail('{{ $plan->id }}')" style="font-size:11px;padding:4px 10px;border:1px solid var(--border);border-radius:6px;cursor:pointer">
                📋 Lihat Line
              </button>
            </td>
            <td>
              <span class="badge {{ $hasSisa ? 'badge-warning' : 'badge-success' }}">
                {{ $statusProduksi }}
              </span>
            </td>
            <td>{{ $plan->quantity }}</td>
            <td>
              <span class="badge {{ $plan->status === 'Proses' ? 'badge-info' : 'badge-success' }}">
                {{ $plan->status }}
              </span>
            </td>
            <td>
              <button class="btn btn-ghost btn-sm" onclick="showPlanDetail('{{ $plan->id }}')">📋 Detail</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $plans->links() }}
  </div>
</div>

<!-- Modal Detail Planning -->
<div class="modal-overlay" id="planDetailModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title" id="planDetailTitle">Detail Planning</div>
      <button class="modal-close" onclick="closePlanDetailModal()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body" id="planDetailBody">
      <!-- Content will be loaded via AJAX -->
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closePlanDetailModal()">Tutup</button>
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

function showPlanDetail(id) {
    fetch(`/produksi/production-running/${id}/detail`)
        .then(response => response.json())
        .then(data => {
            const body = document.getElementById('planDetailBody');
            const plan = data.plan;
            const progress = data.progress || 0;
            const isComplete = progress >= 100;
            
            let lineHtml = '';
            if (data.distributions && data.distributions.length > 0) {
                lineHtml = data.distributions.map(d => `
                    <div style="display:flex;justify-content:space-between;padding:10px 16px;background:var(--card);border-radius:10px;border:1px solid var(--border);margin-bottom:8px;align-items:center">
                        <span style="font-weight:600;color:var(--text);font-size:14px">${d.line_name}</span>
                        <span style="font-weight:700;color:var(--accent);font-size:15px">${d.assigned_qty} pcs</span>
                        <span style="font-weight:600;color:${d.status === 'Selesai' ? 'var(--success)' : 'var(--warning)'};font-size:13px;padding:4px 12px;border-radius:20px;background:${d.status === 'Selesai' ? 'rgba(34,197,94,0.15)' : 'rgba(245,158,11,0.15)'}">${d.status}</span>
                    </div>
                `).join('');
            } else {
                lineHtml = '<div style="color:var(--text-soft);font-size:13px;padding:12px;text-align:center">Belum ada distribusi</div>';
            }
            
            body.innerHTML = `
                <div class="form-section-title" style="font-size:18px;margin-bottom:18px">📋 ${plan.plan_number}</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
                    <div style="background:var(--bg);padding:14px 18px;border-radius:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Kode Produk</div>
                        <div style="font-weight:700;font-size:16px;margin-top:2px">${plan.product ? plan.product.sku : '-'}</div>
                    </div>
                    <div style="background:var(--bg);padding:14px 18px;border-radius:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Nama Produk</div>
                        <div style="font-weight:700;font-size:16px;margin-top:2px">${plan.product ? plan.product.name : '-'}</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:18px">
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Total Qty</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:var(--text)">${plan.quantity}</div>
                    </div>
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Progress</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:${isComplete ? 'var(--success)' : 'var(--warning)'}">${progress}%</div>
                    </div>
                    <div style="background:var(--bg);padding:12px 16px;border-radius:10px;border:1px solid var(--border);text-align:center">
                        <div style="font-size:11px;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px">Sisa Qty</div>
                        <div style="font-weight:700;font-size:20px;margin-top:2px;color:${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">${plan.remaining_qty}</div>
                    </div>
                </div>
                <div class="form-divider"></div>
                <div class="form-section-title" style="margin-bottom:14px;font-size:15px">🏭 Distribusi per Line</div>
                <div style="background:var(--bg);padding:16px;border-radius:12px;border:1px solid var(--border)">
                    ${lineHtml}
                </div>
                <div style="margin-top:16px;padding:14px 18px;background:${plan.remaining_qty > 0 ? 'var(--alert-warning-bg)' : 'var(--alert-success-bg)'};border-radius:10px;border-left:4px solid ${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">
                    <div style="font-size:15px;font-weight:600;color:${plan.remaining_qty > 0 ? 'var(--warning)' : 'var(--success)'}">
                        ${plan.remaining_qty > 0 ? '⚠️ Masih ada sisa produksi' : '✅ Full produksi selesai'}
                    </div>
                    <div style="font-size:13px;color:var(--text-soft);margin-top:4px">Status: <strong>${plan.status}</strong></div>
                </div>
            `;
            
            document.getElementById('planDetailTitle').textContent = `Detail Planning - ${plan.plan_number}`;
            document.getElementById('planDetailModal').classList.add('active');
        });
}

function closePlanDetailModal() {
    document.getElementById('planDetailModal').classList.remove('active');
}

function showLineDetail(id) {
    fetch(`/produksi/production-running/${id}/lines`)
        .then(response => response.json())
        .then(data => {
            const body = document.getElementById('planDetailBody');
            
            if (!data || data.length === 0) {
                body.innerHTML = '<div style="padding:20px;text-align:center;color:var(--text-soft)">Belum ada distribusi ke line</div>';
            } else {
                let html = '<div class="form-section-title" style="margin-bottom:14px;font-size:15px">📊 Distribusi per Line</div>';
                data.forEach(d => {
                    const progress = d.assigned_qty > 0 ? Math.round((d.finished_qty / d.assigned_qty) * 100) : 0;
                    html += `
                        <div style="background:var(--card);border-radius:10px;border:1px solid var(--border);margin-bottom:10px;overflow:hidden">
                            <div style="display:flex;justify-content:space-between;padding:12px 16px;align-items:center">
                                <span style="font-weight:600;color:var(--text);font-size:14px">${d.line_name}</span>
                                <span style="font-weight:700;color:var(--accent);font-size:15px">${d.assigned_qty} pcs</span>
                                <span style="font-weight:600;color:${d.status === 'Selesai' ? 'var(--success)' : 'var(--warning)'};font-size:12px;padding:3px 14px;border-radius:20px;background:${d.status === 'Selesai' ? 'rgba(34,197,94,0.15)' : 'rgba(245,158,11,0.15)'}">${d.status}</span>
                            </div>
                            <div style="padding:0 16px 12px 16px">
                                <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--text-soft);margin-bottom:4px">
                                    <span>Progress: ${d.finished_qty} pcs selesai</span>
                                    <span>${progress}%</span>
                                </div>
                                <div style="height:6px;background:var(--bg);border-radius:3px;overflow:hidden">
                                    <div style="height:100%;width:${progress}%;background:${d.status === 'Selesai' ? 'var(--success)' : 'var(--warning)'};border-radius:3px;transition:width 0.5s ease"></div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                body.innerHTML = html;
            }
            
            document.getElementById('planDetailTitle').textContent = 'Detail Line Produksi';
            document.getElementById('planDetailModal').classList.add('active');
        });
}
</script>
@endpush