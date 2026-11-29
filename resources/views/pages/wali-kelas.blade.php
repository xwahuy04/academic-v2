@extends('layouts.app')
@section('title', 'Dashboard Kelas')
@section('breadcrumb') <span>Wali Kelas</span> <span class="sep">/</span> <span class="current">Dashboard Kelas</span> @endsection

@section('content')
<div class="kpi-grid" id="kpiWali" style="margin-bottom:20px">
    <div class="kpi-card" style="opacity:.4;animation:none;grid-column:span 3"><div class="kpi-value" style="font-size:28px">Memuat…</div></div>
</div>

<div class="card">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow" id="kelasBadge">—</span>
            <h3 class="card-title">Daftar Siswa</h3>
        </div>
        <div class="input-icon" style="width:220px">
            <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
            <input class="input" type="text" id="searchSiswa" placeholder="Cari nama…" oninput="filterSiswa()">
        </div>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>#</th><th>NIS</th><th>Nama Siswa</th><th>JK</th><th>Tgl Lahir</th><th>Nama Wali</th><th>Telepon Wali</th></tr></thead>
            <tbody id="tbodySiswa">
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allSiswa = [];

async function load() {
    const res = await apiFetch('/api/wali-kelas');
    if (res.status === 403) {
        document.getElementById('kpiWali').innerHTML = `
            <div class="alert danger" style="grid-column:span 4">
                <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
                <div class="body"><div class="title">Akses Ditolak</div>Anda bukan wali kelas.</div>
            </div>`;
        return;
    }
    const data = await res.json();

    document.getElementById('kelasBadge').textContent = data.tahun_ajaran;
    document.getElementById('kpiWali').innerHTML = `
        <div class="kpi-card c-primary">
            <div class="kpi-top"><div class="kpi-identity"><div class="kpi-icon primary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div><span class="kpi-label">Kelas Wali</span></div></div>
            <div class="kpi-value" style="font-size:28px">${data.kelas}</div>
        </div>
        <div class="kpi-card c-success">
            <div class="kpi-top"><div class="kpi-identity"><div class="kpi-icon success"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div><span class="kpi-label">Jumlah Siswa</span></div></div>
            <div class="kpi-value">${data.jumlah_siswa}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top"><div class="kpi-identity"><div class="kpi-icon info"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div><span class="kpi-label">Tahun Ajaran</span></div></div>
            <div class="kpi-value" style="font-size:22px">${data.tahun_ajaran}</div>
        </div>
    `;

    allSiswa = data.siswa ?? [];
    renderSiswa(allSiswa);
}

function renderSiswa(list) {
    const tbody = document.getElementById('tbodySiswa');
    if (!list.length) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:32px;color:var(--t-muted)">Tidak ada siswa.</td></tr>`;
        return;
    }
    tbody.innerHTML = list.map((s, i) => `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-size:11px">${s.nis}</td>
            <td style="font-weight:600">${s.nama_siswa}</td>
            <td>${s.jenis_kelamin}</td>
            <td style="font-size:12px;color:var(--t-muted)">${s.tanggal_lahir ? new Date(s.tanggal_lahir).toLocaleDateString('id-ID') : '—'}</td>
            <td style="color:var(--t-muted)">${s.nama_wali ?? '—'}</td>
            <td style="color:var(--t-muted);font-size:12px">${s.telepon_wali ?? '—'}</td>
        </tr>
    `).join('');
}

function filterSiswa() {
    const q = document.getElementById('searchSiswa').value.toLowerCase();
    renderSiswa(allSiswa.filter(s => s.nama_siswa.toLowerCase().includes(q) || s.nis.includes(q)));
}

load();
</script>
@endpush
