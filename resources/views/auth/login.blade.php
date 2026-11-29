<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Sistem Akademik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>

<div class="auth-shell">

    {{-- Left Aside --}}
    <div class="auth-aside">
        <div class="auth-brand">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" width="20" height="20">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <div class="name">SiAkad</div>
        </div>

        <div class="auth-aside-body">
            <span class="auth-aside-eyebrow">Sistem Informasi Akademik</span>
            <h1>Kelola akademik sekolah dengan mudah</h1>
            <p>Platform terpadu untuk manajemen siswa, guru, absensi, penilaian, dan kalender akademik — semua dalam satu dasbor.</p>

            <div class="auth-quote">
                "Teknologi yang tepat membuat pengelolaan akademik lebih efisien dan transparan."
                <div class="auth-quote-author">
                    <div class="av">A</div>
                    <span>Administrator Sekolah</span>
                </div>
            </div>
        </div>

        <div class="auth-aside-footer">
            <span>© {{ date('Y') }} SiAkad</span>
            <span>Laravel {{ app()->version() }}</span>
            <span>PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span>
        </div>
    </div>

    {{-- Right Main --}}
    <div class="auth-main">
        <div class="auth-main-top">
            <span></span>
            <span class="switch-link">
                Butuh bantuan? <a href="mailto:admin@sekolah.sch.id">Hubungi Admin</a>
            </span>
        </div>

        <div class="auth-card">
            <h2>Selamat datang</h2>
            <p class="sub">Masuk ke akun Anda untuk mengakses sistem akademik.</p>

            {{-- Error alert --}}
            <div class="alert danger" id="alertError" style="display:none; margin-bottom:16px">
                <div class="ico">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                </div>
                <div class="body">
                    <div class="title">Login Gagal</div>
                    <div id="alertMsg"></div>
                </div>
                <button class="close" onclick="this.closest('.alert').style.display='none'">
                    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <form class="auth-form" id="formLogin" autocomplete="off">
                <div class="field">
                    <label class="field-label" for="username">Username</label>
                    <input class="input" type="text" id="username" name="username"
                        placeholder="Masukkan username" required autofocus>
                </div>
                <div class="field">
                    <div class="field-row">
                        <label class="field-label" for="password">Password</label>
                    </div>
                    <input class="input" type="password" id="password" name="password"
                        placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn--primary auth-submit" id="btnLogin">
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <div class="auth-main-bottom">
            <span>Sistem Akademik v2 &mdash; Ditenagai Laravel &amp; Sanctum</span>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

document.getElementById('formLogin').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn   = document.getElementById('btnLogin');
    const alert = document.getElementById('alertError');
    const msg   = document.getElementById('alertMsg');

    alert.style.display = 'none';
    btn.disabled    = true;
    btn.textContent = 'Memproses…';

    try {
        const res  = await fetch('/api/login', {
            method : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body   : JSON.stringify({
                username: document.getElementById('username').value.trim(),
                password: document.getElementById('password').value,
            }),
        });
        const data = await res.json();

        if (!res.ok) {
            msg.textContent  = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : (data.message || 'Login gagal.');
            alert.style.display = 'grid';
            return;
        }

        // Simpan token ke session server
        await fetch('/session/store', {
            method : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body   : JSON.stringify({ token: data.token, user: data.user }),
        });

        window.location.href = '/dashboard';

    } catch (err) {
        msg.textContent  = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
        alert.style.display = 'grid';
    } finally {
        btn.disabled    = false;
        btn.textContent = 'Masuk ke Sistem';
    }
});

// Restore theme
const t = localStorage.getItem('theme') || 'light';
document.documentElement.dataset.theme = t;
</script>
</body>
</html>
