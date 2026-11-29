@extends('layouts.app')
@section('title', 'Leger Nilai')
@section('breadcrumb') <span>Wali Kelas</span> <span class="sep">/</span> <span class="current">Leger Nilai</span> @endsection

@section('content')
<div class="card-toolbar">
    <div>
        <h2 style="margin:0;font-family:'Inter Tight',sans-serif;font-size:20px;font-weight:700;color:var(--t-base)">Leger Nilai</h2>
        <p style="margin:4px 0 0;color:var(--t-muted);font-size:13px">Rekapitulasi nilai seluruh mata pelajaran</p>
    </div>
    <div class="card-toolbar-actions">
        <button class="btn btn--ghost" onclick="window.print()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak
        </button>
    </div>
</div>

<div class="card">
    <div class="table-scroll">
        <table class="data-table" id="tableLeger">
            <thead id="theadLeger"></thead>
            <tbody id="tbodyLeger">
                <tr><td style="text-align:center;padding:32px;color:var(--t-muted)">Memuat…</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div style="display:flex;gap:12px;margin-top:12px;font-size:12px">
    <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--success-soft);border:1px solid var(--success);display:inline-block"></span>≥ 75 (Baik)</span>
    <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--warning-soft);border:1px solid var(--warning);display:inline-block"></span>60–74 (Cukup)</span>
    <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--danger-soft);border:1px solid var(--danger);display:inline-block"></span>< 60 (Kurang)</span>
</div>
@endsection

@push('scripts')
<script>
async function loadLeger() {
    const res = await apiFetch('/api/wali-kelas/leger');
    if (res.status === 403) {
        document.getElementById('tbodyLeger').innerHTML = `<tr><td style="text-align:center;padding:32px;color:var(--danger)">Anda bukan wali kelas.</td></tr>`;
        return;
    }
    const data = await res.json();
    const siswaList = data.data ?? [];

    // Kumpulkan nama mapel unik
    const mapelSet = new Set();
    siswaList.forEach(s => s.per_mapel?.forEach(m => mapelSet.add(m.nama_mapel)));
    const mapelList = [...mapelSet];

    // Header
    document.getElementById('theadLeger').innerHTML = `
        <tr>
            <th>#</th><th>NIS</th><th>Nama Siswa</th>
            ${mapelList.map(m => `<th style="text-align:center;min-width:60px">${m}</th>`).join('')}
            <th style="text-align:center;background:var(--primary-soft);color:var(--primary)">Rata-rata</th>
        </tr>`;

    function cellStyle(v) {
        if (v === null) return '';
        if (v >= 75) return `background:var(--success-soft);color:var(--success)`;
        if (v >= 60) return `background:var(--warning-soft);color:var(--warning)`;
        return `background:var(--danger-soft);color:var(--danger)`;
    }

    document.getElementById('tbodyLeger').innerHTML = siswaList.map((s, i) => {
        const nilaiMap = {};
        s.per_mapel?.forEach(m => nilaiMap[m.nama_mapel] = m.rata_rata);
        const vals = mapelList.map(m => nilaiMap[m] ?? null);
        const valid = vals.filter(v => v !== null);
        const avg   = valid.length ? (valid.reduce((a,b)=>a+b,0)/valid.length).toFixed(1) : null;

        return `<tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-size:11px">${s.nis}</td>
            <td style="font-weight:600;white-space:nowrap">${s.nama_siswa}</td>
            ${vals.map(v => v !== null
                ? `<td style="text-align:center;font-weight:700;font-size:12px;${cellStyle(v)}">${v}</td>`
                : `<td style="text-align:center;color:var(--t-light)">—</td>`
            ).join('')}
            <td style="text-align:center;font-weight:700;font-size:13px;background:var(--primary-soft);color:var(--primary)">${avg ?? '—'}</td>
        </tr>`;
    }).join('');
}

loadLeger();
</script>
@endpush
