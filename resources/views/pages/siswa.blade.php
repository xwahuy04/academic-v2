@extends('layouts.app')
@section('title', 'Data Siswa')
@section('breadcrumb') <span>Master Data</span> <span class="sep">/</span> <span class="current">Siswa</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Data Siswa</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Kelola data siswa aktif</p>
    </div>
    @if(session('user_data.role') === 'admin')
    <div class="card-toolbar-actions">
        <button class="btn btn--ghost" onclick="openModal('modalImport')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Import CSV
        </button>
        <button class="btn btn--primary" onclick="openModal('modalSiswa');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Siswa
        </button>
    </div>
    @endif
</div>

<div class="card">
    <div class="data-toolbar">
        <div class="data-toolbar-left">
            <div class="input-icon" style="flex:1;max-width:280px">
                <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                <input class="input" type="text" id="searchInput" placeholder="Cari nama / NIS…">
            </div>
            <select class="select" id="filterKelas" style="width:160px">
                <option value="">Semua Kelas</option>
            </select>
        </div>
        <div id="infoTotal" style="color:var(--t-muted);font-size:12px"></div>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>JK</th>
                    <th>Tgl Lahir</th>
                    <th>Nama Wali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbodySiswa">
                <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>

    <div class="data-foot" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border-soft)">
        <div id="paginationInfo" class="data-foot-info"></div>
        <div class="pager" id="pagerSiswa"></div>
    </div>
</div>

{{-- Modal Tambah/Edit --}}
<div class="modal-overlay" id="modalSiswa">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalSiswaTitle">Tambah Siswa</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalSiswa')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="formSiswa" onsubmit="submitSiswa(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="siswaId">
                <div class="form-row">
                    <div class="form-grp">
                        <label>NIS <span class="req">*</span></label>
                        <input class="input" type="text" id="nis" required maxlength="20">
                    </div>
                    <div class="form-grp">
                        <label>Nama Siswa <span class="req">*</span></label>
                        <input class="input" type="text" id="nama_siswa" required maxlength="100">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label>Kelas <span class="req">*</span></label>
                        <input class="input" type="text" id="kelas_siswa" required maxlength="20" placeholder="X IPA 1">
                    </div>
                    <div class="form-grp">
                        <label>Jenis Kelamin <span class="req">*</span></label>
                        <select class="select" id="jenis_kelamin" required>
                            <option value="">— Pilih —</option>
                            <option>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label>Tanggal Lahir</label>
                        <input class="input" type="date" id="tanggal_lahir">
                    </div>
                    <div class="form-grp">
                        <label>Nama Wali</label>
                        <input class="input" type="text" id="nama_wali" maxlength="100">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label>Telepon Wali</label>
                        <input class="input" type="text" id="telepon_wali" maxlength="20">
                    </div>
                    <div class="form-grp">
                        <label>Alamat</label>
                        <input class="input" type="text" id="alamat">
                    </div>
                </div>
                <div class="field-err" id="errSiswa"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalSiswa')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanSiswa">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Import --}}
<div class="modal-overlay" id="modalImport">
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <h3>Import CSV</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalImport')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="formImport" onsubmit="submitImport(event)">
            <div class="modal-body-inner">
                <div class="alert info" style="margin-bottom:14px">
                    <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                    <div class="body">Kolom CSV: <code>nis, nama_siswa, kelas, jenis_kelamin, tanggal_lahir, alamat, nama_wali, telepon_wali</code></div>
                </div>
                <div class="form-grp">
                    <label>File CSV <span class="req">*</span></label>
                    <input class="input" type="file" id="csvFile" accept=".csv,.txt" required>
                </div>
                <div class="field-err" id="errImport"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalImport')">Batal</button>
                <button type="submit" class="btn btn--primary">Upload</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let editId = null;

async function loadKelasFilter() {
    const res  = await apiFetch('/api/kelas');
    const data = await res.json();
    const sel  = document.getElementById('filterKelas');
    data.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k.nama_kelas; opt.textContent = k.nama_kelas;
        sel.appendChild(opt);
    });
}

async function loadSiswa(page = 1) {
    currentPage = page;
    const search = document.getElementById('searchInput').value;
    const kelas  = document.getElementById('filterKelas').value;
    const params = new URLSearchParams({ page, per_page: 20, search, kelas });
    const res    = await apiFetch('/api/siswa?' + params);
    const data   = await res.json();

    const tbody = document.getElementById('tbodySiswa');
    if (!data.data?.length) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--t-muted)">Tidak ada data siswa.</td></tr>`;
        document.getElementById('infoTotal').textContent = '';
        document.getElementById('pagerSiswa').innerHTML = '';
        return;
    }

    const isAdmin = '{{ session("user_data.role") }}' === 'admin';
    tbody.innerHTML = data.data.map((s, i) => `
        <tr>
            <td style="color:var(--t-muted)">${(page-1)*20+i+1}</td>
            <td><span style="font-family:'JetBrains Mono',monospace;font-size:12px">${s.nis}</span></td>
            <td class="data-cell-user">
                <div class="av" style="background:linear-gradient(135deg,var(--primary),var(--purple));color:#fff;border-radius:50%;width:30px;height:30px;display:grid;place-items:center;font-size:11px;font-weight:600;flex-shrink:0">
                    ${s.nama_siswa.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase()}
                </div>
                <div class="data-cell-user-meta">
                    <div class="data-cell-user-name">${s.nama_siswa}</div>
                </div>
            </td>
            <td><span class="badge primary">${s.kelas}</span></td>
            <td>${s.jenis_kelamin === 'Laki-laki' ? '♂' : '♀'} ${s.jenis_kelamin}</td>
            <td style="color:var(--t-muted);font-size:12px">${s.tanggal_lahir ? new Date(s.tanggal_lahir).toLocaleDateString('id-ID') : '—'}</td>
            <td style="color:var(--t-muted)">${s.nama_wali ?? '—'}</td>
            <td>
                <div class="data-cell-actions">
                    ${isAdmin ? `
                    <button class="btn--icon" title="Edit" onclick='editSiswa(${JSON.stringify(s)})'>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" title="Hapus" onclick="deleteSiswa(${s.id_siswa},'${s.nama_siswa.replace(/'/g,"\\'")}')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                    ` : '<span style="color:var(--t-light);font-size:11px">—</span>'}
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('infoTotal').textContent = `${data.total} siswa ditemukan`;
    renderPager(data.current_page, data.last_page, 'loadSiswa', 'pagerSiswa');
}

function resetForm() {
    editId = null;
    document.getElementById('modalSiswaTitle').textContent = 'Tambah Siswa';
    document.getElementById('formSiswa').reset();
    document.getElementById('errSiswa').textContent = '';
    document.getElementById('siswaId').value = '';
}

function editSiswa(s) {
    editId = s.id_siswa;
    document.getElementById('modalSiswaTitle').textContent = 'Edit Siswa';
    document.getElementById('siswaId').value     = s.id_siswa;
    document.getElementById('nis').value         = s.nis;
    document.getElementById('nama_siswa').value  = s.nama_siswa;
    document.getElementById('kelas_siswa').value = s.kelas;
    document.getElementById('jenis_kelamin').value = s.jenis_kelamin;
    document.getElementById('tanggal_lahir').value = s.tanggal_lahir?.substring(0,10) ?? '';
    document.getElementById('nama_wali').value   = s.nama_wali ?? '';
    document.getElementById('telepon_wali').value= s.telepon_wali ?? '';
    document.getElementById('alamat').value      = s.alamat ?? '';
    document.getElementById('errSiswa').textContent = '';
    openModal('modalSiswa');
}

async function submitSiswa(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanSiswa');
    btn.disabled = true;
    const body = {
        nis: document.getElementById('nis').value,
        nama_siswa: document.getElementById('nama_siswa').value,
        kelas: document.getElementById('kelas_siswa').value,
        jenis_kelamin: document.getElementById('jenis_kelamin').value,
        tanggal_lahir: document.getElementById('tanggal_lahir').value || null,
        nama_wali: document.getElementById('nama_wali').value || null,
        telepon_wali: document.getElementById('telepon_wali').value || null,
        alamat: document.getElementById('alamat').value || null,
    };
    const res  = await apiFetch(editId ? `/api/siswa/${editId}` : '/api/siswa', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errSiswa').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalSiswa');
    loadSiswa(currentPage);
}

async function deleteSiswa(id, nama) {
    if (!confirm(`Hapus siswa "${nama}"?`)) return;
    const res = await apiFetch(`/api/siswa/${id}`, { method: 'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadSiswa(currentPage);
}

async function submitImport(e) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('file', document.getElementById('csvFile').files[0]);
    const res  = await apiFetch('/api/siswa/import', { method: 'POST', body: fd });
    const data = await res.json();
    if (!res.ok) { document.getElementById('errImport').textContent = data.message ?? 'Gagal.'; return; }
    showToast(data.message);
    closeModal('modalImport');
    loadSiswa(1);
}

loadKelasFilter();
loadSiswa(1);
let searchTimer;
document.getElementById('searchInput').addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(() => loadSiswa(1), 400); });
document.getElementById('filterKelas').addEventListener('change', () => loadSiswa(1));
</script>
@endpush
