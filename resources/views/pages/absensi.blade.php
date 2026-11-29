@extends('layouts.app')
@section('title', 'Input Absensi')
@section('breadcrumb') <span>Akademik</span> <span class="sep">/</span> <span class="current">Input Absensi</span> @endsection

@section('content')
<div class="card" style="margin-bottom:20px">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow">Filter Data</span>
            <h3 class="card-title">Parameter Absensi</h3>
        </div>
    </div>
    <div class="filter-row">
        <div class="form-grp" style="min-width:160px">
            <label>Kelas</label>
            <select class="select" id="filterKelas"><option value="">— Pilih Kelas —</option></select>
        </div>
        <div class="form-grp" style="min-width:200px">
            <label>Mata Pelajaran</label>
            <input class="input" type="text" id="filterMapel" placeholder="e.g. Matematika">
        </div>
        <div class="form-grp">
            <label>Tanggal</label>
            <input class="input" type="date" id="filterTanggal" value="{{ now()->format('Y-m-d') }}">
        </div>
        <div class="form-grp" style="align-self:flex-end">
            <button class="btn btn--primary" onclick="loadAbsensi()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Muat Data
            </button>
        </div>
    </div>
</div>

<div class="card" id="cardAbsensi" style="display:none">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow" id="absensiSubtitle">—</span>
            <h3 class="card-title">Daftar Absensi</h3>
        </div>
        <div style="display:flex;gap:8px">
            <button class="btn btn--ghost btn--sm" onclick="setAll('Hadir')">✅ Semua Hadir</button>
            <button class="btn btn--primary" onclick="simpanAbsensi()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Absensi
            </button>
        </div>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th><th>NIS</th><th>Nama Siswa</th>
                    <th style="text-align:center">Hadir</th>
                    <th style="text-align:center">Sakit</th>
                    <th style="text-align:center">Izin</th>
                    <th style="text-align:center">Alfa</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody id="tbodyAbsensi"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const USER = @json(session('user_data'));

async function loadKelas() {
    const res  = await apiFetch('/api/kelas');
    const data = await res.json();
    const sel  = document.getElementById('filterKelas');
    data.forEach(k => { const o = document.createElement('option'); o.value = k.nama_kelas; o.textContent = k.nama_kelas; sel.appendChild(o); });
    if (USER.guru?.kelas_wali) sel.value = USER.guru.kelas_wali;
}

async function loadAbsensi() {
    const kelas  = document.getElementById('filterKelas').value;
    const mapel  = document.getElementById('filterMapel').value.trim();
    const tgl    = document.getElementById('filterTanggal').value;
    if (!kelas || !mapel || !tgl) { showToast('Lengkapi semua filter terlebih dahulu.', 'error'); return; }

    const params = new URLSearchParams({ kelas, mapel, tanggal: tgl });
    const res    = await apiFetch('/api/absensi?' + params);
    const data   = await res.json();

    document.getElementById('absensiSubtitle').textContent = `${kelas} · ${mapel} · ${new Date(tgl).toLocaleDateString('id-ID')}`;
    document.getElementById('cardAbsensi').style.display = 'block';

    const STATUS = ['Hadir','Sakit','Izin','Alfa'];
    const BG     = { Hadir:'var(--success-soft)', Sakit:'var(--warning-soft)', Izin:'var(--info-soft)', Alfa:'var(--danger-soft)' };

    document.getElementById('tbodyAbsensi').innerHTML = data.map((s, i) => `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-size:11px">${s.nis}</td>
            <td style="font-weight:600;color:var(--t-base)">${s.nama_siswa}</td>
            ${STATUS.map(st => `
            <td style="text-align:center">
                <label style="cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;border:1.5px solid var(--border);transition:all .15s"
                       id="lbl_${s.id_siswa}_${st}"
                       onclick="highlightRow(${s.id_siswa},'${st}')">
                    <input type="radio" name="st_${s.id_siswa}" value="${st}" style="opacity:0;position:absolute"
                        ${s.status === st ? 'checked' : ''}>
                </label>
            </td>
            `).join('')}
            <td><input class="input" type="text" id="ket_${s.id_siswa}" value="${s.keterangan ?? ''}" placeholder="—" style="padding:6px 8px;font-size:12px"></td>
        </tr>
    `).join('');

    // Style radio labels yang sudah checked
    data.forEach(s => { if (s.status) styleLabel(s.id_siswa, s.status); });
}

function styleLabel(siswaId, status) {
    const BG   = { Hadir:'var(--success)', Sakit:'var(--warning)', Izin:'var(--info)', Alfa:'var(--danger)' };
    const TXT  = ['Hadir','Sakit','Izin','Alfa'];
    TXT.forEach(st => {
        const lbl = document.getElementById(`lbl_${siswaId}_${st}`);
        if (!lbl) return;
        if (st === status) {
            lbl.style.background = BG[st]; lbl.style.borderColor = BG[st];
            lbl.style.color = '#fff'; lbl.textContent = st[0];
        } else {
            lbl.style.background = ''; lbl.style.borderColor = 'var(--border)';
            lbl.style.color = ''; lbl.textContent = '';
            const inp = document.createElement('input'); inp.type='radio'; inp.name=`st_${siswaId}`; inp.value=st; inp.style.cssText='opacity:0;position:absolute';
            lbl.appendChild(inp);
        }
    });
}

function highlightRow(siswaId, status) {
    setTimeout(() => {
        document.querySelector(`input[name="st_${siswaId}"][value="${status}"]`).checked = true;
        styleLabel(siswaId, status);
    }, 0);
}

function setAll(status) {
    document.querySelectorAll('#tbodyAbsensi tr').forEach(row => {
        const inp = row.querySelector(`input[value="${status}"]`);
        if (inp) { inp.checked = true; const id = inp.name.replace('st_',''); styleLabel(parseInt(id), status); }
    });
}

async function simpanAbsensi() {
    const mapel  = document.getElementById('filterMapel').value.trim();
    const tgl    = document.getElementById('filterTanggal').value;
    const idGuru = USER.guru?.id_guru;
    if (!idGuru) { showToast('Data guru tidak ditemukan.', 'error'); return; }

    const rows = document.querySelectorAll('#tbodyAbsensi tr');
    const absensi = [];
    for (const row of rows) {
        const radio = row.querySelector('input[type=radio]');
        if (!radio) continue;
        const siswaId = radio.name.replace('st_','');
        const checked = row.querySelector(`input[name="st_${siswaId}"]:checked`);
        if (!checked) { showToast('Semua siswa harus diisi statusnya.', 'error'); return; }
        absensi.push({ id_siswa: parseInt(siswaId), status: checked.value, keterangan: document.getElementById('ket_'+siswaId)?.value || null });
    }

    const res  = await apiFetch('/api/absensi/batch', { method:'POST', body: JSON.stringify({ tanggal: tgl, mata_pelajaran: mapel, id_guru: idGuru, absensi }) });
    const data = await res.json();
    showToast(data.message, res.ok ? 'success' : 'error');
}

loadKelas();
if (USER.guru?.mata_pelajaran_diampu) document.getElementById('filterMapel').value = USER.guru.mata_pelajaran_diampu;
</script>
@endpush
