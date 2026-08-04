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