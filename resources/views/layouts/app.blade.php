<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ auth()->check() ? 'true' : 'false' }}">
    <title>@yield('title', 'ERP Loyal Management')</title>

    {{-- External Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Vite Assets (optional) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>

    <!-- ============================================
    LOGIN SCREEN
    ============================================ -->
    <div class="login-screen {{ auth()->check() ? 'hidden' : '' }}" id="loginScreen">
        <div class="login-bg-pattern"></div>
        <div class="login-card">
            <div class="login-logo">
                <img src="https://loyal.co.id/wp-content/uploads/2021/08/loyal_fav_ico.png" alt="Loyal Logo" onerror="this.style.display='none'"/>
            </div>
            <div class="login-title">LOYAL MANAGEMENT</div>
            <div class="login-subtitle">Produksi V.02 • Enterprise Edition</div>

            @if ($errors->any())
                <div class="login-error" id="loginError">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf
                <label class="login-label">Pilih Divisi / Role Anda</label>
                <div class="role-grid" id="roleGrid">
                    <div class="role-option" data-role="masterdata" onclick="selectRole('masterdata')" tabindex="0" role="button">
                        <div class="role-option-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3M9 20h6M12 4v16"/></svg></div>
                        <div class="role-option-title">Master Data</div>
                        <div class="role-option-desc">Data Pusat</div>
                    </div>
                    <div class="role-option" data-role="gudang" onclick="selectRole('gudang')" tabindex="0" role="button">
                        <div class="role-option-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
                        <div class="role-option-title">Divisi Gudang</div>
                        <div class="role-option-desc">Material & Plan</div>
                    </div>
                    <div class="role-option" data-role="produksi" onclick="selectRole('produksi')" tabindex="0" role="button">
                        <div class="role-option-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h20M5 20V8l7-4 7 4v12"/></svg></div>
                        <div class="role-option-title">Plan Produksi</div>
                        <div class="role-option-desc">Manufacturing</div>
                    </div>
                    <div class="role-option" data-role="whf" onclick="selectRole('whf')" tabindex="0" role="button">
                        <div class="role-option-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg></div>
                        <div class="role-option-title">Divisi WHF</div>
                        <div class="role-option-desc">Finished Goods</div>
                    </div>
                </div>

                <input type="hidden" name="role" id="selectedRole" value="{{ old('role') }}">

                <label class="login-label">Username</label>
                <input type="text" class="login-input" name="username" id="loginUsername" placeholder="nama.pengguna" value="{{ old('username', 'admin') }}" required autofocus/>

                <label class="login-label">Password</label>
                <input type="password" class="login-input" name="password" id="loginPassword" placeholder="••••••••" required/>

                <button type="submit" class="login-btn" id="loginBtn" disabled>
                    Masuk ke Sistem
                </button>

                <div class="login-footer">© 2026 Loyal Management • Secure Access</div>
            </form>
        </div>
    </div>

    <!-- ============================================
    MAIN LAYOUT (Hanya untuk user yang sudah login)
    ============================================ -->
    @auth

    <!-- HEADER -->
    <header class="header">
        <div class="header-logo">
            <img src="https://loyal.co.id/wp-content/uploads/2021/08/loyal_fav_ico.png" alt="Logo" class="logo-img" onerror="this.style.display='none'"/>
            <div class="logo-text">
                <strong>LOYAL MANAGEMENT</strong>
                <span>Produksi V.02</span>
            </div>
        </div>
        <div class="header-actions">
            <div class="date-display" id="headerDate"></div>
            <button class="icon-btn" title="Notifications" onclick="toggleNotif(event)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <span class="notif-badge"></span>
            </button>
            <button class="icon-btn" id="themeToggle" title="Dark Mode" onclick="toggleTheme()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
            <div class="user-profile">
                <div class="user-avatar" id="userAvatar">{{ substr(auth()->user()->name ?? 'U', 0, 2) }}</div>
                <div class="user-info">
                    <strong id="userName">{{ auth()->user()->name ?? 'User' }}</strong>
                    <span id="userRole">{{ auth()->user()->role->display_name ?? 'Role' }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="nav">
        <ul class="nav-menu" id="navMenu">
            @php
                $role = auth()->user()->role->name ?? '';
                $currentPage = request()->route()->getName() ?? '';
                $menus = [
                    'masterdata' => [
                        ['id' => 'dashboard-masterdata', 'label' => 'Dashboard', 'icon' => 'rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
                        ['id' => 'masterdata', 'label' => 'Master Data', 'icon' => 'path d="M4 7V4h16v3M9 20h6M12 4v16"'],
                        ['id' => 'laporan', 'label' => 'Laporan', 'icon' => 'path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>'],
                        ['id' => 'settings', 'label' => 'Settings', 'icon' => 'circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>']
                    ],
                    'gudang' => [
                        ['id' => 'dashboard-gudang', 'label' => 'Dashboard', 'icon' => 'rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
                        ['id' => 'gudang', 'label' => 'Gudang', 'icon' => 'path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'],
                        ['id' => 'laporan', 'label' => 'Laporan', 'icon' => 'path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>']
                    ],
                    'produksi' => [
                        ['id' => 'dashboard-produksi', 'label' => 'Dashboard', 'icon' => 'rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
                        ['id' => 'produksi', 'label' => 'Produksi', 'icon' => 'path d="M2 20h20M5 20V8l7-4 7 4v12"/><path d="M9 12h6"/>'],
                        ['id' => 'laporan', 'label' => 'Laporan', 'icon' => 'path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>']
                    ],
                    'whf' => [
                        ['id' => 'dashboard-whf', 'label' => 'Dashboard', 'icon' => 'rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
                        ['id' => 'whf', 'label' => 'WHF', 'icon' => 'rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>'],
                        ['id' => 'laporan', 'label' => 'Laporan', 'icon' => 'path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>']
                    ]
                ];
                $currentMenus = $menus[$role] ?? [];
            @endphp
            @foreach($currentMenus as $menu)
                <li class="nav-item {{ Str::contains($currentPage, $menu['id']) ? 'active' : '' }}" data-page="{{ $menu['id'] }}" onclick="navigateTo('{{ $menu['id'] }}', this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $menu['icon'] !!}</svg>
                    {{ $menu['label'] }}
                </li>
            @endforeach
        </ul>
        <div class="nav-role" id="navRoleBadge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1z"/></svg>
            <span id="navRoleText">{{ strtoupper(auth()->user()->role->display_name ?? '') }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main">
        @yield('content')
    </main>

    <!-- TOAST CONTAINER -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- NOTIFICATION PANEL -->
    <div class="notif-panel" id="notifPanel">
        <div class="notif-header">
            <div class="notif-title">Notifications</div>
            <button class="btn btn-ghost" style="padding:6px 10px;font-size:11px" onclick="markAllRead()">Mark all read</button>
        </div>
        <div class="notif-list" id="notifList">
            @foreach(auth()->user()->notifications->sortByDesc('created_at')->take(10) as $notif)
                <div class="notif-item">
                    <div class="notif-icon" style="background:rgba(212,175,55,.1);color:var(--accent)">📢</div>
                    <div class="notif-content">
                        <div class="notif-text">{{ $notif->title }}</div>
                        <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @endauth

    <!-- ============================================
    JAVASCRIPT
    ============================================ -->
    <script>
        // ============================================
        // ROLE SELECTION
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
            const errorDiv = document.getElementById('loginError');
            if (errorDiv) {
                errorDiv.innerHTML = '';
                errorDiv.style.display = 'none';
            }
        }

        // ============================================
        // NAVIGATION
        // ============================================
        function navigateTo(page, el) {
            if (el) {
                document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
                el.classList.add('active');
            }
            window.location.href = '/' + page;
        }

        // ============================================
        // THEME
        // ============================================
        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            showToast('info', 'Theme', 'Mode ' + next + ' diaktifkan');
        }

        // Load saved theme
        (function() {
            const saved = localStorage.getItem('theme');
            if (saved) {
                document.documentElement.setAttribute('data-theme', saved);
            }
        })();

        // ============================================
        // NOTIFICATIONS
        // ============================================
        function toggleNotif(e) {
            if (e) e.stopPropagation();
            const panel = document.getElementById('notifPanel');
            if (panel) {
                panel.classList.toggle('active');
            }
        }

        function markAllRead() {
            fetch('{{ route("notifications.mark-read") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(() => {
                document.querySelectorAll('.notif-item').forEach(item => {
                    item.style.opacity = '0.5';
                });
                showToast('success', 'Notifications', 'Semua notifikasi telah dibaca');
            })
            .catch(() => {
                showToast('danger', 'Error', 'Gagal menandai notifikasi');
            });
        }

        document.addEventListener('click', function(e) {
            const panel = document.getElementById('notifPanel');
            if (panel && !panel.contains(e.target) && !e.target.closest('.icon-btn[title="Notifications"]')) {
                panel.classList.remove('active');
            }
        });

        // ============================================
        // TOAST
        // ============================================
        function showToast(type, title, msg) {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const icons = {
                success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                danger: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
                info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
                warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>'
            };

            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            toast.innerHTML =
                '<div class="toast-icon">' + (icons[type] || icons.info) + '</div>' +
                '<div class="toast-content">' +
                    '<strong>' + title + '</strong>' +
                    '<span>' + msg + '</span>' +
                '</div>';
            container.appendChild(toast);

            setTimeout(function() {
                toast.style.animation = 'slideInRight .4s reverse';
                setTimeout(function() { toast.remove(); }, 400);
            }, 3500);
        }

        // ============================================
        // DATE HEADER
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
        // AUTO-HIDE LOGIN SCREEN
        // ============================================
        @auth
        document.addEventListener('DOMContentLoaded', function() {
            const loginScreen = document.getElementById('loginScreen');
            if (loginScreen) {
                loginScreen.classList.add('hidden');
            }
        });
        @endauth

        // ============================================
        // HANDLE LOGIN FORM VALIDATION
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            updateDateHeader();
            setInterval(updateDateHeader, 60000);

            @auth
            const loginScreen = document.getElementById('loginScreen');
            if (loginScreen) {
                loginScreen.classList.add('hidden');
            }
            @endauth

            const oldRole = '{{ old('role') }}';
            if (oldRole) {
                selectRole(oldRole);
            }

            // Handle login form submission
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    const role = document.getElementById('selectedRole')?.value;
                    const username = document.getElementById('loginUsername')?.value?.trim();
                    const password = document.getElementById('loginPassword')?.value?.trim();

                    let errorDiv = document.getElementById('loginError');
                    if (errorDiv) {
                        errorDiv.innerHTML = '';
                        errorDiv.style.display = 'none';
                    }

                    if (!role) {
                        e.preventDefault();
                        showLoginError('Silakan pilih divisi terlebih dahulu');
                        return false;
                    }

                    if (!username) {
                        e.preventDefault();
                        showLoginError('Username wajib diisi');
                        return false;
                    }

                    if (!password) {
                        e.preventDefault();
                        showLoginError('Password wajib diisi');
                        return false;
                    }

                    return true;
                });
            }

            // Enter key on username -> move to password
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

            // Enter key on password -> submit form
            const passwordField = document.getElementById('loginPassword');
            if (passwordField) {
                passwordField.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const form = document.getElementById('loginForm');
                        if (form) {
                            const submitEvent = new Event('submit', { cancelable: true });
                            form.dispatchEvent(submitEvent);
                            if (!submitEvent.defaultPrevented) {
                                form.submit();
                            }
                        }
                    }
                });
            }

            // Enter/Space key on role options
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

            // Escape key to close modals
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.modal-overlay.active').forEach(function(m) {
                        m.classList.remove('active');
                    });
                    const notifPanel = document.getElementById('notifPanel');
                    if (notifPanel) {
                        notifPanel.classList.remove('active');
                    }
                }
            });
        });

        // ============================================
        // SHOW LOGIN ERROR
        // ============================================
        function showLoginError(message) {
            let errorDiv = document.getElementById('loginError');
            if (!errorDiv) {
                const form = document.getElementById('loginForm');
                if (form) {
                    errorDiv = document.createElement('div');
                    errorDiv.id = 'loginError';
                    errorDiv.className = 'login-error';
                    form.prepend(errorDiv);
                }
            }
            if (errorDiv) {
                errorDiv.innerHTML = message;
                errorDiv.style.display = 'block';
            }
        }

        // ============================================
        // TOAST FROM SERVER SIDE
        // ============================================
        @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            showToast('success', 'Success', '{{ session('success') }}');
        });
        @endif

        @if(session('error'))
        document.addEventListener('DOMContentLoaded', function() {
            showToast('danger', 'Error', '{{ session('error') }}');
        });
        @endif

        @if(session('warning'))
        document.addEventListener('DOMContentLoaded', function() {
            showToast('warning', 'Warning', '{{ session('warning') }}');
        });
        @endif

        @if(session('info'))
        document.addEventListener('DOMContentLoaded', function() {
            showToast('info', 'Info', '{{ session('info') }}');
        });
        @endif

        // ============================================
        // EXPOSE GLOBALS
        // ============================================
        window.selectRole = selectRole;
        window.navigateTo = navigateTo;
        window.toggleTheme = toggleTheme;
        window.toggleNotif = toggleNotif;
        window.markAllRead = markAllRead;
        window.showToast = showToast;
        window.updateDateHeader = updateDateHeader;
        window.showLoginError = showLoginError;
    </script>

    @stack('scripts')
</body>
</html>