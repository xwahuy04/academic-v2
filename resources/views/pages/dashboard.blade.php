@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb') <span class="current">Dashboard</span> @endsection

@section('content')
<div class="hero">
    <div class="hero-text">
        <span class="eyebrow">Selamat datang</span>
        <h1 class="hero-title">Halo, <span class="accent">{{ session('user_data.nama_lengkap', 'Pengguna') }}</span> 👋</h1>
        <p class="hero-sub">Berikut ringkasan aktivitas akademik hari ini, <strong>{{ now()->isoFormat('dddd, D MMMM Y') }}</strong></p>
    </div>
</div>

{{-- KPI --}}
<div class="kpi-grid" id="kpiGrid">
    @foreach(range(1,4) as $i)
    <div class="kpi-card" style="opacity:.4;animation:none"><div class="kpi-value" style="font-size:28px">—</div></div>
    @endforeach
</div>

{{-- Row 2 --}}
<div class="grid" style="margin-top:0">
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">7 Hari Terakhir</span>
                <h3 class="card-title">Grafik Absensi</h3>
            </div>
        </div>
        <div class="chart-pad">
            <div class="chart-canvas-wrap"><canvas id="chartAbsensi"></canvas></div>
        </div>
    </div>
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Hari Ini</span>
                <h3 class="card-title">Agenda Mengajar</h3>
            </div>
        </div>
        <div id="agendaList" style="display:flex;flex-direction:column;gap:10px">
            <p style="color:var(--t-muted)">Memuat…</p>
        </div>
    </div>
</div>

{{-- Row 3 --}}
<div class="grid" style="margin-top:20px">
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Terbaru</span>
                <h3 class="card-title">Pengumuman</h3>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="card-action">Lihat semua
                <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div id="pengumumanList" style="display:flex;flex-direction:column;gap:12px">
            <p style="color:var(--t-muted)">Memuat…</p>
        </div>
    </div>
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Mendatang</span>
                <h3 class="card-title">Kegiatan Kalender</h3>
            </div>
            <a href="{{ route('kalender.index') }}" class="card-action">Lihat kalender
                <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div id="eventsList" style="display:flex;flex-direction:column;gap:8px">
            <p style="color:var(--t-muted)">Memuat…</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
(async () => {
    const res  = await apiFetch('/api/dashboard');
    const data = await res.json();
    const kpi  = data.kpi;

    // ── KPI ──────────────────────────────────────────────────────────────────
    document.getElementById('kpiGrid').innerHTML = `
        <div class="kpi-card c-primary">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <span class="kpi-label">Total Siswa</span>
                </div>
            </div>
            <div class="kpi-value">${kpi.total_siswa}</div>
            <div class="kpi-compare"><span>Terdaftar aktif</span></div>
        </div>
        <div class="kpi-card c-success">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <span class="kpi-label">Total Guru</span>
                </div>
            </div>
            <div class="kpi-value">${kpi.total_guru}</div>
            <div class="kpi-compare"><span>Tenaga pengajar</span></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <span class="kpi-label">Hadir Hari Ini</span>
                </div>
                <span class="kpi-pill up">${kpi.total_siswa > 0 ? Math.round(kpi.hadir_hari_ini/kpi.total_siswa*100) : 0}%</span>
            </div>
            <div class="kpi-value">${kpi.hadir_hari_ini}</div>
            <div class="kpi-compare"><span class="up">Sakit: ${kpi.sakit_hari_ini}</span><span class="sep">·</span><span>Izin: ${kpi.izin_hari_ini}</span></div>
        </div>
        <div class="kpi-card c-danger">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    </div>
                    <span class="kpi-label">Alfa Hari Ini</span>
                </div>
            </div>
            <div class="kpi-value">${kpi.alfa_hari_ini}</div>
            <div class="kpi-compare"><span>Tanpa keterangan</span></div>
        </div>
    `;

    // ── Chart ────────────────────────────────────────────────────────────────
    const root = getComputedStyle(document.documentElement);
    new Chart(document.getElementById('chartAbsensi'), {
        type: 'bar',
        data: {
            labels: data.chart_absensi.map(d => d.tanggal),
            datasets: [
                { label:'Hadir', data: data.chart_absensi.map(d=>d.hadir), backgroundColor: root.getPropertyValue('--success').trim() || '#10b981' },
                { label:'Sakit', data: data.chart_absensi.map(d=>d.sakit), backgroundColor: root.getPropertyValue('--warning').trim() || '#f59e0b' },
                { label:'Izin',  data: data.chart_absensi.map(d=>d.izin),  backgroundColor: root.getPropertyValue('--info').trim()    || '#0ea5e9' },
                { label:'Alfa',  data: data.chart_absensi.map(d=>d.alfa),  backgroundColor: root.getPropertyValue('--danger').trim()  || '#ef4444' },
            ],
        },
        options: {
            responsive: true,
            scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } },
            plugins: { legend: { position: 'bottom' } },
        },
    });

    // ── Agenda ───────────────────────────────────────────────────────────────
    const agendaEl = document.getElementById('agendaList');
    agendaEl.innerHTML = data.agenda_hari_ini.length
        ? data.agenda_hari_ini.map(a => `
            <div style="display:flex;gap:12px;align-items:flex-start;padding:10px 0;border-bottom:1px solid var(--border-soft)">
                <span class="badge primary">${a.jam_ke}</span>
                <div>
                    <div style="font-weight:600;color:var(--t-base)">${a.mata_pelajaran} — ${a.kelas}</div>
                    <div style="font-size:12px;color:var(--t-muted);margin-top:2px">${a.pokok_bahasan}</div>
                </div>
            </div>
          `).join('')
        : '<p style="color:var(--t-muted)">Tidak ada agenda hari ini.</p>';

    // ── Pengumuman ───────────────────────────────────────────────────────────
    const pengEl = document.getElementById('pengumumanList');
    pengEl.innerHTML = data.pengumuman.length
        ? data.pengumuman.map(p => `
            <div style="padding:12px 0;border-bottom:1px solid var(--border-soft)">
                <div style="font-weight:600;color:var(--t-base);margin-bottom:3px">${p.judul}</div>
                <div style="font-size:11px;color:var(--t-light);margin-bottom:5px">${p.tanggal} · ${p.pembuat ?? ''}</div>
                <div style="font-size:13px;color:var(--t-muted)">${p.isi.substring(0,120)}…</div>
            </div>
          `).join('')
        : '<p style="color:var(--t-muted)">Belum ada pengumuman.</p>';

    // ── Events ───────────────────────────────────────────────────────────────
    const evEl = document.getElementById('eventsList');
    evEl.innerHTML = data.upcoming_events.length
        ? data.upcoming_events.map(ev => `
            <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--border-soft)">
                <span style="display:inline-block;width:4px;height:36px;border-radius:4px;background:${ev.warna};flex-shrink:0"></span>
                <div>
                    <div style="font-weight:600;color:var(--t-base)">${ev.judul}</div>
                    <div style="font-size:12px;color:var(--t-muted)">${ev.tanggal}</div>
                </div>
            </div>
          `).join('')
        : '<p style="color:var(--t-muted)">Tidak ada kegiatan mendatang.</p>';
})();
</script>
@endpush
