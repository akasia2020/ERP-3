@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="page" id="page-masterdata-settings">
  <div class="page-header">
    <div>
      <div class="page-title">Pengaturan Sistem</div>
      <div class="page-subtitle">Konfigurasi sistem ERP Loyal</div>
    </div>
  </div>

  <div class="settings-grid">
    <div class="settings-menu">
      <div class="settings-item active" onclick="switchSettings(this,'set-general')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
        General
      </div>
      <div class="settings-item" onclick="switchSettings(this,'set-stock')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        Stock Setting
      </div>
      <div class="settings-item" onclick="switchSettings(this,'set-fg')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3M9 20h6M12 4v16"/></svg>
        Finish Good
      </div>
      <div class="settings-item" onclick="switchSettings(this,'set-backup')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
        Backup
      </div>
    </div>

    <div class="settings-content">
      <!-- General Settings -->
      <div id="set-general" class="settings-panel">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;margin-bottom:4px">General Settings</h3>
        <p style="font-size:12px;color:var(--text-soft);margin-bottom:20px">Pengaturan umum sistem</p>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Nama Perusahaan</strong>
            <span>Nama yang akan ditampilkan di sistem</span>
          </div>
          <input type="text" class="form-input" style="max-width:300px" id="companyName" value="{{ $settings['company_name'] ?? 'Loyal Management' }}">
        </div>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Dark Mode</strong>
            <span>Toggle tema gelap/terang</span>
          </div>
          <div class="switch" onclick="toggleTheme()" id="darkModeSwitch"></div>
        </div>

        <div class="setting-row" style="border-bottom:none">
          <div class="setting-info">
            <strong>Simpan Pengaturan</strong>
            <span>Simpan semua perubahan pengaturan</span>
          </div>
          <button class="btn btn-gold" onclick="saveGeneralSettings()">💾 Simpan</button>
        </div>
      </div>

      <!-- Stock Settings -->
      <div id="set-stock" class="settings-panel" style="display:none">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;margin-bottom:4px">Stock Settings</h3>
        <p style="font-size:12px;color:var(--text-soft);margin-bottom:20px">Pengaturan stock dan alert</p>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Stock Minimum Global</strong>
            <span>Nilai minimum stock untuk semua produk</span>
          </div>
          <input type="number" class="form-input" style="max-width:150px" id="globalStockMin" value="{{ $settings['global_stock_min'] ?? 100 }}">
        </div>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Warna Alert Danger</strong>
            <span>Warna untuk stock habis</span>
          </div>
          <input type="color" class="form-input" style="width:80px;height:44px;padding:4px" id="alertDangerColor" value="{{ $settings['alert_danger_color'] ?? '#EF4444' }}">
        </div>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Warna Alert Warning</strong>
            <span>Warna untuk stock menipis</span>
          </div>
          <input type="color" class="form-input" style="width:80px;height:44px;padding:4px" id="alertWarningColor" value="{{ $settings['alert_warning_color'] ?? '#F59E0B' }}">
        </div>

        <div class="setting-row" style="border-bottom:none">
          <div class="setting-info">
            <strong>Warna Alert Info</strong>
            <span>Warna untuk stock aman</span>
          </div>
          <input type="color" class="form-input" style="width:80px;height:44px;padding:4px" id="alertInfoColor" value="{{ $settings['alert_info_color'] ?? '#3B82F6' }}">
        </div>

        <div style="margin-top:16px">
          <button class="btn btn-gold" onclick="saveStockSettings()">💾 Simpan Pengaturan Stock</button>
        </div>
      </div>

      <!-- Finish Good Settings -->
      <div id="set-fg" class="settings-panel" style="display:none">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;margin-bottom:4px">Finish Good Settings</h3>
        <p style="font-size:12px;color:var(--text-soft);margin-bottom:20px">Pengaturan nomor finish good</p>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Prefix Finish Good</strong>
            <span>Awalan nomor finish good</span>
          </div>
          <input type="text" class="form-input" style="max-width:200px" id="fgPrefix" value="{{ $settings['fg_prefix'] ?? 'FG-2026-' }}">
        </div>

        <div class="setting-row" style="border-bottom:none">
          <div class="setting-info">
            <strong>Nomor Akhir</strong>
            <span>Nomor terakhir finish good</span>
          </div>
          <input type="text" class="form-input" style="max-width:150px" id="fgLastNo" value="{{ $settings['fg_last_no'] ?? '003' }}">
        </div>

        <div style="margin-top:16px">
          <button class="btn btn-gold" onclick="saveFGSettings()">💾 Simpan Pengaturan FG</button>
        </div>
      </div>

      <!-- Backup Settings -->
      <div id="set-backup" class="settings-panel" style="display:none">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;margin-bottom:4px">Backup Database</h3>
        <p style="font-size:12px;color:var(--text-soft);margin-bottom:20px">Manajemen backup database</p>

        <div class="setting-row">
          <div class="setting-info">
            <strong>Backup Otomatis</strong>
            <span>Jadwal backup otomatis setiap hari</span>
          </div>
          <span class="badge badge-success">Aktif</span>
        </div>

        <div class="setting-row" style="border-bottom:none">
          <div class="setting-info">
            <strong>Backup Manual</strong>
            <span>Buat backup manual sekarang</span>
          </div>
          <button class="btn btn-gold" onclick="createBackup()">💾 Backup Sekarang</button>
        </div>

        <div style="margin-top:16px">
          <div class="table-wrapper">
            <table class="table" id="backupListTable">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama File</th>
                  <th>Ukuran</th>
                  <th>Tanggal</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="backupListBody">
                <tr><td colspan="5" style="text-align:center;color:var(--text-soft)">Belum ada backup</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function switchSettings(el, target) {
    document.querySelectorAll('.settings-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.settings-panel').forEach(p => p.style.display = 'none');
    document.getElementById(target).style.display = 'block';
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    const sw = document.getElementById('darkModeSwitch');
    if (sw) sw.classList.toggle('active');
    showToast('info', 'Theme', `Mode ${next} diaktifkan`);
}

function saveGeneralSettings() {
    const data = {
        company_name: document.getElementById('companyName').value
    };
    
    fetch('/masterdata/settings/update', {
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
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function saveStockSettings() {
    const data = {
        global_stock_min: document.getElementById('globalStockMin').value,
        alert_danger_color: document.getElementById('alertDangerColor').value,
        alert_warning_color: document.getElementById('alertWarningColor').value,
        alert_info_color: document.getElementById('alertInfoColor').value
    };
    
    fetch('/masterdata/settings/update', {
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
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function saveFGSettings() {
    const data = {
        fg_prefix: document.getElementById('fgPrefix').value,
        fg_last_no: document.getElementById('fgLastNo').value
    };
    
    fetch('/masterdata/settings/update', {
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
        } else {
            showToast('danger', 'Error', result.message);
        }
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
            loadBackupList();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

function loadBackupList() {
    fetch('/system/backup/list')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('backupListBody');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--text-soft)">Belum ada backup</td></tr>';
                return;
            }
            tbody.innerHTML = data.map((item, i) => `
                <tr>
                    <td>${i+1}</td>
                    <td><strong>${item.filename}</strong></td>
                    <td>${(item.size / 1024).toFixed(2)} KB</td>
                    <td>${new Date(item.created_at * 1000).toLocaleString('id-ID')}</td>
                    <td>
                        <button class="btn btn-ghost btn-sm" onclick="downloadBackup('${item.filename}')">⬇️</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteBackup('${item.filename}')">🗑️</button>
                    </td>
                </tr>
            `).join('');
        });
}

function downloadBackup(filename) {
    window.location.href = '/system/backup/download/' + encodeURIComponent(filename);
}

function deleteBackup(filename) {
    if (!confirm('Hapus backup ini?')) return;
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
            showToast('success', 'Berhasil', result.message);
            loadBackupList();
        } else {
            showToast('danger', 'Error', result.message);
        }
    });
}

// Load dark mode state
document.addEventListener('DOMContentLoaded', function() {
    const theme = document.documentElement.getAttribute('data-theme');
    const sw = document.getElementById('darkModeSwitch');
    if (theme === 'dark' && sw) sw.classList.add('active');
    loadBackupList();
});
</script>
@endpush