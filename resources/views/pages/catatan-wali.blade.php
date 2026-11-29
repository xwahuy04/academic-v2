@extends('layouts.app')
@section('title', 'Jurnal Wali Kelas')
@section('breadcrumb') <span>Wali Kelas</span> <span class="sep">/</span> <span class="current">Jurnal Catatan</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Jurnal Wali Kelas</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Catatan perkembangan siswa</p>
    </div>
    <div class="card-toolbar-actions">
        <select class="select" id="filterSiswa" style="width:200px" onchange="loadCatatan()">
            <option value="">— Semua Siswa —</option>
        </select>
        <button class="btn btn--primary" onclick="openModal('modalCatatan');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Catatan
        </button>
    </div>
</div>

<div class="card">
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>#</th><th>Tanggal</th><th>Nama Siswa</th><th>Jenis</th><th>Isi Catatan</th><th>Aksi</th></tr></thead>
            <tbody id="tbodyCatatan">
                <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
    <div class="data-foot" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border-soft)">
        <div id="catatanInfo" class="data-foot-info"></div>
        <div class="pager" id="pagerCatatan"></div>
    </div>
</div>

<div class="modal-overlay" id="modalCatatan">
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <h3>Tambah Catatan</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalCatatan')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitCatatan(event)">
            <div class="modal-body-inner">
                <div class="form-grp">
                    <label class="field-label">Siswa <span class="req">*</span></label>
                    <select class="select" id="id_siswa_cat" required><option value="">— Pilih Siswa —</option></select>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Tanggal <span class="req">*</span></label>
                        <input class="input" type="date" id="tgl_catatan" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Jenis <span class="req">*</span></label>
                        <select class="select" id="jenis_catatan" required>
                            <option value="Positif">✅ Positif</option>
                            <option value="Negatif">⚠️ Negatif</option>
                            <option value="Umum">📝 Umum</option>
                        </select>
                    </div>
                </div>
                <div class="form-grp">
                    <label class="field-label">Isi Catatan <span class="req">*</span></label>
                    <textarea class="textarea" id="isi_catatan" required rows="4"></textarea>
                </div>
                <div class="field-err" id="errCatatan"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalCatatan')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanCatatan">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const JENIS_BADGE = { Positif: 'success', Negatif: 'danger', Umum: 'info' };

async function init() {
    const res  = await apiFetch('/api/wali-kelas');
    if (!res.ok) return;
    const data = await res.json();
    const siswa = data.siswa ?? [];

    const selF = document.getElementById('filterSiswa');
    const selC = document.getElementById('id_siswa_cat');
    siswa.forEach(s => {
        const o1 = new Option(s.nama_siswa, s.id_siswa);
        const o2 = new Option(s.nama_siswa, s.id_siswa);
        selF.appendChild(o1);
        selC.appendChild(o2);
    });

    loadCatatan();
}

async function loadCatatan(page = 1) {
    const id_siswa = document.getElementById('filterSiswa').value;
    const params   = new URLSearchParams({ page });
    if (id_siswa) params.append('id_siswa', id_siswa);

    const res  = await apiFetch('/api/wali-kelas/catatan?' + params);
    const data = await res.json();

    const tbody = document.getElementById('tbodyCatatan');
    if (!data.data?.length) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--t-muted)">Tidak ada catatan.</td></tr>`;
        document.getElementById('catatanInfo').textContent = '';
        document.getElementById('pagerCatatan').innerHTML = '';
        return;
    }

    tbody.innerHTML = data.data.map((c, i) => `
        <tr>
            <td style="color:var(--t-muted)">${(page-1)*20+i+1}</td>
            <td style="font-size:12px;white-space:nowrap">${c.tanggal_catatan}</td>
            <td style="font-weight:600">${c.nama_siswa}</td>
            <td><span class="badge ${JENIS_BADGE[c.jenis_catatan]}">${c.jenis_catatan}</span></td>
            <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--t-muted)">${c.isi_catatan}</td>
            <td>
                <div class="data-cell-actions">
                    <button class="btn--icon" onclick="deleteCatatan(${c.id_catatan})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('catatanInfo').textContent = `${data.total} catatan`;
    renderPager(data.current_page, data.last_page, 'loadCatatan', 'pagerCatatan');
}

function resetForm() {
    document.getElementById('id_siswa_cat').value = '';
    document.getElementById('tgl_catatan').value  = '{{ now()->format("Y-m-d") }}';
    document.getElementById('jenis_catatan').value = 'Positif';
    document.getElementById('isi_catatan').value   = '';
    document.getElementById('errCatatan').textContent = '';
}

async function submitCatatan(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanCatatan');
    btn.disabled = true;
    const body = {
        id_siswa:        document.getElementById('id_siswa_cat').value,
        tanggal_catatan: document.getElementById('tgl_catatan').value,
        jenis_catatan:   document.getElementById('jenis_catatan').value,
        isi_catatan:     document.getElementById('isi_catatan').value,
    };
    const res  = await apiFetch('/api/wali-kelas/catatan', { method:'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errCatatan').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalCatatan');
    loadCatatan();
}

async function deleteCatatan(id) {
    if (!confirm('Hapus catatan ini?')) return;
    const res = await apiFetch(`/api/wali-kelas/catatan/${id}`, { method:'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadCatatan();
}

init();
</script>
@endpush
