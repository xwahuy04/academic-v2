@extends('layouts.app')
@section('title', 'Data Kelas')
@section('breadcrumb') <span>Master Data</span> <span class="sep">/</span> <span class="current">Kelas</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Data Kelas</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Kelola rombongan belajar & wali kelas</p>
    </div>
    @if(session('user_data.role') === 'admin')
    <div class="card-toolbar-actions">
        <button class="btn btn--primary" onclick="openModal('modalKelas');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kelas
        </button>
    </div>
    @endif
</div>

<div class="card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Nama Kelas</th><th>Tahun Ajaran</th><th>Wali Kelas</th><th>Jumlah Siswa</th><th>Aksi</th></tr>
            </thead>
            <tbody id="tbodyKelas">
                <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
</div>

@if(session('user_data.role') === 'admin')
<div class="modal-overlay" id="modalKelas">
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <h3 id="modalKelasTitle">Tambah Kelas</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalKelas')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitKelas(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="kelasId">
                <div class="form-grp">
                    <label class="field-label">Nama Kelas <span class="req">*</span></label>
                    <input class="input" type="text" id="nama_kelas" required maxlength="50" placeholder="e.g. X IPA 1">
                </div>
                <div class="form-grp">
                    <label class="field-label">Tahun Ajaran <span class="req">*</span></label>
                    <input class="input" type="text" id="tahun_ajaran" required maxlength="20" placeholder="e.g. 2024/2025">
                </div>
                <div class="form-grp">
                    <label class="field-label">Wali Kelas</label>
                    <select class="select" id="id_guru_wali">
                        <option value="">— Pilih Wali Kelas —</option>
                    </select>
                </div>
                <div class="field-err" id="errKelas"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalKelas')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanKelas">Simpan</button>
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

async function init() {
    if (isAdmin) {
        const res  = await apiFetch('/api/guru?per_page=200');
        const data = await res.json();
        const sel  = document.getElementById('id_guru_wali');
        (data.data ?? []).forEach(g => {
            const o = document.createElement('option');
            o.value = g.id_guru; o.textContent = g.nama_guru;
            sel.appendChild(o);
        });
    }
    loadKelas();
}

async function loadKelas() {
    const res  = await apiFetch('/api/kelas');
    const data = await res.json();
    const tbody = document.getElementById('tbodyKelas');

    if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--t-muted)">Belum ada kelas.</td></tr>`;
        return;
    }

    tbody.innerHTML = data.map((k, i) => `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-weight:700;color:var(--t-base);font-size:14px">${k.nama_kelas}</td>
            <td><span class="badge">${k.tahun_ajaran}</span></td>
            <td>${k.wali_kelas
                ? `<div style="display:flex;align-items:center;gap:8px">
                    <div style="width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--success),var(--teal));display:grid;place-items:center;font-size:9px;font-weight:700;color:#fff">${k.wali_kelas.split(' ').slice(0,2).map(w=>w[0]).join('')}</div>
                    <span style="font-size:13px">${k.wali_kelas}</span>
                   </div>`
                : '<span style="color:var(--t-light)">Belum ditentukan</span>'}</td>
            <td>
                <div style="display:flex;align-items:center;gap:8px">
                    <div style="width:60px;background:var(--bg-muted);border-radius:999px;height:6px;overflow:hidden">
                        <div style="width:${Math.min(k.jumlah_siswa/40*100,100)}%;height:100%;background:var(--primary);border-radius:999px"></div>
                    </div>
                    <span class="badge primary">${k.jumlah_siswa} siswa</span>
                </div>
            </td>
            <td>
                <div class="data-cell-actions">
                    ${isAdmin ? `
                    <button class="btn--icon" onclick='editKelas(${JSON.stringify(k)})' title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" onclick="deleteKelas(${k.id_kelas},'${k.nama_kelas}')" title="Hapus">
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
    document.getElementById('modalKelasTitle').textContent = 'Tambah Kelas';
    document.getElementById('kelasId').value = '';
    document.getElementById('nama_kelas').value = '';
    document.getElementById('tahun_ajaran').value = '';
    document.getElementById('id_guru_wali').value = '';
    document.getElementById('errKelas').textContent = '';
}

function editKelas(k) {
    editId = k.id_kelas;
    document.getElementById('modalKelasTitle').textContent = 'Edit Kelas';
    document.getElementById('kelasId').value = k.id_kelas;
    document.getElementById('nama_kelas').value = k.nama_kelas;
    document.getElementById('tahun_ajaran').value = k.tahun_ajaran;
    document.getElementById('id_guru_wali').value = k.id_guru_wali ?? '';
    document.getElementById('errKelas').textContent = '';
    openModal('modalKelas');
}

async function submitKelas(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanKelas');
    btn.disabled = true;
    const body = {
        nama_kelas:   document.getElementById('nama_kelas').value,
        tahun_ajaran: document.getElementById('tahun_ajaran').value,
        id_guru_wali: document.getElementById('id_guru_wali').value || null,
    };
    const res  = await apiFetch(editId ? `/api/kelas/${editId}` : '/api/kelas', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errKelas').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalKelas');
    loadKelas();
}

async function deleteKelas(id, nama) {
    if (!confirm(`Hapus kelas "${nama}"?`)) return;
    const res = await apiFetch(`/api/kelas/${id}`, { method: 'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadKelas();
}

init();
</script>
@endpush
