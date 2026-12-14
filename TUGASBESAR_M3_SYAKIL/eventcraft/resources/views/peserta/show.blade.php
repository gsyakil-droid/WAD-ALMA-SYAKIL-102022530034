@extends('peserta.layout')

@section('title', 'Detail Profil Peserta - EventCraft')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Detail Profil Peserta</h1>
      <p class="page-subtitle">Informasi lengkap profil dan biodata registrasi peserta event.</p>
    </div>
    <div style="display:flex; gap:10px;">
      <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-primary btn-sm">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
        </svg>
        <span>Edit Peserta</span>
      </a>
      <a href="{{ route('peserta.index') }}" class="btn btn-secondary btn-sm">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        <span>Kembali ke Daftar</span>
      </a>
    </div>
  </div>

  <div class="form-card" style="padding: 32px;">
    <!-- Profile Header Box -->
    <div class="detail-profile-box" style="display:flex; align-items:center; gap:20px; padding-bottom:24px; border-bottom:1px solid var(--slate-200); margin-bottom:24px;">
      <div class="detail-profile-avatar" style="width:64px; height:64px; border-radius:50%; background:linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.4rem;">
        {{ strtoupper(substr($peserta->nama, 0, 2)) }}
      </div>
      <div>
        <h2 style="font-size: 1.4rem; font-weight: 700; color: var(--slate-900); margin-bottom: 4px;">{{ $peserta->nama }}</h2>
        <div style="font-size: 0.85rem; color: var(--slate-500); display: flex; align-items: center; gap: 10px;">
          <span>ID Registrasi: <strong style="color: var(--slate-800); font-family: monospace;">#{{ $peserta->id }}</strong></span>
          <span>&bull;</span>
          <span>Status: <strong style="color: #059669;">Terdaftar di Database</strong></span>
          <span>&bull;</span>
          <span>Waktu Input: {{ $peserta->created_at ? $peserta->created_at->format('d M Y, H:i') : '-' }}</span>
        </div>
      </div>
    </div>

    <!-- Detail Grid -->
    <div class="detail-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin-bottom:24px;">
      <div class="detail-item" style="background:var(--slate-50); padding:16px; border-radius:var(--radius-md); border:1px solid var(--slate-200);">
        <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--slate-400); font-weight:600; margin-bottom:4px;">Asal Instansi / Kampus</div>
        <div class="detail-item-value" style="font-weight:600; color:var(--slate-800);">{{ $peserta->institution ?: '-' }}</div>
      </div>

      <div class="detail-item" style="background:var(--slate-50); padding:16px; border-radius:var(--radius-md); border:1px solid var(--slate-200);">
        <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--slate-400); font-weight:600; margin-bottom:4px;">Program Studi / Divisi</div>
        <div class="detail-item-value" style="font-weight:600; color:var(--slate-800);">{{ $peserta->department ?: '-' }}</div>
      </div>

      <div class="detail-item" style="background:var(--slate-50); padding:16px; border-radius:var(--radius-md); border:1px solid var(--slate-200);">
        <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--slate-400); font-weight:600; margin-bottom:4px;">Nomor Kontak / WhatsApp</div>
        <div class="detail-item-value" style="font-weight:600; color:#059669;">{{ $peserta->phone ?: '-' }}</div>
      </div>

      <div class="detail-item" style="background:var(--slate-50); padding:16px; border-radius:var(--radius-md); border:1px solid var(--slate-200);">
        <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--slate-400); font-weight:600; margin-bottom:4px;">Alamat Email</div>
        <div class="detail-item-value" style="font-weight:600; color:var(--primary);">{{ $peserta->email ?: '-' }}</div>
      </div>
    </div>

    <!-- Event Section -->
    <div class="detail-item" style="background:var(--tech-bg); padding:18px; border-radius:var(--radius-md); border:1px solid var(--tech-border); margin-bottom:24px;">
      <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--tech); font-weight:600; margin-bottom:4px;">Event yang Diikuti</div>
      <div class="detail-item-value" style="font-size:1.05rem; font-weight:700; color:var(--slate-900);">{{ $peserta->event ?: 'Belum terdaftar pada event spesifik' }}</div>
    </div>

    <!-- Bio Section -->
    <div class="detail-item" style="background:var(--slate-50); padding:18px; border-radius:var(--radius-md); border:1px solid var(--slate-200); margin-bottom:28px;">
      <div class="detail-item-label" style="font-size:0.75rem; text-transform:uppercase; color:var(--slate-400); font-weight:600; margin-bottom:6px;">Deskripsi Profil / Catatan Biodata</div>
      <p style="font-size: 0.92rem; color: var(--slate-700); line-height: 1.6;">
        {{ $peserta->bio ?: 'Tidak ada catatan tambahan untuk peserta ini.' }}
      </p>
    </div>

    <!-- Bottom Actions -->
    <div style="display:flex; justify-content:space-between; align-items:center;">
      @can('delete-peserta')
        <form action="{{ route('peserta.destroy', $peserta->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary" style="color:var(--danger); border-color:var(--danger-border); background:var(--danger-bg);">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
            <span>Hapus Peserta Ini (Admin)</span>
          </button>
        </form>
      @else
        <div></div>
      @endcan

      <div style="display:flex; gap:10px;">
        <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Kembali ke Tabel</a>
        <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-primary">Ubah Data</a>
      </div>
    </div>
  </div>
@endsection
