/**
 * ERP LOYAL MANAGEMENT SYSTEM
 * Main JavaScript Application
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
                <strong>${title}</strong>
                <span>${message}</span>
            </div>
        `;

        this.container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideInRight .4s reverse';
            setTimeout(() => toast.remove(), 400);
        }, 3500);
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
        }
    },

    close(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    },

    closeAll() {
        document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            modal.classList.remove('active');
        });
        document.body.style.overflow = '';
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
        }
    }
};

// ============================================
// 5. NOTIFICATION SYSTEM
// ============================================
const Notification = {
    panel: null,
    list: null,

    init() {
        this.panel = document.getElementById('notifPanel');
        this.list = document.getElementById('notifList');
    },

    toggle(event) {
        if (event) event.stopPropagation();
        if (this.panel) {
            this.panel.classList.toggle('active');
        }
    },

    close() {
        if (this.panel) {
            this.panel.classList.remove('active');
        }
    },

    add(icon, title, message, time) {
        if (!this.list) return;

        const item = document.createElement('div');
        item.className = 'notif-item';
        item.innerHTML = `
            <div class="notif-icon" style="background:rgba(212,175,55,.1);color:var(--accent)">${icon}</div>
            <div class="notif-content">
                <div class="notif-text">${title}</div>
                <div class="notif-text" style="font-size:11px;color:var(--text-soft)">${message}</div>
                <div class="notif-time">${time || 'Baru saja'}</div>
            </div>
        `;
        this.list.prepend(item);

        // Limit to 20 notifications
        while (this.list.children.length > 20) {
            this.list.lastChild.remove();
        }
    },

    markAllRead() {
        fetch('/notifications/mark-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(() => {
            document.querySelectorAll('.notif-item').forEach(item => {
                item.style.opacity = '0.5';
            });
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
            // Skip expand rows
            if (row.classList.contains('expand-row')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    },

    sort(tableId, column, asc = true) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            const aVal = a.children[column]?.textContent || '';
            const bVal = b.children[column]?.textContent || '';
            return asc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
        });

        rows.forEach(row => tbody.appendChild(row));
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
            form.querySelectorAll('.form-error').forEach(el => el.remove());
        }
    },

    showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        if (!field) return;

        // Remove existing error
        const existing = field.parentElement.querySelector('.form-error');
        if (existing) existing.remove();

        // Add error message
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

    serialize(formId) {
        const form = document.getElementById(formId);
        if (!form) return {};

        const formData = new FormData(form);
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });
        return data;
    }
};

// ============================================
// 8. AJAX UTILITIES
// ============================================
const Api = {
    request(url, options = {}) {
        const defaultOptions = {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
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
    }
};

// ============================================
// 9. ROLE SELECTION (LOGIN)
// ============================================
function selectRole(role) {
    document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
    const selected = document.querySelector(`.role-option[data-role="${role}"]`);
    if (selected) {
        selected.classList.add('selected');
    }
    document.getElementById('selectedRole').value = role;
    document.getElementById('loginBtn').disabled = false;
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
    // Remove active from all tabs in this group
    document.querySelectorAll('.' + prefix).forEach(t => t.classList.remove('active'));
    // Remove active from all tab contents in this group
    document.querySelectorAll('#' + prefix.replace('tab', '') + ' .tab').forEach(t => t.classList.remove('active'));
    
    el.classList.add('active');
    document.getElementById(target).classList.add('active');
}

// ============================================
// 15. SWITCH SETTINGS
// ============================================
function switchSettings(el, target) {
    document.querySelectorAll('.settings-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.settings-panel').forEach(p => p.style.display = 'none');
    document.getElementById(target).style.display = 'block';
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
// 18. PAGE INITIALIZATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize theme
    Theme.init();

    // Initialize toast
    Toast.init();

    // Initialize notification
    Notification.init();

    // Update date header
    updateDateHeader();
    setInterval(updateDateHeader, 60000);

    // Close notification panel when clicking outside
    document.addEventListener('click', function(e) {
        const panel = document.getElementById('notifPanel');
        if (panel && !panel.contains(e.target) && !e.target.closest('.icon-btn[title="Notifications"]')) {
            panel.classList.remove('active');
        }
    });

    // Close modals when clicking overlay
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Escape to close modals
        if (e.key === 'Escape') {
            Modal.closeAll();
            Notification.close();
        }
    });

    // Auto-hide login screen if user is logged in
    const loginScreen = document.getElementById('loginScreen');
    if (loginScreen && document.querySelector('meta[name="user-authenticated"]')?.content === 'true') {
        loginScreen.classList.add('hidden');
    }

    console.log('ERP Loyal Management System initialized.');
});

// ============================================
// 19. EXPOSE GLOBALS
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
    filterTable,
    switchTab,
    switchSettings,
    showToast,
    markAllRead,
    updateDateHeader
};

console.log('ERP Loyal Management System loaded.');

// ============================================
// LOGIN HANDLING
// ============================================

// Fungsi untuk menangani submit login (ENTER atau klik)
function handleLoginSubmit(event) {
    // Validasi sebelum submit
    const role = document.getElementById('selectedRole')?.value;
    const username = document.getElementById('loginUsername')?.value?.trim();
    const password = document.getElementById('loginPassword')?.value?.trim();
    
    // Hapus error sebelumnya
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.innerHTML = '';
        errorDiv.style.display = 'none';
    }
    
    // Validasi role
    if (!role) {
        showLoginError('Silakan pilih divisi terlebih dahulu');
        event.preventDefault();
        return false;
    }
    
    // Validasi username
    if (!username) {
        showLoginError('Username wajib diisi');
        event.preventDefault();
        return false;
    }
    
    // Validasi password
    if (!password) {
        showLoginError('Password wajib diisi');
        event.preventDefault();
        return false;
    }
    
    // Validasi username minimal 3 karakter
    if (username.length < 3) {
        showLoginError('Username minimal 3 karakter');
        event.preventDefault();
        return false;
    }
    
    // Validasi password minimal 3 karakter
    if (password.length < 3) {
        showLoginError('Password minimal 3 karakter');
        event.preventDefault();
        return false;
    }
    
    // Semua validasi lolos
    return true;
}

// Fungsi untuk menampilkan error login
function showLoginError(message) {
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.innerHTML = message;
        errorDiv.style.display = 'block';
    } else {
        // Buat error div jika tidak ada
        const form = document.getElementById('loginForm');
        if (form) {
            const newError = document.createElement('div');
            newError.id = 'loginError';
            newError.className = 'login-error';
            newError.textContent = message;
            form.prepend(newError);
        }
    }
}

// ============================================
// ROLE SELECTION
// ============================================
function selectRole(role) {
    // Update UI
    document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
    const selected = document.querySelector(`.role-option[data-role="${role}"]`);
    if (selected) {
        selected.classList.add('selected');
    }
    
    // Update hidden input
    const roleInput = document.getElementById('selectedRole');
    if (roleInput) {
        roleInput.value = role;
    }
    
    // Enable login button
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) {
        loginBtn.disabled = false;
    }
    
    // Hapus error
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.innerHTML = '';
        errorDiv.style.display = 'none';
    }
}

// ============================================
// LOGIN FORM - ENTER KEY HANDLING
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Handle ENTER key on username field
    const usernameField = document.getElementById('loginUsername');
    if (usernameField) {
        usernameField.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const passwordField = document.getElementById('loginPassword');
                if (passwordField) {
                    passwordField.focus();
                }
            }
        });
    }
    
    // Handle ENTER key on password field
    const passwordField = document.getElementById('loginPassword');
    if (passwordField) {
        passwordField.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const form = document.getElementById('loginForm');
                if (form) {
                    // Trigger submit
                    form.submit();
                }
            }
        });
    }
    
    // Handle ENTER key on role options
    document.querySelectorAll('.role-option').forEach(option => {
        option.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const role = this.dataset.role;
                if (role) {
                    selectRole(role);
                }
            }
        });
    });
});

// ============================================
// UPDATE LOGIN BUTTON STATE
// ============================================
// Cek jika ada role yang sudah dipilih dari server (old value)
document.addEventListener('DOMContentLoaded', function() {
    const oldRole = document.querySelector('input[name="role"]')?.value;
    if (oldRole) {
        selectRole(oldRole);
    }
});