@extends('layouts.app')

@section('title', 'Dashboard Report')

@section('content')
<div class="page" id="page-reports-dashboard">
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard Report</div>
      <div class="page-subtitle">Ringkasan seluruh sistem ERP Loyal</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-outline" onclick="location.reload()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="23 4 23 10 17 10"/>
          <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/>
        </svg>
        Refresh
      </button>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📦</div></div>
      <div class="kpi-label">Total Material</div>
      <div class="kpi-value">{{ $summary['total_materials'] ?? 0 }}</div>
      <div class="kpi-sub">Bahan Baku</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">💡</div></div>
      <div class="kpi-label">Total Produk</div>
      <div class="kpi-value">{{ $summary['total_products'] ?? 0 }}</div>
      <div class="kpi-sub">Produk Jadi</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📊</div></div>
      <div class="kpi-label">Stock Material</div>
      <div class="kpi-value">{{ number_format($summary['total_material_stock'] ?? 0) }}</div>
      <div class="kpi-sub">Total Stock</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">🏭</div></div>
      <div class="kpi-label">Stock Produk</div>
      <div class="kpi-value">{{ number_format($summary['total_product_stock'] ?? 0) }}</div>
      <div class="kpi-sub">Total Stock</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📦</div></div>
      <div class="kpi-label">Stock WHF</div>
      <div class="kpi-value">{{ number_format($summary['total_whf_stock'] ?? 0) }}</div>
      <div class="kpi-sub">Warehouse FG</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">⚠️</div></div>
      <div class="kpi-label">Stock Menipis</div>
      <div class="kpi-value" style="color: #EF4444">{{ $summary['low_stock_materials'] ?? 0 }}</div>
      <div class="kpi-sub">Material</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">✅</div></div>
      <div class="kpi-label">Produksi Hari Ini</div>
      <div class="kpi-value" style="color: #22C55E">{{ number_format($summary['production_today'] ?? 0) }}</div>
      <div class="kpi-sub">pcs</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📤</div></div>
      <div class="kpi-label">Produksi Bulan Ini</div>
      <div class="kpi-value" style="color: #3B82F6">{{ number_format($summary['production_this_month'] ?? 0) }}</div>
      <div class="kpi-sub">pcs</div>
    </div>
  </div>

  <!-- Charts Section -->
  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Trend Produksi 30 Hari</div></div>
      </div>
      <div class="chart-container">
        <canvas id="productionTrendChart"></canvas>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Stock Movement 30 Hari</div></div>
      </div>
      <div class="chart-container">
        <canvas id="stockMovementChart"></canvas>
      </div>
    </div>
  </div>

  <div class="card" style="margin-top: 20px;">
    <div class="card-header">
      <div><div class="card-title">Ringkasan Incoming vs Outgoing</div></div>
    </div>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Kategori</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Total Material Masuk</td>
            <td><strong>{{ number_format($incomingOutgoing['total_material_incoming'] ?? 0) }}</strong></td>
          </tr>
          <tr>
            <td>Total Material Terpakai</td>
            <td><strong>{{ number_format($incomingOutgoing['total_material_used'] ?? 0) }}</strong></td>
          </tr>
          <tr>
            <td>Total WHF Incoming</td>
            <td><strong>{{ number_format($incomingOutgoing['total_incoming'] ?? 0) }}</strong></td>
          </tr>
          <tr>
            <td>Total WHF Outgoing</td>
            <td><strong>{{ number_format($incomingOutgoing['total_outgoing'] ?? 0) }}</strong></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Production Trend Chart
    const productionTrend = @json($productionTrend);
    if (productionTrend && productionTrend.length > 0) {
        const productionCtx = document.getElementById('productionTrendChart').getContext('2d');
        new Chart(productionCtx, {
            type: 'line',
            data: {
                labels: productionTrend.map(item => item.date),
                datasets: [{
                    label: 'Produksi (pcs)',
                    data: productionTrend.map(item => item.total),
                    borderColor: '#D4AF37',
                    backgroundColor: 'rgba(212, 175, 55, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: { family: 'Inter' }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Stock Movement Chart
    const stockMovement = @json($stockMovement);
    if (stockMovement && stockMovement.length > 0) {
        const stockCtx = document.getElementById('stockMovementChart').getContext('2d');
        new Chart(stockCtx, {
            type: 'bar',
            data: {
                labels: stockMovement.map(item => item.date),
                datasets: [
                    {
                        label: 'Masuk',
                        data: stockMovement.map(item => item.incoming),
                        backgroundColor: 'rgba(34, 197, 94, 0.6)',
                        borderColor: '#22C55E',
                        borderWidth: 1
                    },
                    {
                        label: 'Keluar',
                        data: stockMovement.map(item => item.outgoing),
                        backgroundColor: 'rgba(239, 68, 68, 0.6)',
                        borderColor: '#EF4444',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: { family: 'Inter' }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endpush