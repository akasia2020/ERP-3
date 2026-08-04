<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - ERP Loyal Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           LOGIN PAGE - FULL CSS DARI PROTOTYPE
           ============================================ */
        :root{
          --primary:#0B1F3A;--secondary:#173A6A;--accent:#D4AF37;--accent-soft:#E8C766;
          --success:#22C55E;--danger:#EF4444;--warning:#F59E0B;--info:#3B82F6;
          --bg:#F5F7FA;--card:#FFFFFF;--text:#0B1F3A;--text-soft:#64748B;--border:#E2E8F0;
          --shadow:0 10px 40px rgba(11,31,58,.08);--shadow-lg:0 20px 60px rgba(11,31,58,.12);
          --gradient:linear-gradient(135deg,#0B1F3A 0%,#173A6A 100%);
          --gradient-gold:linear-gradient(135deg,#D4AF37 0%,#E8C766 100%);
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#0B1F3A;min-height:100vh;display:flex;align-items:center;justify-content:center}
        .login-screen{position:fixed;inset:0;z-index:9999;background:linear-gradient(135deg,#0B1F3A 0%,#173A6A 50%,#0B1F3A 100%);display:flex;align-items:center;justify-content:center}
        .login-bg-pattern{position:absolute;inset:0;opacity:.08;background-image:radial-gradient(circle at 20% 50%,#D4AF37 0%,transparent 50%),radial-gradient(circle at 80% 80%,#D4AF37 0%,transparent 50%)}
        .login-card{background:rgba(255,255,255,.08);backdrop-filter:blur(30px);-webkit-backdrop-filter:blur(30px);border:1px solid rgba(212,175,55,.2);border-radius:24px;padding:45px;width:480px;box-shadow:0 30px 80px rgba(0,0,0,.4);position:relative;z-index:1;animation:slideUp .8s cubic-bezier(.16,1,.3,1)}
        @keyframes slideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
        .login-logo{display:flex;align-items:center;justify-content:center;margin-bottom:20px}
        .login-logo img{width:80px;height:80px;object-fit:contain;background:#fff;border-radius:20px;padding:10px;box-shadow:0 10px 30px rgba(0,0,0,.3)}
        .login-title{color:#fff;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;text-align:center;letter-spacing:.5px}
        .login-subtitle{color:rgba(255,255,255,.6);font-size:12px;text-align:center;margin-bottom:28px;letter-spacing:2px;text-transform:uppercase}
        .login-label{color:rgba(255,255,255,.8);font-size:12px;font-weight:500;margin-bottom:8px;display:block;letter-spacing:.5px}
        .login-input{width:100%;padding:14px 16px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:12px;color:#fff;font-size:14px;font-family:inherit;transition:all .3s;margin-bottom:16px}
        .login-input:focus{outline:none;border-color:var(--accent);background:rgba(255,255,255,.1);box-shadow:0 0 0 4px rgba(212,175,55,.15)}
        .login-input::placeholder{color:rgba(255,255,255,.4)}
        .role-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px}
        .role-option{padding:14px 12px;background:rgba(255,255,255,.04);border:2px solid rgba(255,255,255,.1);border-radius:12px;cursor:pointer;transition:all .3s;text-align:center}
        .role-option:hover{background:rgba(255,255,255,.08);border-color:rgba(212,175,55,.3)}
        .role-option.selected{background:rgba(212,175,55,.15);border-color:var(--accent);box-shadow:0 0 0 3px rgba(212,175,55,.15)}
        .role-option-icon{width:40px;height:40px;border-radius:10px;background:rgba(212,175,55,.15);color:var(--accent);display:flex;align-items:center;justify-content:center;margin:0 auto 8px}
        .role-option-icon svg{width:20px;height:20px}
        .role-option-title{color:#fff;font-size:12px;font-weight:600;margin-bottom:2px}
        .role-option-desc{color:rgba(255,255,255,.5);font-size:10px}
        .login-btn{width:100%;padding:15px;background:var(--gradient-gold);color:#0B1F3A;border:none;border-radius:12px;font-size:14px;font-weight:700;letter-spacing:1px;cursor:pointer;transition:all .3s;margin-top:8px;text-transform:uppercase}
        .login-btn:hover{transform:translateY(-2px);box-shadow:0 15px 40px rgba(212,175,55,.4)}
        .login-btn:disabled{opacity:.5;cursor:not-allowed;transform:none}
        .login-footer{color:rgba(255,255,255,.5);font-size:11px;text-align:center;margin-top:20px;letter-spacing:.5px}
        .login-error{color:#EF4444;font-size:13px;text-align:center;margin-bottom:16px;padding:10px;background:rgba(239,68,68,.15);border-radius:8px}
        @media(max-width:768px){.login-card{width:100%;max-width:400px;padding:30px 20px}.role-grid{grid-template-columns:1fr}}
        @media(max-width:480px){.login-card{padding:20px 16px}.login-title{font-size:18px}.login-logo img{width:60px;height:60px}}
    </style>
</head>
<body>
    <div class="login-screen">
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

            {{-- ACTION DIUBAH MENJADI /login --}}
            <form method="POST" action="/login" id="loginForm">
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

    <script>
        function selectRole(role) {
            document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
            const selected = document.querySelector(`.role-option[data-role="${role}"]`);
            if (selected) selected.classList.add('selected');
            document.getElementById('selectedRole').value = role;
            document.getElementById('loginBtn').disabled = false;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const oldRole = '{{ old('role') }}';
            if (oldRole) selectRole(oldRole);

            document.getElementById('loginUsername')?.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('loginPassword')?.focus();
                }
            });

            document.getElementById('loginPassword')?.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('loginForm')?.submit();
                }
            });

            document.querySelectorAll('.role-option').forEach(option => {
                option.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        const role = this.dataset.role;
                        if (role) selectRole(role);
                    }
                });
            });
        });
    </script>
</body>
</html>