@extends('layouts.app')

@section('title', 'Dashboard - Divisi WHF')

@section('content')
<div class="page" id="page-dashboard-whf">
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard Divisi WHF</div>
      <div class="page-subtitle">Warehouse Finished Goods</div>
    </div>
  </div>

  <div class="division-hero">
    <div class="division-hero-content">
      <div>
        <h2>Selamat Datang, Manager WHF</h2>
        <p>Anda menerima hasil produksi, menyimpan produk jadi, dan mengelola distribusi.</p>
      </div>
      <div class="division-hero-stats">
        <div class="division-stat">
          <div class="division-stat-value">{{ number_format($totalStock ?? 0) }}</div>
          <div class="division-stat-label">Total Stock</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" style="color: #22C55E">{{ $incoming ?? 0 }}</div>
          <div class="division-stat-label">Incoming</div>
        </div>
      </div>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📦</div></div>
      <div class="kpi-label">Total Stock</div>
      <div class="kpi-value">{{ number_format($totalStock ?? 0) }}</div>
      <div class="kpi-sub">pcs</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📥</div></div>
      <div class="kpi-label">Menunggu Approve</div>
      <div class="kpi-value" style="color: #F59E0B">{{ $pending ?? 0 }}</div>
      <div class="kpi-sub">good issue</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Aktivitas WHF Terbaru</div></div>
    </div>
    <div class="timeline" id="whfTimeline">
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
            <div class="timeline-desc">Mulai kelola WHF Anda</div>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    setInterval(function() {
        location.reload();
    }, 300000);
});
</script>
@endpush