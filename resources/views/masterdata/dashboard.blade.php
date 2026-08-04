@extends('layouts.app')

@section('title', 'Dashboard - Master Data')

@section('content')
<div class="page" id="page-dashboard-masterdata">
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard Master Data</div>
      <div class="page-subtitle">Pusat data utama perusahaan</div>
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

  <div class="division-hero">
    <div class="division-hero-content">
      <div>
        <h2>Selamat Datang, Manager Master Data</h2>
        <p>Anda mengelola seluruh data pusat perusahaan: supplier, bahan baku, produk jadi, dan line produksi.</p>
      </div>
      <div class="division-hero-stats">
        <div class="division-stat">
          <div class="division-stat-value" id="mdCountSupplier">{{ $supplierCount ?? 0 }}</div>
          <div class="division-stat-label">Supplier</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" id="mdCountMaterial">{{ $materialCount ?? 0 }}</div>
          <div class="division-stat-label">Material</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" id="mdCountProduct">{{ $productCount ?? 0 }}</div>
          <div class="division-stat-label">Produk</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" id="mdCountLine">{{ $lineCount ?? 0 }}</div>
          <div class="division-stat-label">Line</div>
        </div>
      </div>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📦</div></div>
      <div class="kpi-label">Total Supplier</div>
      <div class="kpi-value" id="kpiSupplier">{{ $supplierCount ?? 0 }}</div>
      <div class="kpi-sub">Aktif</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">🧩</div></div>
      <div class="kpi-label">Total Material</div>
      <div class="kpi-value" id="kpiMaterial">{{ $materialCount ?? 0 }}</div>
      <div class="kpi-sub">Terdaftar</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">💡</div></div>
      <div class="kpi-label">Total Produk Jadi</div>
      <div class="kpi-value" id="kpiProduct">{{ $productCount ?? 0 }}</div>
      <div class="kpi-sub">Aktif</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">⚙️</div></div>
      <div class="kpi-label">Line Produksi</div>
      <div class="kpi-value" id="kpiLine">{{ $lineCount ?? 0 }}</div>
      <div class="kpi-sub">Aktif</div>
    </div>
  </div>

  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Aktivitas Master Data Terbaru</div>
        </div>
      </div>
      <div class="timeline" id="mdTimeline">
        @forelse($recentActivities ?? [] as $activity)
          <div class="timeline-item">
            <div class="timeline-dot {{ $activity->type ?? 'info' }}"></div>
            <div class="timeline-content">
              <div class="timeline-title">{{ $activity->title }}</div>
              <div class="timeline-desc">{{ $activity->description }}</div>
              <div class="timeline-time">{{ $activity->created_at->diffForHumans() }}</div>
            </div>
          </div>
        @empty
          <div class="timeline-item">
            <div class="timeline-dot info"></div>
            <div class="timeline-content">
              <div class="timeline-title">Belum ada aktivitas</div>
              <div class="timeline-desc">Mulai kelola data master Anda</div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Quick Actions</div>
        </div>
      </div>
      <div class="shortcuts">
        <div class="shortcut" onclick="window.location.href='{{ route('masterdata.suppliers.index') }}'">
          <div class="shortcut-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
          </div>
          <div class="shortcut-label">Tambah Data</div>
        </div>
        <div class="shortcut" onclick="window.location.href='{{ route('masterdata.reports.index') }}'">
          <div class="shortcut-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
          <div class="shortcut-label">Lihat Laporan</div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto refresh dashboard data every 5 minutes
    setInterval(function() {
        location.reload();
    }, 300000);
});
</script>
@endpush