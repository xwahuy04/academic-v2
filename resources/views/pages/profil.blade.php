@extends('layouts.app')
@section('title', 'Profil Saya')
@section('breadcrumb') <span class="current">Profil Saya</span> @endsection

@section('content')
@php $user = session('user_data', []); @endphp

<div class="grid">
    {{-- Kartu info --}}
    <div class="col-6 card" style="text-align:center">
        <div class="card-head">
            <div class="card-title-wrap">
                <h3 class="card-title">Informasi Akun</h3>
            </div>
        </div>
        <div style="padding:12px 0 24px">
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--purple));display:grid;place-items:center;margin:0 auto 12px;color:#fff;font-size:28px;font-weight:700">
                {{ session('user_data.inisial', 'U') }}
            </div>
            <h3 style="margin:0 0 4px;font-family:'Inter Tight',sans-serif;font-size:18px;color:var(--t-base)">{{ $user['nama_lengkap'] ?? '—' }}</h3>
            <span class="badge primary" style="font-size:12px">{{ ucfirst($user['role'] ?? '—') }}</span>

            @if(!empty($user['guru']))
            <div style="margin-top:20px;text-align:left;border-top:1px solid var(--border-soft);padding-top:16px">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft)">
                    <span style="color:var(--t-muted);font-size:13px">NIP</span>
                    <span style="font-weight:600;font-family:'JetBrains Mono',monospace;font-size:12px">{{ $user['guru']['nip'] ?? '—' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft)">
                    <span style="color:var(--t-muted);font-size:13px">Mapel Diampu</span>
                    <span style="font-weight:600;font-size:13px">{{ $user['guru']['mata_pelajaran_diampu'] ?? '—' }}</span>
                </div>
                @if($user['guru']['is_wali_kelas'])
                <div style="display:flex;justify-content:space-between;padding:8px 0">
                    <span style="color:var(--t-muted);font-size:13px">Wali Kelas</span>
                    <span class="badge primary">{{ $user['guru']['kelas_wali'] }}</span>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Form edit --}}
    <div class="col-6 card">
        <div class="card-head">
            <div class="card-title-wrap">
                <h3 class="card-title">Edit Profil</h3>
            </div>
        </div>
        <form onsubmit="submitProfil(event)">
            <div class="form-grp">
                <label class="field-label">Nama Lengkap <span class="req">*</span></label>
                <input class="input" type="text" id="nama_lengkap" required value="{{ $user['nama_lengkap'] ?? '' }}" maxlength="100">
            </div>
            <div class="form-grp">
                <label class="field-label">Foto Profil</label>
                <input class="input" type="file" id="foto_profil" accept="image/png,image/jpeg">
                <span class="field-help">Format JPG/PNG, maksimal 2MB</span>
            </div>

            <div class="form-divider">Ganti Password <small style="font-weight:400;color:var(--t-muted)">(isi jika ingin mengubah)</small></div>

            <div class="form-grp">
                <label class="field-label">Password Lama</label>
                <input class="input" type="password" id="password_lama">
            </div>
            <div class="form-row">
                <div class="form-grp">
                    <label class="field-label">Password Baru</label>
                    <input class="input" type="password" id="password_baru">
                </div>
                <div class="form-grp">
                    <label class="field-label">Konfirmasi Password</label>
                    <input class="input" type="password" id="password_baru_confirmation">
                </div>
            </div>

            <div class="field-err" id="profilError"></div>
            <div class="alert success" id="profilSuccess" style="display:none;margin-bottom:12px">
                <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
                <div class="body" id="profilSuccessMsg"></div>
            </div>

            <div class="form-actions">
                <div class="spacer"></div>
                <button type="submit" class="btn btn--primary" id="btnSimpanProfil">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function submitProfil(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanProfil');
    btn.disabled = true;
    document.getElementById('profilError').textContent = '';
    document.getElementById('profilSuccess').style.display = 'none';

    const fd = new FormData();
    fd.append('nama_lengkap', document.getElementById('nama_lengkap').value);
    const passLama  = document.getElementById('password_lama').value;
    const passBaru  = document.getElementById('password_baru').value;
    const passKonfirm = document.getElementById('password_baru_confirmation').value;
    if (passLama)  fd.append('password_lama', passLama);
    if (passBaru)  { fd.append('password_baru', passBaru); fd.append('password_baru_confirmation', passKonfirm); }
    const foto = document.getElementById('foto_profil').files[0];
    if (foto) fd.append('foto_profil', foto);

    const res  = await apiFetch('/api/profil', { method:'POST', body: fd });
    const data = await res.json();
    btn.disabled = false;

    if (!res.ok) {
        document.getElementById('profilError').textContent = data.errors ? Object.values(data.errors).flat().join(' ') : data.message;
        return;
    }
    document.getElementById('profilSuccessMsg').textContent = data.message;
    document.getElementById('profilSuccess').style.display = 'grid';
    showToast(data.message);
}
</script>
@endpush
