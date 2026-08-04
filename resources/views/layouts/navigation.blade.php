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