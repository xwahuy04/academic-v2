@extends('layouts.app')
@section('title', 'Agenda Mengajar')
@section('breadcrumb') <span>Akademik</span> <span class="sep">/</span> <span class="current">Agenda Mengajar</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Agenda Mengajar</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Jurnal kegiatan belajar mengajar harian</p>
    </div>
    <div class="card-toolbar-actions">
        <input class="input" type="month" id="filterBulan" value="{{ now()->format('Y-m') }}" style="width:160px" onchange="loadAgenda()">
        <button class="btn btn--primary" onclick="openModal('modalAgenda');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Agenda
        </button>
    </div>
</div>

<div class="card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Tanggal</th><th>Jam ke-</th><th>Kelas</th><th>Mata Pelajaran</th><th>Pokok Bahasan</th><th>Jenis</th><th>Guru</th><th>Aksi</th></tr>
            </thead>
            <tbody id="tbodyAgenda">
                <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
    <div class="data-foot" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border-soft)">
        <div id="agendaInfo" class="data-foot-info"></div>
        <div class="pager" id="pagerAgenda"></div>
    </div>
</div>

<div class="modal-overlay" id="modalAgenda">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalAgendaTitle">Tambah Agenda Mengajar</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalAgenda')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitAgenda(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="agendaId">
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Tanggal <span class="req">*</span></label>
                        <input class="input" type="date" id="tgl_agenda" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Jam ke- <span class="req">*</span></label>
                        <input class="input" type="text" id="jam_ke" required maxlength="20" placeholder="e.g. 1-2">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Kelas <span class="req">*</span></label>
                        <input class="input" type="text" id="ag_kelas" required maxlength="50">
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Mata Pelajaran <span class="req">*</span></label>
                        <input class="input" type="text" id="ag_mapel" required maxlength="100">
                    </div>
                </div>
                <div class="form-grp">
                    <label class="field-label">Pokok Bahasan <span class="req">*</span></label>
                    <textarea class="textarea" id="pokok_bahasan" required rows="2"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-grp">
                        <label class="field-label">Jenis Pertemuan</label>
                        <select class="select" id="jenis_pertemuan">
                            <option>Tatap Muka</option>
                            <option>Online</option>
                            <option>Praktikum</option>
                        </select>
                    </div>
                    <div class="form-grp">
                        <label class="field-label">Absensi Ringkas</label>
                        <input class="input" type="text" id="absensi_ringkas" placeholder="H:30 S:1 I:0 A:1">
                    </div>
                </div>
                <div class="form-grp">
                    <label class="field-label">Keterangan</label>
                    <textarea class="textarea" id="ag_ket" rows="2"></textarea>
                </div>
                <div class="field-err" id="errAgenda"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalAgenda')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanAgenda">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const USER = @json(session('user_data'));
let editId = null;

const JENIS_BADGE = { 'Tatap Muka':'primary', 'Online':'info', 'Praktikum':'purple' };

async function loadAgenda(page = 1) {
    const val = document.getElementById('filterBulan').value.split('-');
    const params = new URLSearchParams({ bulan: val[1], tahun: val[0], page, per_page: 20 });
    const res  = await apiFetch('/api/agenda?' + params);
    const data = await res.json();

    const tbody = document.getElementById('tbodyAgenda');
    if (!data.data?.length) {
        tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--t-muted)">Tidak ada agenda pada periode ini.</td></tr>`;
        document.getElementById('agendaInfo').textContent = '';
        document.getElementById('pagerAgenda').innerHTML = '';
        return;
    }

    tbody.innerHTML = data.data.map((a, i) => `
        <tr>
            <td style="color:var(--t-muted)">${(page-1)*20+i+1}</td>
            <td style="font-size:12px;white-space:nowrap">${new Date(a.tanggal_agenda).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})}</td>
            <td><span class="badge">${a.jam_ke}</span></td>
            <td><span class="badge primary">${a.kelas}</span></td>
            <td style="font-weight:600">${a.mata_pelajaran}</td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--t-muted)">${a.pokok_bahasan}</td>
            <td><span class="badge ${JENIS_BADGE[a.jenis_pertemuan]||''}">${a.jenis_pertemuan}</span></td>
            <td style="font-size:12px;color:var(--t-muted)">${a.nama_guru ?? '—'}</td>
            <td>
                <div class="data-cell-actions">
                    <button class="btn--icon" onclick='editAgenda(${JSON.stringify(a).replace(/'/g,"&#39;")})'>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn--icon" onclick="deleteAgenda(${a.id_agenda})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('agendaInfo').textContent = `${data.total} agenda`;
    renderPager(data.current_page, data.last_page, 'loadAgenda', 'pagerAgenda');
}

function resetForm() {
    editId = null;
    document.getElementById('modalAgendaTitle').textContent = 'Tambah Agenda Mengajar';
    document.getElementById('agendaId').value = '';
    document.getElementById('tgl_agenda').value = '{{ now()->format("Y-m-d") }}';
    document.getElementById('jam_ke').value = '';
    document.getElementById('ag_kelas').value = USER.guru?.kelas_wali ?? '';
    document.getElementById('ag_mapel').value = USER.guru?.mata_pelajaran_diampu ?? '';
    document.getElementById('pokok_bahasan').value = '';
    document.getElementById('jenis_pertemuan').value = 'Tatap Muka';
    document.getElementById('absensi_ringkas').value = '';
    document.getElementById('ag_ket').value = '';
    document.getElementById('errAgenda').textContent = '';
}

function editAgenda(a) {
    editId = a.id_agenda;
    document.getElementById('modalAgendaTitle').textContent = 'Edit Agenda';
    document.getElementById('agendaId').value = a.id_agenda;
    document.getElementById('tgl_agenda').value = a.tanggal_agenda;
    document.getElementById('jam_ke').value = a.jam_ke;
    document.getElementById('ag_kelas').value = a.kelas;
    document.getElementById('ag_mapel').value = a.mata_pelajaran;
    document.getElementById('pokok_bahasan').value = a.pokok_bahasan;
    document.getElementById('jenis_pertemuan').value = a.jenis_pertemuan;
    document.getElementById('absensi_ringkas').value = a.absensi_ringkas ?? '';
    document.getElementById('ag_ket').value = a.keterangan ?? '';
    document.getElementById('errAgenda').textContent = '';
    openModal('modalAgenda');
}

async function submitAgenda(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanAgenda');
    btn.disabled = true;
    const body = {
        id_guru:        USER.guru?.id_guru,
        tanggal_agenda: document.getElementById('tgl_agenda').value,
        jam_ke:         document.getElementById('jam_ke').value,
        kelas:          document.getElementById('ag_kelas').value,
        mata_pelajaran: document.getElementById('ag_mapel').value,
        pokok_bahasan:  document.getElementById('pokok_bahasan').value,
        jenis_pertemuan:document.getElementById('jenis_pertemuan').value,
        absensi_ringkas:document.getElementById('absensi_ringkas').value || null,
        keterangan:     document.getElementById('ag_ket').value || null,
    };
    const res  = await apiFetch(editId ? `/api/agenda/${editId}` : '/api/agenda', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errAgenda').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalAgenda');
    loadAgenda();
}

async function deleteAgenda(id) {
    if (!confirm('Hapus agenda ini?')) return;
    const res = await apiFetch(`/api/agenda/${id}`, { method:'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadAgenda();
}

loadAgenda();
</script>
@endpush
