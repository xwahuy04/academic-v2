@extends('layouts.app')
@section('title', 'Input Penilaian')
@section('breadcrumb') <span>Akademik</span> <span class="sep">/</span> <span class="current">Input Penilaian</span> @endsection

@section('content')
<div class="card" style="margin-bottom:20px">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow">Filter Data</span>
            <h3 class="card-title">Parameter Penilaian</h3>
        </div>
    </div>
    <div class="filter-row">
        <div class="form-grp" style="min-width:160px">
            <label>Kelas</label>
            <select class="select" id="filterKelas"><option value="">— Pilih Kelas —</option></select>
        </div>
        <div class="form-grp" style="min-width:200px">
            <label>Mata Pelajaran</label>
            <select class="select" id="filterMapel"><option value="">— Pilih Mapel —</option></select>
        </div>
        <div class="form-grp">
            <label>Jenis Nilai</label>
            <select class="select" id="filterJenis">
                <option value="Tugas">Tugas</option>
                <option value="UTS">UTS</option>
                <option value="UAS">UAS</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-grp">
            <label>Tanggal</label>
            <input class="input" type="date" id="filterTanggal" value="{{ now()->format('Y-m-d') }}">
        </div>
        <div class="form-grp" style="align-self:flex-end">
            <button class="btn btn--primary" onclick="loadNilai()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Muat Data
            </button>
        </div>
    </div>
</div>

<div class="card" id="cardNilai" style="display:none">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow" id="nilaiSubtitle">—</span>
            <h3 class="card-title">Input Nilai</h3>
        </div>
        <button class="btn btn--primary" onclick="simpanBatch()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Simpan Semua
        </button>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>NIS</th><th>Nama Siswa</th><th>Nilai Saat Ini</th><th style="width:150px">Input Nilai (0-100)</th></tr>
            </thead>
            <tbody id="tbodyNilai"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const USER = @json(session('user_data'));

async function init() {
    const [resKelas, resMapel] = await Promise.all([apiFetch('/api/kelas'), apiFetch('/api/mata-pelajaran')]);
    const kelas = await resKelas.json();
    const mapel = await resMapel.json();

    const selK = document.getElementById('filterKelas');
    kelas.forEach(k => { const o=document.createElement('option'); o.value=k.nama_kelas; o.textContent=k.nama_kelas; selK.appendChild(o); });
    if (USER.guru?.kelas_wali) selK.value = USER.guru.kelas_wali;

    // Hanya tampilkan mapel yang diampu guru yang sedang login
    const diampu = (USER.guru?.mata_pelajaran_diampu ?? '').trim().toLowerCase();
    const mapelDiampu = mapel.filter(m => m.nama_mapel.trim().toLowerCase() === diampu);

    const selM = document.getElementById('filterMapel');
    mapelDiampu.forEach(m => { const o=document.createElement('option'); o.value=m.id_mapel; o.textContent=m.nama_mapel; selM.appendChild(o); });
    if (mapelDiampu.length === 1) selM.value = mapelDiampu[0].id_mapel;
    if (!mapelDiampu.length) showToast('Mata pelajaran yang Anda ampu belum terdaftar. Hubungi admin.', 'error');
}

async function loadNilai() {
    const kelas    = document.getElementById('filterKelas').value;
    const id_mapel = document.getElementById('filterMapel').value;
    const jenis    = document.getElementById('filterJenis').value;
    if (!kelas || !id_mapel) { showToast('Pilih kelas dan mata pelajaran terlebih dahulu.', 'error'); return; }

    const params = new URLSearchParams({ kelas, id_mapel });
    const res    = await apiFetch('/api/penilaian?' + params);
    const data   = await res.json();

    document.getElementById('nilaiSubtitle').textContent = `${kelas} · Jenis: ${jenis}`;
    document.getElementById('cardNilai').style.display = 'block';

    document.getElementById('tbodyNilai').innerHTML = data.map((s, i) => {
        const existing = s.nilai[jenis];
        const color = existing === null ? '' : existing >= 75 ? 'var(--success-soft)' : existing >= 60 ? 'var(--warning-soft)' : 'var(--danger-soft)';
        return `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-size:11px">${s.nis}</td>
            <td style="font-weight:600;color:var(--t-base)">${s.nama_siswa}</td>
            <td style="text-align:center">
                ${existing !== null
                    ? `<span class="badge" style="background:${color};color:var(--t-base);font-family:'JetBrains Mono',monospace">${existing}</span>`
                    : '<span style="color:var(--t-light)">Belum ada</span>'}
            </td>
            <td>
                <input class="input nilai-input" type="number" id="nilai_${s.id_siswa}"
                    value="${existing ?? ''}" min="0" max="100" step="0.5" data-id="${s.id_siswa}"
                    style="padding:7px 10px;text-align:center;font-weight:600"
                    placeholder="0–100">
            </td>
        </tr>
    `}).join('');
}

async function simpanBatch() {
    const id_mapel = document.getElementById('filterMapel').value;
    const jenis    = document.getElementById('filterJenis').value;
    const tanggal  = document.getElementById('filterTanggal').value;
    const id_guru  = USER.guru?.id_guru;
    if (!id_guru) { showToast('Data guru tidak ditemukan.', 'error'); return; }

    const nilai = [];
    document.querySelectorAll('.nilai-input').forEach(inp => {
        if (inp.value !== '') nilai.push({ id_siswa: parseInt(inp.dataset.id), nilai: parseFloat(inp.value) });
    });
    if (!nilai.length) { showToast('Tidak ada nilai yang diisi.', 'error'); return; }

    const res  = await apiFetch('/api/penilaian/batch', { method:'POST', body: JSON.stringify({ id_mapel, id_guru, jenis_nilai: jenis, tanggal_penilaian: tanggal, nilai }) });
    const data = await res.json();
    showToast(data.message, res.ok ? 'success' : 'error');
    if (res.ok) loadNilai();
}

init();
</script>
@endpush
