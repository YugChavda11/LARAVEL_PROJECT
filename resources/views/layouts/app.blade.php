<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="YR Network Control Center — Professional Network Device Management System">
    <title>@yield('title', 'Dashboard') — YR Network Control Center Pvt.Ltd</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-wrapper">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar" id="sidebar">

        {{-- Brand --}}
        <div class="sidebar-brand">
            <svg class="brand-logo" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Network node background circle -->
                <circle cx="22" cy="22" r="22" fill="#0a1628"/>
                <!-- YR letters -->
                <text x="6" y="29" font-family="Inter,Arial,sans-serif" font-weight="800"
                      font-size="17" fill="#14b8a6">YR</text>
                <!-- Network nodes -->
                <circle cx="33" cy="10" r="3" fill="#0d9488"/>
                <circle cx="38" cy="18" r="2" fill="#2dd4bf"/>
                <circle cx="35" cy="26" r="2.5" fill="#0d9488"/>
                <!-- Connecting lines -->
                <line x1="33" y1="10" x2="38" y2="18" stroke="#0d9488" stroke-width="1.2" opacity=".7"/>
                <line x1="38" y1="18" x2="35" y2="26" stroke="#0d9488" stroke-width="1.2" opacity=".7"/>
                <line x1="33" y1="10" x2="35" y2="26" stroke="#2dd4bf" stroke-width="1" opacity=".4"/>
            </svg>
            <div class="brand-text">
                <span class="brand-name">YR Network Control<br>Center Pvt.Ltd</span>
                <span class="brand-subtitle">Management System</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            <div class="nav-section-label">Main</div>

            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>

            <div class="nav-section-label">Devices</div>

            <a href="{{ route('network-devices.index') }}"
               class="nav-item {{ request()->routeIs('network-devices.*') ? 'active' : '' }}">
                <span class="nav-icon">🖥️</span> Network Devices
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="nav-icon">🗂️</span> Categories
            </a>

            <div class="nav-section-label">Operations</div>

            <a href="{{ route('maintenance.index') }}"
               class="nav-item {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                <span class="nav-icon">🔧</span> Maintenance
            </a>

            <div class="nav-section-label">Reporting</div>

            <a href="{{ route('reports.index') }}"
               class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Reports & Exports
            </a>

        </nav>

        {{-- Sidebar footer --}}
        <div class="sidebar-footer">
            &copy; 2026 YR Network Control Center
        </div>

    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <div class="main-content">

        {{-- Topbar --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
                <div>
                    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                    <div class="breadcrumb">
                        <a href="{{ route('dashboard') }}">Home</a>
                        @hasSection('breadcrumb')
                            <span class="sep">›</span>
                            @yield('breadcrumb')
                        @endif
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                {{-- User dropdown --}}
                <div class="dropdown" id="userDropdown">
                    <div class="topbar-user" style="cursor:pointer;" onclick="toggleDropdown('userDropdown')">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                        <span style="font-size:.7rem;color:var(--gray-400);margin-left:4px;">▼</span>
                    </div>
                    <div class="dropdown-menu">
                        <div class="dropdown-item">
                            <span>👤</span> {{ auth()->user()->email ?? '' }}
                        </div>
                        <div class="dropdown-separator"></div>
                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                            @csrf
                            <div class="dropdown-item danger" onclick="document.getElementById('logoutForm').submit()">
                                <span>🚪</span> Sign Out
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="page-content">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success" id="flash-success" role="alert">
                    <span class="alert-icon">✅</span>
                    <span>{{ session('success') }}</span>
                    <button class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Dismiss">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" id="flash-error" role="alert">
                    <span class="alert-icon">❌</span>
                    <span>{{ session('error') }}</span>
                    <button class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Dismiss">✕</button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning" role="alert">
                    <span class="alert-icon">⚠️</span>
                    <span>{{ session('warning') }}</span>
                    <button class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Dismiss">✕</button>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            <span>© 2026 YR Network Control Center Pvt.Ltd. All rights reserved.</span>
        </footer>

    </div><!-- /.main-content -->

</div><!-- /.app-wrapper -->

{{-- Delete confirmation modal --}}
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Confirm Deletion</div>
        <div class="modal-body" id="deleteModalBody">Are you sure you want to delete this record? This action cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
/* ── Sidebar toggle ─────────────────────────────────────── */
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');
const toggle   = document.getElementById('sidebarToggle');

if (toggle) {
    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    });
}
if (overlay) {
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    });
}

/* ── Dropdown ───────────────────────────────────────────── */
function toggleDropdown(id) {
    const el = document.getElementById(id);
    el.classList.toggle('open');
}
document.addEventListener('click', (e) => {
    document.querySelectorAll('.dropdown.open').forEach(d => {
        if (!d.contains(e.target)) d.classList.remove('open');
    });
});

/* ── Delete modal ───────────────────────────────────────── */
function confirmDelete(action, message) {
    const modal = document.getElementById('deleteModal');
    const form  = document.getElementById('deleteForm');
    const body  = document.getElementById('deleteModalBody');
    form.action = action;
    if (message) body.textContent = message;
    modal.classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
}
document.getElementById('deleteModal').addEventListener('click', (e) => {
    if (e.target === document.getElementById('deleteModal')) closeDeleteModal();
});

/* ── Auto-dismiss flash messages ───────────────────────── */
setTimeout(() => {
    ['flash-success','flash-error'].forEach(id => {
        const el = document.getElementById(id);
        if (el) { el.style.opacity = '0'; el.style.transition = 'opacity .5s'; setTimeout(() => el.remove(), 500); }
    });
}, 5000);
</script>

@stack('scripts')
</body>
</html>
