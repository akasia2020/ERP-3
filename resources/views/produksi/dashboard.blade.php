@extends('layouts.app')

@section('title', 'Dashboard - Plan Produksi')

@section('content')
<div class="page" id="page-dashboard-produksi">
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard Plan Produksi</div>
      <div class="page-subtitle">Pusat Manufacturing & Line Produksi</div>
    </div>
  </div>

  <div class="division-hero">
    <div class="division-hero-content">
      <div>
        <h2>Selamat Datang, Manager Produksi</h2>
        <p>Anda menerima planning produksi, membagi pekerjaan ke Line Produksi, memantau progress, dan mengirimkan hasil ke WHF.</p>
      </div>
      <div class="division-hero-stats">
        <div class="division-stat">
          <div class="division-stat-value">{{ $planningIn ?? 0 }}</div>
          <div class="division-stat-label">Planning Masuk</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" style="color: #F59E0B">{{ $running ?? 0 }}</div>
          <div class="division-stat-label">Berjalan</div>
        </div>
        <div class="division-stat">
          <div class="division-stat-value" style="color: #22C55E">{{ $done ?? 0 }}</div>
          <div class="division-stat-label">Selesai</div>
        </div>
      </div>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">📥</div></div>
      <div class="kpi-label">Planning Masuk</div>
      <div class="kpi-value">{{ $planningIn ?? 0 }}</div>
      <div class="kpi-sub">menunggu</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">⚡</div></div>
      <div class="kpi-label">Berjalan</div>
      <div class="kpi-value" style="color: #F59E0B">{{ $running ?? 0 }}</div>
      <div class="kpi-sub">aktif</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-top"><div class="kpi-icon">✅</div></div>
      <div class="kpi-label">Selesai</div>
      <div class="kpi-value" style="color: #22C55E">{{ $done ?? 0 }}</div>
      <div class="kpi-sub">bulan ini</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Aktivitas Produksi Terbaru</div></div>
    </div>
    <div class="timeline" id="prTimeline">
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
            <div class="timeline-desc">Mulai proses produksi Anda</div>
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