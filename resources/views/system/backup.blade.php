@extends('layouts.app')

@section('title', 'Backup Database')

@section('content')
<div class="page" id="page-system-backup">
  <div class="page-header">
    <div>
      <div class="page-title">Backup Database</div>
      <div class="page-subtitle">Manajemen backup database sistem</div>
    </div>
    <div class="page-actions">
      <button class="btn btn-gold" onclick="createBackup()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
        Backup Sekarang
      </button>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Backup</div>
        <div class="card-subtitle">File backup database yang tersedia</div>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table" id="backupTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama File</th>
            <th>Ukuran</th>
            <th>Tanggal</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="backupBody">
          <tr><td colspan="5" style="text-align:center;padding:20px;color:var(--text-soft)">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function loadBackups() {
    fetch('/system/backup/list')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('backupBody');
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map((item, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td><strong>${item.filename}</strong></td>
                        <td>${(item.size / 1024).toFixed(2)} KB</td>
                        <td>${new Date(item.created_at * 1000).toLocaleString('id-ID')}</td>
                        <td>
                            <button class="btn btn-ghost btn-sm" onclick="downloadBackup('${item.filename}')">⬇️</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteBackup('${item.filename}')">🗑️</button>
                            <button class="btn btn-warning btn-sm" onclick="restoreBackup('${item.filename}')">🔄</button>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:20px;color:var(--text-soft)">Belum ada backup</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading backups:', error);
            document.getElementById('backupBody').innerHTML = '<tr><td colspan="5" style="text-align:center;padding:20px;color:var(--text-soft)">Error loading data</td></tr>';
        });
}

function createBackup() {
    fetch('/system/backup/create', {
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
            showToast('success', 'Backup', result.message);
            loadBackups();
        } else {
            showToast('danger', 'Error', result.message);
        }
    })
    .catch(error => {
        showToast('danger', 'Error', 'Gagal membuat backup');
    });
}

function downloadBackup(filename) {
    window.location.href = '/system/backup/download/' + encodeURIComponent(filename);
}

function deleteBackup(filename) {
    if (!confirm('Hapus backup ' + filename + '?')) return;
    fetch('/system/backup/' + encodeURIComponent(filename), {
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
            showToast('success', 'Deleted', result.message);
            loadBackups();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function restoreBackup(filename) {
    if (!confirm('Restore backup ' + filename + '? Proses ini akan mengganti seluruh database.')) return;
    fetch('/system/backup/restore', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ filename: filename })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Restore', result.message);
            loadBackups();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

document.addEventListener('DOMContentLoaded', loadBackups);
</script>
@endpush