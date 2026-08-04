/**
 * ERP LOYAL MANAGEMENT SYSTEM
 * Main JavaScript Application
 * 
 * @version 1.0.0
 * @author Loyal Management
 * @copyright 2026 Loyal Management
 */

import './bootstrap';

// ============================================
// 1. GLOBAL CONFIGURATION
// ============================================
const APP = {
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
    baseUrl: document.querySelector('meta[name="base-url"]')?.content || '',
    user: null,
    role: null,
    isAuthenticated: document.querySelector('meta[name="user-authenticated"]')?.content === 'true',
};

// ============================================
// 2. TOAST NOTIFICATION SYSTEM
// ============================================
const Toast = {
    container: null,

    init() {
        this.container = document.getElementById('toastContainer');
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.id = 'toastContainer';
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        }
    },

    show(type, title, message) {
        const icons = {
            success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
            danger: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
            warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>'
        };

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div class="toast-icon">${icons[type] || icons.info}</div>
            <div class="toast-content">
                <strong>${this.escapeHtml(title)}</strong>
                <span>${this.escapeHtml(message)}</span>
            </div>
        `;

        this.container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideInRight .4s reverse';
            setTimeout(() => toast.remove(), 400);
        }, 3500);
    },

    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    success(title, message) {
        this.show('success', title, message);
    },

    danger(title, message) {
        this.show('danger', title, message);
    },

    info(title, message) {
        this.show('info', title, message);
    },

    warning(title, message) {
        this.show('warning', title, message);
    }
};

// ============================================
// 3. MODAL SYSTEM
// ============================================
const Modal = {
    open(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            const firstInput = modal.querySelector('input:not([readonly]), select, textarea');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        }
    },

    close(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
            const form = modal.querySelector('form');
            if (form) {
                Form.clearErrors(form.id);
            }
        }
    },

    closeAll() {
        document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            modal.classList.remove('active');
        });
        document.body.style.overflow = '';
    },

    closeOnOverlayClick(event, modalId) {
        if (event.target === event.currentTarget) {
            this.close(modalId);
        }
    }
};

// ============================================
// 4. THEME SYSTEM
// ============================================
const Theme = {
    get() {
        return document.documentElement.getAttribute('data-theme') || 'light';
    },

    set(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        const sw = document.getElementById('darkModeSwitch');
        if (sw) {
            if (theme === 'dark') {
                sw.classList.add('active');
            } else {
                sw.classList.remove('active');
            }
        }
    },

    toggle() {
        const current = this.get();
        const next = current === 'dark' ? 'light' : 'dark';
        this.set(next);
        Toast.info('Theme', `Mode ${next === 'dark' ? 'Gelap' : 'Terang'} diaktifkan`);
    },

    init() {
        const saved = localStorage.getItem('theme');
        if (saved) {
            this.set(saved);
        } else {
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                this.set('dark');
            }
        }
    }
};

// ============================================
// 5. NOTIFICATION SYSTEM
// ============================================
const Notification = {
    panel: null,
    list: null,
    badge: null,

    init() {
        this.panel = document.getElementById('notifPanel');
        this.list = document.getElementById('notifList');
        this.badge = document.querySelector('.notif-badge');
        this.loadUnreadCount();
    },

    loadUnreadCount() {
        if (!APP.isAuthenticated) return;
        
        fetch('/notifications/unread-count', {
            headers: {
                'X-CSRF-TOKEN': APP.csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (this.badge && data.count > 0) {
                this.badge.textContent = data.count > 9 ? '9+' : data.count;
                this.badge.style.display = 'block';
            } else if (this.badge) {
                this.badge.style.display = 'none';
            }
        })
        .catch(() => {});
    },

    toggle(event) {
        if (event) event.stopPropagation();
        if (!this.panel) return;
        
        if (this.panel.classList.contains('active')) {
            this.close();
        } else {
            this.open();
        }
    },

    open() {
        if (!this.panel) return;
        this.panel.classList.add('active');
        this.loadNotifications();
    },

    close() {
        if (!this.panel) return;
        this.panel.classList.remove('active');
    },

    loadNotifications() {
        if (!this.list) return;
        
        fetch('/notifications/recent', {
            headers: {
                'X-CSRF-TOKEN': APP.csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            this.renderNotifications(data);
        })
        .catch(() => {
            this.renderNotifications([]);
        });
    },

    renderNotifications(notifications) {
        if (!this.list) return;
        
        if (!notifications || notifications.length === 0) {
            this.list.innerHTML = `
                <div style="padding:20px;text-align:center;color:var(--text-soft);font-size:13px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="32" height="32" style="margin-bottom:8px;opacity:0.4;">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                    <br>Tidak ada notifikasi
                </div>
            `;
            return;
        }

        this.list.innerHTML = notifications.map(item => `
            <div class="notif-item ${item.is_read ? '' : 'unread'}" style="${item.is_read ? 'opacity:0.6;' : ''}">
                <div class="notif-icon" style="background:rgba(212,175,55,.1);color:var(--accent)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                        <path d="M12 2v4M12 22v-4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </div>
                <div class="notif-content">
                    <div class="notif-text"><strong>${this.escapeHtml(item.title)}</strong></div>
                    <div class="notif-text" style="font-size:11px;color:var(--text-soft)">${this.escapeHtml(item.message || '')}</div>
                    <div class="notif-time">${this.formatTime(item.created_at)}</div>
                </div>
            </div>
        `).join('');
    },

    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = Math.floor((now - date) / 1000);
        
        if (diff < 60) return 'Baru saja';
        if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
        if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
        if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';
        return date.toLocaleDateString('id-ID');
    },

    add(icon, title, message, time) {
        if (!this.list) return;

        const item = document.createElement('div');
        item.className = 'notif-item unread';
        item.innerHTML = `
            <div class="notif-icon" style="background:rgba(212,175,55,.1);color:var(--accent)">${icon}</div>
            <div class="notif-content">
                <div class="notif-text"><strong>${this.escapeHtml(title)}</strong></div>
                <div class="notif-text" style="font-size:11px;color:var(--text-soft)">${this.escapeHtml(message)}</div>
                <div class="notif-time">${time || 'Baru saja'}</div>
            </div>
        `;
        this.list.prepend(item);

        while (this.list.children.length > 20) {
            this.list.lastChild.remove();
        }

        if (this.badge) {
            const current = parseInt(this.badge.textContent) || 0;
            this.badge.textContent = current + 1 > 9 ? '9+' : current + 1;
            this.badge.style.display = 'block';
        }
    },

    markAllRead() {
        fetch('/notifications/mark-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': APP.csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(() => {
            document.querySelectorAll('.notif-item').forEach(item => {
                item.style.opacity = '0.5';
                item.classList.remove('unread');
            });
            if (this.badge) {
                this.badge.style.display = 'none';
            }
            Toast.success('Notifications', 'Semua notifikasi telah dibaca');
        })
        .catch(() => {
            Toast.danger('Error', 'Gagal menandai notifikasi');
        });
    }
};

// ============================================
// 6. TABLE UTILITIES
// ============================================
const Table = {
    filter(inputId, tableId) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const keyword = input.value.toLowerCase();
        const table = document.getElementById(tableId);
        if (!table) return;

        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            if (row.classList.contains('expand-row')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    },

    filterWithKode(inputId, tableId, kodeInputId) {
        const keyword = document.getElementById(inputId)?.value?.toLowerCase() || '';
        const kode = document.getElementById(kodeInputId)?.value?.toLowerCase() || '';
        const table = document.getElementById(tableId);
        if (!table) return;

        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            if (row.classList.contains('expand-row')) return;
            const text = row.textContent.toLowerCase();
            let show = true;
            if (keyword && !text.includes(keyword)) show = false;
            if (kode && !text.includes(kode)) show = false;
            row.style.display = show ? '' : 'none';
        });
    },

    sort(tableId, column, asc = true) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            const aVal = a.children[column]?.textContent?.trim() || '';
            const bVal = b.children[column]?.textContent?.trim() || '';
            return asc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
        });

        rows.forEach(row => tbody.appendChild(row));

        const headers = table.querySelectorAll('thead th');
        headers.forEach((th, idx) => {
            th.classList.remove('sort-asc', 'sort-desc');
            if (idx === column) {
                th.classList.add(asc ? 'sort-asc' : 'sort-desc');
            }
        });
    },

    paginate(tableId, page, perPage = 10) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const total = rows.length;
        const totalPages = Math.ceil(total / perPage);

        if (page < 1) page = 1;
        if (page > totalPages) page = totalPages;

        const start = (page - 1) * perPage;
        const end = start + perPage;

        rows.forEach((row, idx) => {
            row.style.display = (idx >= start && idx < end) ? '' : 'none';
        });

        return { page, totalPages, total };
    }
};

// ============================================
// 7. FORM UTILITIES
// ============================================
const Form = {
    reset(id) {
        const form = document.getElementById(id);
        if (form) {
            form.reset();
            this.clearErrors(id);
            form.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(el => {
                el.style.borderColor = '';
            });
        }
    },

    showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        if (!field) return;

        const existing = field.parentElement.querySelector('.form-error');
        if (existing) existing.remove();

        const error = document.createElement('div');
        error.className = 'form-error';
        error.style.cssText = 'color:var(--danger);font-size:11px;margin-top:4px;';
        error.textContent = message;
        field.parentElement.appendChild(error);
        field.style.borderColor = 'var(--danger)';
    },

    clearErrors(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.querySelectorAll('.form-error').forEach(el => el.remove());
        form.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(el => {
            el.style.borderColor = '';
        });
    },

    clearOtherInput(sourceId, targetId) {
        const val = parseInt(document.getElementById(sourceId)?.value) || 0;
        if (val > 0) {
            const target = document.getElementById(targetId);
            if (target) target.value = 0;
        }
    },

    serialize(formId) {
        const form = document.getElementById(formId);
        if (!form) return {};

        const formData = new FormData(form);
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });
        return data;
    },

    validateRequired(formId) {
        const form = document.getElementById(formId);
        if (!form) return true;

        const inputs = form.querySelectorAll('[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                this.showError(input.id, 'Field ini wajib diisi');
                isValid = false;
            }
        });

        return isValid;
    }
};

// ============================================
// 8. AJAX UTILITIES
// ============================================
const Api = {
    request(url, options = {}) {
        const defaultOptions = {
            headers: {
                'X-CSRF-TOKEN': APP.csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        };

        const config = { ...defaultOptions, ...options };

        return fetch(url, config)
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw err;
                    });
                }
                return response.json();
            })
            .catch(error => {
                console.error('API Error:', error);
                throw error;
            });
    },

    get(url) {
        return this.request(url, { method: 'GET' });
    },

    post(url, data) {
        return this.request(url, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    },

    put(url, data) {
        return this.request(url, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    },

    delete(url) {
        return this.request(url, { method: 'DELETE' });
    },

    upload(url, formData) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': APP.csrfToken,
                'Accept': 'application/json'
            },
            credentials: 'same-origin',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw err;
                });
            }
            return response.json();
        });
    }
};

// ============================================
// 9. ROLE SELECTION (LOGIN) - SATU DEKLARASI
// ============================================
function selectRole(role) {
    document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
    const selected = document.querySelector(`.role-option[data-role="${role}"]`);
    if (selected) {
        selected.classList.add('selected');
    }
    const roleInput = document.getElementById('selectedRole');
    if (roleInput) {
        roleInput.value = role;
    }
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) {
        loginBtn.disabled = false;
    }
}

// ============================================
// 10. NAVIGATION
// ============================================
function navigateTo(page, el) {
    if (el) {
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        el.classList.add('active');
    }
    window.location.href = '/' + page;
}

// ============================================
// 11. TOGGLE FUNCTIONS
// ============================================
function toggleTheme() {
    Theme.toggle();
}

function toggleNotif(event) {
    Notification.toggle(event);
}

function toggleFormula(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    if (!el) return;

    if (el.classList.contains('active')) {
        el.classList.remove('active');
        if (icon) icon.style.transform = 'rotate(0deg)';
    } else {
        el.classList.add('active');
        if (icon) icon.style.transform = 'rotate(180deg)';
    }
}

function toggleExpandRow(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    if (!el) return;

    if (el.style.display === 'none' || !el.style.display) {
        el.style.display = 'table-row';
        if (icon) icon.style.transform = 'rotate(180deg)';
    } else {
        el.style.display = 'none';
        if (icon) icon.style.transform = 'rotate(0deg)';
    }
}

// ============================================
// 12. DATE HEADER
// ============================================
function updateDateHeader() {
    const el = document.getElementById('headerDate');
    if (el) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        el.textContent = now.toLocaleDateString('id-ID', options);
    }
}

// ============================================
// 13. FILTER TABLE (Global)
// ============================================
function filterTable(input, tableId) {
    Table.filter(input, tableId);
}

// ============================================
// 14. SWITCH TABS
// ============================================
function switchTab(el, prefix, target) {
    document.querySelectorAll('.' + prefix).forEach(t => t.classList.remove('active'));
    document.querySelectorAll('#' + prefix.replace('tab', '') + ' .tab').forEach(t => t.classList.remove('active'));
    
    el.classList.add('active');
    const content = document.getElementById(target);
    if (content) {
        content.classList.add('active');
        content.style.display = 'block';
    }
}

// ============================================
// 15. SWITCH SETTINGS
// ============================================
function switchSettings(el, target) {
    document.querySelectorAll('.settings-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.settings-panel').forEach(p => p.style.display = 'none');
    const panel = document.getElementById(target);
    if (panel) {
        panel.style.display = 'block';
    }
}

// ============================================
// 16. TOAST WRAPPER (Global)
// ============================================
function showToast(type, title, msg) {
    Toast.show(type, title, msg);
}

// ============================================
// 17. MARK ALL NOTIFICATIONS READ
// ============================================
function markAllRead() {
    Notification.markAllRead();
}

// ============================================
// 18. CLEAR OTHER INPUT (Global)
// ============================================
function clearOtherInput(sourceId, targetId) {
    Form.clearOtherInput(sourceId, targetId);
}

// ============================================
// 19. CLOSE MODAL (Global)
// ============================================
function closeModal(modalId) {
    Modal.close(modalId);
}

function openModal(modalId) {
    Modal.open(modalId);
}

// ============================================
// 20. GET CURRENT DATE
// ============================================
function getCurrentDate() {
    const now = new Date();
    return now.toISOString().split('T')[0];
}

// ============================================
// 21. FORMAT NUMBER
// ============================================
function formatNumber(number) {
    if (number === undefined || number === null) return '0';
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// ============================================
// 22. PAGE INITIALIZATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    Theme.init();
    Toast.init();
    Notification.init();
    updateDateHeader();
    setInterval(updateDateHeader, 60000);

    document.addEventListener('click', function(e) {
        const panel = document.getElementById('notifPanel');
        if (panel && !panel.contains(e.target) && !e.target.closest('.icon-btn[title="Notifications"]')) {
            panel.classList.remove('active');
        }
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                const modalId = this.id;
                Modal.close(modalId);
            }
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            Modal.closeAll();
            Notification.close();
        }
    });

    const loginScreen = document.getElementById('loginScreen');
    if (loginScreen && APP.isAuthenticated) {
        loginScreen.classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && document.activeElement?.closest('.role-option')) {
            const role = document.activeElement.dataset.role;
            if (role) selectRole(role);
        }
    });

    console.log('ERP Loyal Management System initialized.');
});

// ============================================
// IMPORT EXCEL FUNCTIONS
// ============================================

/**
 * Open import modal with specific type
 * @param {string} type - Type of import (supplier, material, product, etc.)
 */
function openImportModal(type) {
    currentImportType = type;
    
    const titles = {
        'supplier': 'Import Supplier',
        'material': 'Import Material',
        'product': 'Import Produk',
        'line': 'Import Line Produksi',
        'customer': 'Import Customer',
        'material-incoming': 'Import Bahan Masuk',
        'finish-good': 'Import Finish Good',
        'return': 'Import Retur',
        'whf-outgoing': 'Import WHF Outgoing'
    };
    
    const titleEl = document.getElementById('importModalTitle');
    const typeEl = document.getElementById('importType');
    const fileEl = document.getElementById('importFile');
    const formEl = document.getElementById('importForm');
    
    if (titleEl) titleEl.textContent = titles[type] || 'Import Data';
    if (typeEl) typeEl.value = type;
    if (fileEl) fileEl.value = '';
    if (formEl) formEl.reset();
    
    // Show modal
    const modal = document.getElementById('importModal');
    if (modal) modal.classList.add('active');
}

/**
 * Close import modal
 */
function closeImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) modal.classList.remove('active');
}

/**
 * Submit import file
 */
function submitImport() {
    const fileInput = document.getElementById('importFile');
    const file = fileInput?.files[0];
    
    if (!file) {
        showToast('danger', 'Error', 'Pilih file terlebih dahulu');
        return;
    }

    // Validate file type
    const validTypes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel'
    ];
    if (!validTypes.includes(file.type) && !file.name.match(/\.(xlsx|xls)$/i)) {
        showToast('danger', 'Error', 'Format file harus .xlsx atau .xls');
        return;
    }

    // Validate file size (max 20MB)
    if (file.size > 20 * 1024 * 1024) {
        showToast('danger', 'Error', 'Ukuran file maksimal 20MB');
        return;
    }

    const type = document.getElementById('importType')?.value;
    
    const typeMap = {
        'supplier': '/masterdata/suppliers/import',
        'material': '/masterdata/materials/import',
        'material-edit': '/masterdata/materials/import',
        'product': '/masterdata/products/import',
        'line': '/masterdata/lines/import',
        'customer': '/masterdata/customers/import',
        'material-incoming': '/gudang/material-incoming/import',
        'finish-good': '/produksi/finish-goods/import',
        'return': '/produksi/returns/import',
        'whf-outgoing': '/whf/product-outgoing/import'
    };

    const url = typeMap[type];
    if (!url) {
        showToast('danger', 'Error', 'Tipe import tidak valid');
        return;
    }

    const formData = new FormData();
    formData.append('file', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

    showToast('info', 'Processing', 'Sedang memproses import...');

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast('success', 'Berhasil', result.message);
            if (result.data && result.data.errors && result.data.errors.length > 0) {
                console.warn('Import errors:', result.data.errors);
                // Show error details in console for debugging
            }
            closeImportModal();
            // Reload after 2 seconds to show new data
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast('danger', 'Error', result.message || 'Import gagal');
        }
    })
    .catch(error => {
        console.error('Import error:', error);
        showToast('danger', 'Error', 'Terjadi kesalahan: ' + (error.message || 'Unknown error'));
    });
}

/**
 * Download template for import
 */
function downloadTemplate() {
    const type = document.getElementById('importType')?.value;
    
    const typeMap = {
        'supplier': 'supplier_template.xlsx',
        'material': 'material_template.xlsx',
        'material-edit': 'material_template.xlsx',
        'product': 'product_template.xlsx',
        'line': 'line_template.xlsx',
        'customer': 'customer_template.xlsx',
        'material-incoming': 'material_incoming_template.xlsx',
        'finish-good': 'finish_good_template.xlsx',
        'return': 'return_template.xlsx',
        'whf-outgoing': 'whf_outgoing_template.xlsx'
    };
    
    const filename = typeMap[type] || 'template.xlsx';
    window.location.href = '/templates/download/' + filename;
}

// Variable to store current import type
let currentImportType = '';


// ============================================
// 23. EXPOSE GLOBALS
// ============================================
window.App = {
    Toast,
    Modal,
    Theme,
    Notification,
    Table,
    Form,
    Api,
    selectRole,
    navigateTo,
    toggleTheme,
    toggleNotif,
    toggleFormula,
    toggleExpandRow,
    filterTable,
    switchTab,
    switchSettings,
    showToast,
    markAllRead,
    clearOtherInput,
    closeModal,
    openModal,
    getCurrentDate,
    formatNumber,
    updateDateHeader
};

console.log('ERP Loyal Management System loaded.');