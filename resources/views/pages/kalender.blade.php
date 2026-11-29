@extends('layouts.app')
@section('title', 'Kalender Akademik')
@section('breadcrumb') <span>Informasi</span> <span class="sep">/</span> <span class="current">Kalender Akademik</span> @endsection

@section('content')
@php $isAdmin = session('user_data.role') === 'admin'; @endphp

<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Kalender Akademik</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Jadwal & kegiatan akademik tahunan</p>
    </div>
    @if($isAdmin)
    <div class="card-toolbar-actions">
        <button class="btn btn--primary" onclick="openModal('modalKalender');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kegiatan
        </button>
    </div>
    @endif
</div>

<div class="grid">
    {{-- Mini kalender --}}
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow" id="calMonthLabel">—</span>
                <h3 class="card-title">Kalender Bulan Ini</h3>
            </div>
            <div style="display:flex;gap:4px">
                <button class="btn btn--ghost btn--sm btn--icon" onclick="prevMonth()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button class="btn btn--ghost btn--sm btn--icon" onclick="nextMonth()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>
        <div id="miniCal"></div>
    </div>

    {{-- Daftar kegiatan --}}
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Semua Kegiatan</span>
                <h3 class="card-title">Daftar Kegiatan</h3>
            </div>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead><tr><th>Judul</th><th>Tanggal Mulai</th><th>Selesai</th>@if($isAdmin)<th>Aksi</th>@endif</tr></thead>
                <tbody id="tbodyKalender">
                    <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--t-muted)">Memuat…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($isAdmin)
<div class="modal-overlay" id="modalKalender">
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <h3 id="modalKalTitle">Tambah Kegiatan</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalKalender')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitKalender(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="kegiatanId">
                <div class="form-grp">
                    <label class="field-label">Judul Kegiatan <span class="req">*</span></label>
                    <input class="input" type="text" id="judul_kegiatan" required maxlength="255">
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Tanggal Mulai <span class="req">*</span></label>
                        <input class="input" type="date" id="tgl_mulai" required>
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Tanggal Selesai</label>
                        <input class="input" type="date" id="tgl_selesai">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Warna</label>
                        <input class="input" type="color" id="warna_acara" value="#2563eb">
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Keterangan</label>
                        <input class="input" type="text" id="kal_ket">
                    </div>
                </div>
                <div class="field-err" id="errKalender"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalKalender')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanKalender">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const isAdmin = {{ $isAdmin ? 'true' : 'false' }};
let allEvents = [];
let calDate   = new Date();

const NAMA_BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const NAMA_HARI  = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

async function loadKalender() {
    const res = await apiFetch('/api/kalender');
    allEvents = await res.json();
    renderTable();
    renderMiniCal();
}

function renderTable() {
    const tbody = document.getElementById('tbodyKalender');
    if (!allEvents.length) {
        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:24px;color:var(--t-muted)">Belum ada kegiatan.</td></tr>`;
        return;
    }
    tbody.innerHTML = allEvents.map(e => `
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="display:inline-block;width:3px;height:28px;border-radius:3px;background:${e.backgroundColor};flex-shrink:0"></span>
                    <span style="font-weight:600;color:var(--t-base)">${e.title}</span>
                </div>
            </td>
            <td style="font-size:12px">${new Date(e.start).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})}</td>
            <td style="font-size:12px;color:var(--t-muted)">${e.end ? new Date(e.end).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'}) : '—'}</td>
            ${isAdmin ? `<td>
                <div class="data-cell-actions">
                    <button class="btn--icon" onclick='editKalender(${JSON.stringify(e).replace(/'/g,"&#39;")})'>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" onclick="deleteKalender(${e.id})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </div>
            </td>` : ''}
        </tr>
    `).join('');
}

function renderMiniCal() {
    const year  = calDate.getFullYear();
    const month = calDate.getMonth();
    const days  = new Date(year, month+1, 0).getDate();
    const first = new Date(year, month, 1).getDay();
    const today = new Date();

    document.getElementById('calMonthLabel').textContent = `${NAMA_BULAN[month]} ${year}`;

    const evMap = {};
    allEvents.forEach(ev => {
        const d = ev.start;
        if (!evMap[d]) evMap[d] = [];
        evMap[d].push(ev);
    });

    let html = `<div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-top:4px">`;
    NAMA_HARI.forEach(h => {
        html += `<div style="text-align:center;font-family:'JetBrains Mono',monospace;font-size:9px;letter-spacing:.1em;color:var(--t-light);padding:4px 0;text-transform:uppercase">${h}</div>`;
    });
    for (let i = 0; i < first; i++) html += `<div></div>`;
    for (let d = 1; d <= days; d++) {
        const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const evs     = evMap[dateStr] ?? [];
        const isToday = d === today.getDate() && month === today.getMonth() && year === today.getFullYear();
        html += `<div style="text-align:center;border-radius:8px;padding:4px 2px;cursor:default;${isToday?'background:var(--primary);color:#fff;font-weight:700':''}" title="${evs.map(e=>e.title).join(', ')}">
            <span style="font-size:12px">${d}</span>
            ${evs.length ? `<div style="display:flex;justify-content:center;gap:2px;margin-top:2px">${evs.slice(0,3).map(e=>`<span style="display:inline-block;width:5px;height:5px;border-radius:50%;background:${isToday?'#fff':e.backgroundColor}"></span>`).join('')}</div>` : ''}
        </div>`;
    }
    html += `</div>`;
    document.getElementById('miniCal').innerHTML = html;
}

function prevMonth() { calDate.setMonth(calDate.getMonth()-1); renderMiniCal(); }
function nextMonth() { calDate.setMonth(calDate.getMonth()+1); renderMiniCal(); }

function resetForm() {
    document.getElementById('kegiatanId').value = '';
    document.getElementById('judul_kegiatan').value = '';
    document.getElementById('tgl_mulai').value = '';
    document.getElementById('tgl_selesai').value = '';
    document.getElementById('warna_acara').value = '#2563eb';
    document.getElementById('kal_ket').value = '';
    document.getElementById('errKalender').textContent = '';
    document.getElementById('modalKalTitle').textContent = 'Tambah Kegiatan';
}

let editId = null;
function editKalender(e) {
    editId = e.id;
    document.getElementById('modalKalTitle').textContent = 'Edit Kegiatan';
    document.getElementById('kegiatanId').value = e.id;
    document.getElementById('judul_kegiatan').value = e.title;
    document.getElementById('tgl_mulai').value = e.start;
    document.getElementById('tgl_selesai').value = e.end ?? '';
    document.getElementById('warna_acara').value = e.backgroundColor;
    document.getElementById('kal_ket').value = e.extendedProps?.keterangan ?? '';
    document.getElementById('errKalender').textContent = '';
    openModal('modalKalender');
}

async function submitKalender(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanKalender');
    btn.disabled = true;
    const body = {
        judul_kegiatan:  document.getElementById('judul_kegiatan').value,
        tanggal_mulai:   document.getElementById('tgl_mulai').value,
        tanggal_selesai: document.getElementById('tgl_selesai').value || null,
        warna_acara:     document.getElementById('warna_acara').value,
        keterangan:      document.getElementById('kal_ket').value || null,
    };
    const res  = await apiFetch(editId ? `/api/kalender/${editId}` : '/api/kalender', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errKalender').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalKalender');
    loadKalender();
}

async function deleteKalender(id) {
    if (!confirm('Hapus kegiatan ini?')) return;
    const res = await apiFetch(`/api/kalender/${id}`, { method:'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadKalender();
}

loadKalender();
</script>
@endpush
