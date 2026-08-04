@extends('layouts.app')

@section('title', 'Dashboard - Divisi Gudang')

@section('content')
<div class="page" id="page-dashboard-gudang">
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard Divisi Gudang</div>
      <div class="page-subtitle">Pusat Material & Planning Produksi</div>
    </div>
  </div>

  <div class="division-hero">
    <div class="division-hero-content">
      <div>
        <h2>Selamat Datang, Manager Gudang</h2>
        <p>Anda mengelola bahan baku, menyusun formula produk, dan membuat permintaan produksi.</p>
      </div>
      <div class="division-hero-stats">
        <div class="division-stat">
          <div class="division-stat-value">{{ $totalMaterial ?? 0 }}</div>
          <div class="division-stat-label">Total Material</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" style="color: #EF4444">{{ $lowStock ?? 0 }}</div>
          <div class="division-stat-label">Stock Menipis</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" style="color: #F59E0B">{{ $planningActive ?? 0 }}</div>
          <div class="division-stat-label">Planning</div>
        </div>
      </div>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📦</div></div>
      <div class="kpi-label">Total Material</div>
      <div class="kpi-value">{{ $totalMaterial ?? 0 }}</div>
      <div class="kpi-sub">item</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">⚠️</div></div>
      <div class="kpi-label">Stock Menipis</div>
      <div class="kpi-value" style="color: #EF4444">{{ $lowStock ?? 0 }}</div>
      <div class="kpi-sub">perlu restock</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📋</div></div>
      <div class="kpi-label">Planning Aktif</div>
      <div class="kpi-value" style="color: #F59E0B">{{ $planningActive ?? 0 }}</div>
      <div class="kpi-sub">belum selesai</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Aktivitas Divisi Gudang Terbaru</div></div>
    </div>
    <div class="timeline" id="gdTimeline">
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
            <div class="timeline-desc">Mulai kelola gudang Anda</div>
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