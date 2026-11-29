@extends('layouts.app')
@section('title', 'Mata Pelajaran')
@section('breadcrumb') <span>Master Data</span> <span class="sep">/</span> <span class="current">Mata Pelajaran</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Mata Pelajaran</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Kelola daftar mata pelajaran</p>
    </div>
    @if(session('user_data.role') === 'admin')
    <div class="card-toolbar-actions">
        <button class="btn btn--primary" onclick="openModal('modalMapel');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Mapel
        </button>
    </div>
    @endif
</div>

<div class="card">
    <div class="data-toolbar">
        <div class="data-toolbar-left">
            <div class="input-icon" style="flex:1;max-width:280px">
                <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                <input class="input" type="text" id="searchInput" placeholder="Cari kode / nama…">
            </div>
        </div>
        <div id="infoTotal" style="color:var(--t-muted);font-size:12px"></div>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>#</th><th>Kode</th><th>Nama Mata Pelajaran</th><th>Aksi</th></tr></thead>
            <tbody id="tbodyMapel">
                <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
</div>

@if(session('user_data.role') === 'admin')
<div class="modal-overlay" id="modalMapel">
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <h3 id="modalMapelTitle">Tambah Mata Pelajaran</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalMapel')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitMapel(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="mapelId">
                <div class="form-grp">
                    <label class="field-label">Kode Mapel <span class="req">*</span></label>
                    <input class="input" type="text" id="kode_mapel" required maxlength="20" placeholder="e.g. MTK">
                </div>
                <div class="form-grp">
                    <label class="field-label">Nama Mata Pelajaran <span class="req">*</span></label>
                    <input class="input" type="text" id="nama_mapel" required maxlength="100">
                </div>
                <div class="field-err" id="errMapel"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalMapel')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanMapel">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
let editId = null;
const isAdmin = '{{ session("user_data.role") }}' === 'admin';

async function loadMapel() {
    const search = document.getElementById('searchInput').value;
    const res    = await apiFetch('/api/mata-pelajaran?search=' + encodeURIComponent(search));
    const data   = await res.json();
    const tbody  = document.getElementById('tbodyMapel');

    document.getElementById('infoTotal').textContent = `${data.length} mata pelajaran`;

    if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:32px;color:var(--t-muted)">Belum ada mata pelajaran.</td></tr>`;
        return;
    }

    tbody.innerHTML = data.map((m, i) => `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td><span style="background:var(--primary-soft);color:var(--primary);font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:600;padding:3px 10px;border-radius:6px">${m.kode_mapel}</span></td>
            <td style="font-weight:600;color:var(--t-base)">${m.nama_mapel}</td>
            <td>
                <div class="data-cell-actions">
                    ${isAdmin ? `
                    <button class="btn--icon" onclick='editMapel(${JSON.stringify(m)})' title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" onclick="deleteMapel(${m.id_mapel},'${m.nama_mapel.replace(/'/g,"\\'")}')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                    ` : '<span style="color:var(--t-light);font-size:11px">—</span>'}
                </div>
            </td>
        </tr>
    `).join('');
}

function resetForm() {
    editId = null;
    document.getElementById('modalMapelTitle').textContent = 'Tambah Mata Pelajaran';
    document.getElementById('mapelId').value = '';
    document.getElementById('kode_mapel').value = '';
    document.getElementById('nama_mapel').value = '';
    document.getElementById('errMapel').textContent = '';
}

function editMapel(m) {
    editId = m.id_mapel;
    document.getElementById('modalMapelTitle').textContent = 'Edit Mata Pelajaran';
    document.getElementById('mapelId').value = m.id_mapel;
    document.getElementById('kode_mapel').value = m.kode_mapel;
    document.getElementById('nama_mapel').value = m.nama_mapel;
    document.getElementById('errMapel').textContent = '';
    openModal('modalMapel');
}

async function submitMapel(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanMapel');
    btn.disabled = true;
    const body = { kode_mapel: document.getElementById('kode_mapel').value, nama_mapel: document.getElementById('nama_mapel').value };
    const res  = await apiFetch(editId ? `/api/mata-pelajaran/${editId}` : '/api/mata-pelajaran', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errMapel').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalMapel');
    loadMapel();
}

async function deleteMapel(id, nama) {
    if (!confirm(`Hapus mata pelajaran "${nama}"?`)) return;
    const res = await apiFetch(`/api/mata-pelajaran/${id}`, { method: 'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadMapel();
}

loadMapel();
let st;
document.getElementById('searchInput').addEventListener('input', () => { clearTimeout(st); st = setTimeout(loadMapel, 400); });
</script>
@endpush
