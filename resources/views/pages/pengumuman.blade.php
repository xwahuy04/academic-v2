@extends('layouts.app')
@section('title', 'Pengumuman')
@section('breadcrumb') <span>Informasi</span> <span class="sep">/</span> <span class="current">Pengumuman</span> @endsection

@section('content')
@php $isAdmin = session('user_data.role') === 'admin'; @endphp

<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Pengumuman</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Informasi & pengumuman sekolah</p>
    </div>
    @if($isAdmin)
    <div class="card-toolbar-actions">
        <button class="btn btn--primary" onclick="openModal('modalPeng');resetForm()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat Pengumuman
        </button>
    </div>
    @endif
</div>

<div id="pengumumanContainer" style="display:flex;flex-direction:column;gap:16px">
    <div class="card"><div style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</div></div>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:12px">
    <div id="pengInfo" style="color:var(--t-muted);font-size:12px"></div>
    <div class="pager" id="pagerPeng"></div>
</div>

@if($isAdmin)
<div class="modal-overlay" id="modalPeng">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalPengTitle">Buat Pengumuman</h3>
            <button class="btn btn--ghost btn--icon btn--sm" onclick="closeModal('modalPeng')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form onsubmit="submitPeng(event)">
            <div class="modal-body-inner">
                <input type="hidden" id="pengId">
                <div class="form-grp">
                    <label class="field-label">Judul <span class="req">*</span></label>
                    <input class="input" type="text" id="peng_judul" required maxlength="255">
                </div>
                <div class="form-grp">
                    <label class="field-label">Isi Pengumuman <span class="req">*</span></label>
                    <textarea class="textarea" id="peng_isi" required rows="6"></textarea>
                </div>
                <div class="field-err" id="errPeng"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn--ghost" onclick="closeModal('modalPeng')">Batal</button>
                <button type="submit" class="btn btn--primary" id="btnSimpanPeng">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const isAdmin = {{ $isAdmin ? 'true' : 'false' }};
let editId = null;

async function loadPengumuman(page = 1) {
    const res  = await apiFetch(`/api/pengumuman?page=${page}&per_page=8`);
    const data = await res.json();
    const container = document.getElementById('pengumumanContainer');

    if (!data.data?.length) {
        container.innerHTML = `<div class="card"><div style="text-align:center;padding:48px;color:var(--t-muted)">Belum ada pengumuman.</div></div>`;
        document.getElementById('pengInfo').textContent = '';
        document.getElementById('pagerPeng').innerHTML = '';
        return;
    }

    container.innerHTML = data.data.map(p => `
        <div class="card" style="gap:0">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px">
                <div>
                    <h3 style="margin:0 0 4px;font-family:'Inter Tight',sans-serif;font-size:16px;font-weight:700;color:var(--t-base)">${p.judul}</h3>
                    <div style="display:flex;align-items:center;gap:10px;color:var(--t-light);font-size:11px;font-family:'JetBrains Mono',monospace">
                        <span>📅 ${p.tanggal_dibuat}</span>
                        <span>·</span>
                        <span>👤 ${p.pembuat ?? '—'}</span>
                    </div>
                </div>
                ${isAdmin ? `<div style="display:flex;gap:4px;flex-shrink:0">
                    <button class="btn btn--ghost btn--sm btn--icon" onclick='editPeng(${JSON.stringify(p).replace(/'/g,"&#39;")})' title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="btn btn--soft-danger btn--sm btn--icon" onclick="deletePeng(${p.id_pengumuman})" title="Hapus">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </div>` : ''}
            </div>
            <div style="color:var(--t-muted);font-size:13.5px;line-height:1.65;white-space:pre-wrap">${p.isi_pengumuman}</div>
        </div>
    `).join('');

    document.getElementById('pengInfo').textContent = `${data.total} pengumuman`;
    renderPager(data.current_page, data.last_page, 'loadPengumuman', 'pagerPeng');
}

function resetForm() {
    editId = null;
    document.getElementById('modalPengTitle').textContent = 'Buat Pengumuman';
    document.getElementById('pengId').value = '';
    document.getElementById('peng_judul').value = '';
    document.getElementById('peng_isi').value = '';
    document.getElementById('errPeng').textContent = '';
}

function editPeng(p) {
    editId = p.id_pengumuman;
    document.getElementById('modalPengTitle').textContent = 'Edit Pengumuman';
    document.getElementById('pengId').value = p.id_pengumuman;
    document.getElementById('peng_judul').value = p.judul;
    document.getElementById('peng_isi').value = p.isi_pengumuman;
    document.getElementById('errPeng').textContent = '';
    openModal('modalPeng');
}

async function submitPeng(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanPeng');
    btn.disabled = true;
    const body = { judul: document.getElementById('peng_judul').value, isi_pengumuman: document.getElementById('peng_isi').value };
    const res  = await apiFetch(editId ? `/api/pengumuman/${editId}` : '/api/pengumuman', { method: editId ? 'PUT' : 'POST', body: JSON.stringify(body) });
    const data = await res.json();
    btn.disabled = false;
    if (!res.ok) { document.getElementById('errPeng').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message; return; }
    showToast(data.message);
    closeModal('modalPeng');
    loadPengumuman();
}

async function deletePeng(id) {
    if (!confirm('Hapus pengumuman ini?')) return;
    const res = await apiFetch(`/api/pengumuman/${id}`, { method:'DELETE' });
    const d   = await res.json();
    showToast(d.message, res.ok ? 'success' : 'error');
    if (res.ok) loadPengumuman();
}

loadPengumuman();
</script>
@endpush
