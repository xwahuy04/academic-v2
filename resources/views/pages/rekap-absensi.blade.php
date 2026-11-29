@extends('layouts.app')
@section('title', 'Rekap Absensi')
@section('breadcrumb') <span>Akademik</span> <span class="sep">/</span> <span class="current">Rekap Absensi</span> @endsection

@section('content')
<div class="card" style="margin-bottom:20px">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow">Filter</span>
            <h3 class="card-title">Parameter Rekap</h3>
        </div>
    </div>
    <div class="filter-row">
        <div class="form-grp" style="min-width:160px">
            <label>Kelas</label>
            <select class="select" id="filterKelas"><option value="">— Pilih Kelas —</option></select>
        </div>
        <div class="form-grp">
            <label>Bulan</label>
            <select class="select" id="filterBulan">
                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                <option value="{{ $i+1 }}" {{ now()->month == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-grp">
            <label>Tahun</label>
            <select class="select" id="filterTahun">
                @for($y = now()->year; $y >= now()->year-3; $y--)
                <option value="{{ $y }}" {{ now()->year==$y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="form-grp" style="align-self:flex-end;display:flex;gap:8px">
            <button class="btn btn--primary" onclick="loadRekap()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Tampilkan
            </button>
            <button class="btn btn--ghost" onclick="window.print()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Cetak
            </button>
        </div>
    </div>
</div>

<div class="card" id="cardRekap" style="display:none">
    <div class="card-head">
        <div class="card-title-wrap">
            <span class="eyebrow">Laporan Bulanan</span>
            <h3 class="card-title" id="rekapTitle">Rekap Absensi</h3>
        </div>
        <div style="display:flex;gap:12px;font-size:12px">
            <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--success-soft);border:1px solid var(--success);display:inline-block"></span>H = Hadir</span>
            <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--warning-soft);border:1px solid var(--warning);display:inline-block"></span>S = Sakit</span>
            <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--info-soft);border:1px solid var(--info);display:inline-block"></span>I = Izin</span>
            <span style="display:flex;align-items:center;gap:5px"><span style="width:14px;height:14px;border-radius:3px;background:var(--danger-soft);border:1px solid var(--danger);display:inline-block"></span>A = Alfa</span>
        </div>
    </div>
    <div class="table-scroll">
        <table class="data-table" id="tableRekap" style="font-size:12px">
            <thead id="theadRekap"></thead>
            <tbody id="tbodyRekap"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const NAMA_BULAN = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const BG   = { H:'var(--success-soft)', S:'var(--warning-soft)', I:'var(--info-soft)', A:'var(--danger-soft)' };
const CLR  = { H:'var(--success)', S:'var(--warning)', I:'var(--info)', A:'var(--danger)' };
const MAP  = { Hadir:'H', Sakit:'S', Izin:'I', Alfa:'A' };

async function init() {
    const res  = await apiFetch('/api/kelas');
    const data = await res.json();
    const sel  = document.getElementById('filterKelas');
    data.forEach(k => { const o=document.createElement('option'); o.value=k.nama_kelas; o.textContent=k.nama_kelas; sel.appendChild(o); });
}

async function loadRekap() {
    const kelas = document.getElementById('filterKelas').value;
    const bulan = document.getElementById('filterBulan').value;
    const tahun = document.getElementById('filterTahun').value;
    if (!kelas) { showToast('Pilih kelas terlebih dahulu.','error'); return; }

    const params = new URLSearchParams({ kelas, bulan, tahun });
    const res    = await apiFetch('/api/absensi/rekap?' + params);
    const data   = await res.json();

    document.getElementById('rekapTitle').textContent = `Rekap Absensi — ${kelas} — ${NAMA_BULAN[bulan]} ${tahun}`;

    const tanggalList = data.tanggal_list ?? [];
    const siswaList   = data.data ?? [];

    // Header
    document.getElementById('theadRekap').innerHTML = `
        <tr>
            <th>#</th><th>NIS</th><th>Nama Siswa</th>
            ${tanggalList.map(t => `<th style="text-align:center;min-width:28px">${new Date(t).getDate()}</th>`).join('')}
            <th style="text-align:center;background:var(--success-soft);color:var(--success)">H</th>
            <th style="text-align:center;background:var(--warning-soft);color:var(--warning)">S</th>
            <th style="text-align:center;background:var(--info-soft);color:var(--info)">I</th>
            <th style="text-align:center;background:var(--danger-soft);color:var(--danger)">A</th>
        </tr>`;

    document.getElementById('tbodyRekap').innerHTML = siswaList.map((s, i) => `
        <tr>
            <td style="color:var(--t-muted)">${i+1}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-size:11px">${s.nis}</td>
            <td style="font-weight:600;white-space:nowrap">${s.nama_siswa}</td>
            ${tanggalList.map(t => {
                const kode = s.per_tanggal?.[t] ? MAP[s.per_tanggal[t]] : '';
                return kode
                    ? `<td style="text-align:center;background:${BG[kode]};color:${CLR[kode]};font-weight:700;font-size:11px">${kode}</td>`
                    : `<td style="text-align:center;color:var(--border)">·</td>`;
            }).join('')}
            <td style="text-align:center;font-weight:700;background:var(--success-soft);color:var(--success)">${s.rekap.H}</td>
            <td style="text-align:center;font-weight:700;background:var(--warning-soft);color:var(--warning)">${s.rekap.S}</td>
            <td style="text-align:center;font-weight:700;background:var(--info-soft);color:var(--info)">${s.rekap.I}</td>
            <td style="text-align:center;font-weight:700;background:var(--danger-soft);color:var(--danger)">${s.rekap.A}</td>
        </tr>
    `).join('');

    document.getElementById('cardRekap').style.display = 'block';
}

init();
</script>
@endpush
