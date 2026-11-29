<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Akademik') — SiAkad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
</head>
<body>

<div class="shell">

    {{-- ══════════════════ SIDEBAR ══════════════════ --}}
    <aside class="d-sidebar" id="sidebar">

        {{-- Brand --}}
        <div class="brand">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <div class="brand-text">
                <div class="brand-name">SiAkad</div>
                <div class="brand-tag">v2.0</div>
            </div>
        </div>

        @php
            $role         = session('user_data.role', '');
            $isWaliKelas  = session('user_data.guru.is_wali_kelas', false);
            $currentRoute = Route::currentRouteName();
        @endphp

        {{-- ── Dashboard ── --}}
        <div class="nav-section">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ in_array($currentRoute, ['dashboard','dashboard.index']) ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- ── Master Data (Admin) ── --}}
        @if($role === 'admin')
        <div class="nav-section">
            <div class="nav-label">Master Data</div>
            <a href="{{ route('siswa.index') }}"
               class="nav-link {{ $currentRoute === 'siswa.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('guru.index') }}"
               class="nav-link {{ $currentRoute === 'guru.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Data Guru</span>
            </a>
            <a href="{{ route('kelas.index') }}"
               class="nav-link {{ $currentRoute === 'kelas.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Data Kelas</span>
            </a>
            <a href="{{ route('mapel.index') }}"
               class="nav-link {{ $currentRoute === 'mapel.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Mata Pelajaran</span>
            </a>
        </div>
        @endif

        {{-- ── Akademik (Guru, Admin, Kepsek) ── --}}
        @if(in_array($role, ['guru','admin','kepsek']))
        <div class="nav-section">
            <div class="nav-label">Akademik</div>
            <a href="{{ route('absensi.index') }}"
               class="nav-link {{ $currentRoute === 'absensi.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Input Absensi</span>
            </a>
            <a href="{{ route('rekap.absensi') }}"
               class="nav-link {{ $currentRoute === 'rekap.absensi' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span>Rekap Absensi</span>
            </a>
            <a href="{{ route('penilaian.index') }}"
               class="nav-link {{ $currentRoute === 'penilaian.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Input Penilaian</span>
            </a>
            <a href="{{ route('agenda.index') }}"
               class="nav-link {{ $currentRoute === 'agenda.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <span>Agenda Mengajar</span>
            </a>
        </div>
        @endif

        {{-- ── Wali Kelas ── --}}
        @if($role === 'guru' && $isWaliKelas)
        <div class="nav-section">
            <div class="nav-label">Wali Kelas</div>
            <a href="{{ route('wali.index') }}"
               class="nav-link {{ $currentRoute === 'wali.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6M9 12h6M9 15h4"/></svg>
                <span>Dashboard Kelas</span>
            </a>
            <a href="{{ route('wali.catatan') }}"
               class="nav-link {{ $currentRoute === 'wali.catatan' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Jurnal Wali Kelas</span>
            </a>
            <a href="{{ route('wali.leger') }}"
               class="nav-link {{ $currentRoute === 'wali.leger' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>
                <span>Leger Nilai</span>
            </a>
        </div>
        @endif

        {{-- ── Informasi (Semua) ── --}}
        <div class="nav-section">
            <div class="nav-label">Informasi</div>
            <a href="{{ route('kalender.index') }}"
               class="nav-link {{ $currentRoute === 'kalender.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>Kalender Akademik</span>
            </a>
            <a href="{{ route('pengumuman.index') }}"
               class="nav-link {{ $currentRoute === 'pengumuman.index' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3z"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span>Pengumuman</span>
            </a>
        </div>

        {{-- ── Footer sidebar ── --}}
        <div class="sidebar-footer">
            <div class="workspace">
                <div class="workspace-avatar">
                    {{ strtoupper(substr(session('user_data.nama_lengkap', 'U'), 0, 2)) }}
                </div>
                <div class="workspace-text">
                    <div class="workspace-name">{{ session('user_data.nama_lengkap', 'Pengguna') }}</div>
                    <div class="workspace-role">{{ ucfirst(session('user_data.role', '')) }}</div>
                </div>
                <svg class="workspace-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="m6 9 6 6 6-6"/></svg>
            </div>
        </div>
    </aside>

    {{-- ══════════════════ MAIN ══════════════════ --}}
    <div class="main">

        {{-- Topbar --}}
        <header class="d-topbar">
            <button class="hamburger" id="sidebarToggle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            {{-- Breadcrumb --}}
            <div class="crumbs">
                <span>SiAkad</span>
                <span class="sep">/</span>
                @yield('breadcrumb')
            </div>

            {{-- Actions --}}
            <div class="topbar-actions">
                {{-- Theme Toggle --}}
                <button class="icon-btn" id="themeToggle" title="Ganti Tema">
                    <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>

                {{-- User Dropdown --}}
                <div class="dd-wrap" id="userDd">
                    <button class="avatar" id="avatarBtn">
                        {{ session('user_data.inisial', 'U') }}
                    </button>
                    <div class="dd-menu dd-profile">
                        <div class="dd-profile-head">
                            <div class="dd-profile-name">{{ session('user_data.nama_lengkap', '—') }}</div>
                            <div class="dd-profile-email">{{ ucfirst(session('user_data.role', '')) }}</div>
                        </div>
                        <a href="{{ route('profil.index') }}" class="dd-menu-item">
                            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Profil Saya
                        </a>
                        <div class="dd-divider"></div>
                        <button class="dd-menu-item danger" onclick="doLogout()">
                            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <div class="drawer-backdrop" id="drawerBackdrop"></div>

        {{-- Page Content --}}
        <div class="content">
            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="d-footer">
            <span>© {{ date('Y') }} Sistem Akademik</span>
            <div class="d-footer-meta">
                <span>PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span>
                <span>Laravel {{ app()->version() }}</span>
            </div>
        </footer>
    </div>
</div>

{{-- Toast container --}}
<div id="toastContainer" style="position:fixed;bottom:24px;right:24px;z-index:999;display:flex;flex-direction:column;gap:8px;"></div>

{{-- Modal overlay style --}}
<style>
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);z-index:200;display:none;align-items:center;justify-content:center;padding:16px;}
.modal-overlay.show{display:flex;}
.modal-box{background:var(--bg-card);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-lg);width:100%;max-width:560px;max-height:90vh;overflow-y:auto;}
.modal-box.modal-sm{max-width:420px;}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border-soft);}
.modal-head h3{margin:0;font-family:"Inter Tight",sans-serif;font-size:15px;font-weight:700;color:var(--t-base);}
.modal-body-inner{padding:20px;}
.modal-foot{padding:14px 20px;border-top:1px solid var(--border-soft);display:flex;gap:8px;justify-content:flex-end;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:600px){.form-row{grid-template-columns:1fr;}}
.form-grp{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.form-grp label{font-size:12px;font-weight:600;color:var(--t-base);}
.form-grp label .req{color:var(--danger);}
.form-divider{font-size:11px;font-weight:600;color:var(--t-light);text-transform:uppercase;letter-spacing:.12em;padding:12px 0 4px;border-top:1px solid var(--border-soft);margin:8px 0;}
.field-err{font-size:11.5px;color:var(--danger);margin-top:8px;}
.filter-row{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;}
.filter-row .form-grp{margin-bottom:0;min-width:140px;}
.toast{background:var(--bg-card);border:1px solid var(--border);border-radius:10px;box-shadow:var(--shadow-lg);padding:12px 16px;font-size:13px;color:var(--t-base);transform:translateX(120%);transition:transform .28s cubic-bezier(.2,.7,.2,1);min-width:200px;max-width:360px;}
.toast.show{transform:translateX(0);}
.toast.success{border-left:3px solid var(--success);}
.toast.error{border-left:3px solid var(--danger);}
.pager-row{display:flex;align-items:center;gap:4px;}
.card-toolbar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;}
.card-toolbar-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
</style>

<script>
// ══ Token helper ═════════════════════════════════════════════════════════════
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

window.apiFetch = async (url, options = {}) => {
    const token = '{{ session("sanctum_token", "") }}';
    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`,
        'X-CSRF-TOKEN': CSRF_TOKEN,
        ...(options.headers || {}),
    };
    if (!(options.body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
    }
    const res = await fetch(url, { ...options, headers });
    if (res.status === 401) { window.location.href = '/logout'; return; }
    return res;
};

// ══ Toast ═════════════════════════════════════════════════════════════════════
window.showToast = (msg, type = 'success') => {
    const el = document.createElement('div');
    el.className = `toast ${type}`;
    el.textContent = msg;
    document.getElementById('toastContainer').appendChild(el);
    requestAnimationFrame(() => { requestAnimationFrame(() => el.classList.add('show')); });
    setTimeout(() => { el.classList.remove('show'); setTimeout(() => el.remove(), 300); }, 3500);
};

// ══ Modal ═════════════════════════════════════════════════════════════════════
window.openModal  = id => document.getElementById(id)?.classList.add('show');
window.closeModal = id => document.getElementById(id)?.classList.remove('show');
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.modal-overlay.show').forEach(m => m.classList.remove('show'));
});
document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-overlay')) e.target.classList.remove('show');
});

// ══ Sidebar ════════════════════════════════════════════════════════════════════
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.body.classList.toggle('has-drawer-open');
});
document.getElementById('drawerBackdrop').addEventListener('click', () => {
    document.body.classList.remove('has-drawer-open');
});

// ══ User Dropdown ═════════════════════════════════════════════════════════════
document.getElementById('avatarBtn').addEventListener('click', e => {
    e.stopPropagation();
    document.getElementById('userDd').classList.toggle('is-open');
});
document.addEventListener('click', () => document.getElementById('userDd').classList.remove('is-open'));

// ══ Theme Toggle ══════════════════════════════════════════════════════════════
const html = document.documentElement;
const saved = localStorage.getItem('theme') || 'light';
html.dataset.theme = saved;
document.getElementById('themeToggle').addEventListener('click', () => {
    const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
    html.dataset.theme = next;
    localStorage.setItem('theme', next);
});

// ══ Logout ════════════════════════════════════════════════════════════════════
window.doLogout = async () => {
    try { await apiFetch('/api/logout', { method: 'POST' }); } catch(e){}
    await fetch('/session/destroy', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }});
    window.location.href = '/login';
};

// ══ Pagination helper ════════════════════════════════════════════════════════
window.renderPager = (current, last, fn, containerId) => {
    const el = document.getElementById(containerId);
    if (!el) return;
    let h = '';
    const btn = (page, label, active = false, disabled = false) =>
        `<button class="pager-btn${active?' is-active':''}${disabled?' disabled':''}" onclick="${disabled||active?'':fn+'('+page+')'}">
            ${label}
        </button>`;
    h += btn(current - 1, '‹', false, current <= 1);
    for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++)
        h += btn(i, i, i === current);
    h += btn(current + 1, '›', false, current >= last);
    el.innerHTML = h;
};
</script>

@stack('scripts')
</body>
</html>
