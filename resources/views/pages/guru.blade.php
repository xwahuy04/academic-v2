@extends('layouts.app')
@section('title', 'Data Guru')
@section('breadcrumb') <span>Master Data</span> <span class="sep">/</span> <span class="current">Guru</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Data Guru</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Kelola data guru & akun pengguna</p>
    </div>
    @if(session('user_data.role') === 'admin')
    <div class="card-toolbar-actions">
        <button class="btn btn--primary" onclick="openModal('modalGuru');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Guru
        </button>
    </div>
    @endif
</div>

<div class="card">
    <div class="data-toolbar">
        <div class="data-toolbar-left">
            <div class="input-icon" style="flex:1;max-width:280px">
                <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                <input class="input" type="text" id="searchInput" placeholder="Cari nama / NIP…">
            </div>
        </div>
        <div id="infoTotal" style="color:var(--t-muted);font-size:12px"></div>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th><th>NIP</th><th>Nama Guru</th><th>Mapel Diampu</th>
                    <th>Telepon</th><th>Username</th><th>Role</th><th>Wali Kelas</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbodyGuru">
                <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
    <div class="data-foot" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border-soft)">
        <div id="paginationInfo" class="data-foot-info"></div>
        <div class="pager" id="pagerGuru"></div>
    </div>
</div>

<div class="modal-overlay" id="modalGuru">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalGuruTitle">Tambah Guru</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalGuru')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitGuru(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="guruId">
                <div class="form-row">
                    <div class="form-grp">
                        <label>NIP <span class="req">*</span></label>
                        <input class="input" type="text" id="nip" required maxlength="30">
                    </div>
                    <div class="form-grp">
                        <label>Nama Guru <span class="req">*</span></label>
                        <input class="input" type="text" id="nama_guru" required maxlength="100">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label>Mapel Diampu</label>
                        <input class="input" type="text" id="mata_pelajaran_diampu" maxlength="100">
                    </div>
                    <div class="form-grp">
                        <label>No. Telepon</label>
                        <input class="input" type="text" id="nomor_telepon" maxlength="20">
                    </div>
                </div>
                <div class="form-divider">Akun Login</div>
                <div class="form-row">
                    <div class="form-grp">
                        <label>Username <span class="req">*</span></label>
                        <input class="input" type="text" id="username" required maxlength="50">
                    </div>
                    <div class="form-grp">
                        <label>Role <span class="req">*</span></label>
                        <select class="select" id="role" required>
                            <option value="guru">Guru</option>
                            <option value="kepsek">Kepala Sekolah</option>
                            <option value="bk">Guru BK</option>
                            <option value="piket">Petugas Piket</option>
                        </select>
                    </div>
                </div>
                <div class="form-grp">
                    <label id="passLabel">Password <span class="req">*</span></label>
                    <input class="input" type="password" id="password" placeholder="Kosongkan jika tidak diubah">
                </div>
                <div class="field-err" id="errGuru"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalGuru')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanGuru">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editId = null;
const isAdmin = '{{ session("user_data.role") }}' === 'admin';

const ROLE_COLORS = { guru:'primary', kepsek:'success', bk:'purple', piket:'warning', admin:'info' };

async function loadGuru(page = 1) {
    const search = document.getElementById('searchInput').value;
    const params = new URLSearchParams({ page, per_page: 20, search });
    const res    = await apiFetch('/api/guru?' + params);
    const data   = await res.json();

    const tbody = document.getElementById('tbodyGuru');
    if (!data.data?.length) {
        tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--t-muted)">Tidak ada data.</td></tr>`;
        return;
    }

    tbody.innerHTML = data.data.map((g, i) => `
        <tr>
            <td style="color:var(--t-muted)">${(page-1)*20+i+1}</td>
            <td><span style="font-family:'JetBrains Mono',monospace;font-size:11px">${g.nip}</span></td>
            <td class="data-cell-user">
                <div class="av" style="background:linear-gradient(135deg,var(--success),var(--teal));color:#fff;border-radius:50%;width:30px;height:30px;display:grid;place-items:center;font-size:11px;font-weight:600;flex-shrink:0">
                    ${g.nama_guru.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase()}
                </div>
                <div class="data-cell-user-meta">
                    <div class="data-cell-user-name">${g.nama_guru}</div>
                </div>
            </td>
            <td style="color:var(--t-muted)">${g.mata_pelajaran_diampu ?? '—'}</td>
            <td style="color:var(--t-muted);font-size:12px">${g.nomor_telepon ?? '—'}</td>
            <td><span style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--t-muted)">${g.username ?? '—'}</span></td>
            <td><span class="badge ${ROLE_COLORS[g.role] ?? ''}">${g.role}</span></td>
            <td>${g.kelas_wali ? `<span class="badge primary">${g.kelas_wali}</span>` : '<span style="color:var(--t-light)">—</span>'}</td>
            <td>
                <div class="data-cell-actions">
                    ${isAdmin ? `
                    <button class="btn--icon" title="Edit" onclick='editGuru(${JSON.stringify(g)})'>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" title="Hapus" onclick="deleteGuru(${g.id_guru},'${g.nama_guru.replace(/'/g,"\\'")}')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                    ` : '<span style="color:var(--t-light);font-size:11px">—</span>'}
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('paginationInfo').textContent = `${data.total} guru`;
    renderPager(data.current_page, data.last_page, 'loadGuru', 'pagerGuru');
}

function resetForm() {
    editId = null;
    document.getElementById('modalGuruTitle').textContent = 'Tambah Guru';
    ['guruId','nip','nama_guru','mata_pelajaran_diampu','nomor_telepon','username','password'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('role').value = 'guru';
    document.getElementById('passLabel').innerHTML = 'Password <span class="req">*</span>';
    document.getElementById('errGuru').textContent = '';
}

function editGuru(g) {
    editId = g.id_guru;
    document.getElementById('modalGuruTitle').textContent = 'Edit Guru';
    document.getElementById('guruId').value = g.id_guru;
    document.getElementById('nip').value    = g.nip;
    document.getElementById('nama_guru').value = g.nama_guru;
    document.getElementById('mata_pelajaran_diampu').value = g.mata_pelajaran_diampu ?? '';
    document.getElementById('nomor_telepon').value = g.nomor_telepon ?? '';
    document.getElementById('username').value = g.username ?? '';
    document.getElementById('password').value = '';
    document.getElementById('role').value = g.role ?? 'guru';
    document.getElementById('passLabel').innerHTML = 'Password <small style="color:var(--t-muted);font-weight:400">(kosongkan jika tidak diubah)</small>';
    document.getElementById('errGuru').textContent = '';
    openModal('modalGuru');
}

async function submitGuru(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanGuru');
    btn.disabled = true;
    const body = {
        nip: document.getElementById('nip').value,
        nama_guru: document.getElementById('nama_guru').value,
        mata_pelajaran_diampu: document.getElementById('mata_pelajaran_diampu').value || null,
        nomor_telepon: document.getElementById('nomor_telepon').value || null,
        username: document.getElementById('username').value,
        role: document.getElementById('role').value,
    };
    const pass = document.getElementById('password').value;
    if (pass) body.password = pass;

    const res  = await apiFetch(editId ? `/api/guru/${editId}` : '/api/guru', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errGuru').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalGuru');
    loadGuru(1);
}

async function deleteGuru(id, nama) {
    if (!confirm(`Hapus guru "${nama}"? Akun login terkait juga akan terhapus.`)) return;
    const res = await apiFetch(`/api/guru/${id}`, { method: 'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadGuru(1);
}

loadGuru(1);
let st;
document.getElementById('searchInput').addEventListener('input', () => { clearTimeout(st); st = setTimeout(() => loadGuru(1), 400); });
</script>
@endpush
