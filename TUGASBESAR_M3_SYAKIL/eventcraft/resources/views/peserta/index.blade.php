@extends('peserta.layout')

@section('title', 'Daftar Peserta & Biodata - EventCraft')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Modul Peserta &amp; Biodata</h1>
      <p class="page-subtitle">Pengelolaan data profil peserta event, asal instansi, kontak WhatsApp, dan email aktif.</p>
    </div>
    <div>
      <a href="{{ route('peserta.create') }}" class="btn btn-primary btn-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        <span>Tambah Peserta</span>
      </a>
    </div>
  </div>

  <!-- STATS SUMMARY CARDS -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon icon-purple">
        <svg viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Total Peserta Terdaftar</div>
        <div class="stat-value">{{ $totalPeserta }}</div>
        <div class="stat-subtext">Semua profil peserta event</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon icon-blue">
        <svg viewBox="0 0 24 24">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
          <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Mahasiswa / Kampus</div>
        <div class="stat-value">{{ $kampusCount }}</div>
        <div class="stat-subtext">Peserta perguruan tinggi</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon icon-green">
        <svg viewBox="0 0 24 24">
          <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
          <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Instansi / Profesional</div>
        <div class="stat-value">{{ $instansiCount }}</div>
        <div class="stat-subtext">Peserta korporat / umum</div>
      </div>
    </div>
  </div>

  <!-- DATA TABLE -->
  <div class="table-card">
    <div class="table-responsive">
      <table class="custom-table">
        <thead>
          <tr>
            <th style="width: 70px;">ID</th>
            <th>Profil Peserta</th>
            <th style="width: 220px;">Asal Instansi &amp; Prodi</th>
            <th style="width: 170px;">Kontak WhatsApp</th>
            <th style="width: 200px;">Email</th>
            <th style="width: 200px;">Event Terdaftar</th>
            <th style="width: 170px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pesertas as $p)
            <tr>
              <td>
                <span style="font-family: monospace; font-weight: 600; color: var(--slate-600);">#{{ $p->id }}</span>
              </td>
              <td>
                <div style="font-weight: 600; color: var(--slate-900);">{{ $p->nama }}</div>
                <small style="color: var(--slate-400);">Didaftar: {{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</small>
              </td>
              <td>
                <div style="color: var(--slate-800); font-size: 0.88rem;">{{ $p->institution ?: '-' }}</div>
                <small style="color: var(--slate-500);">{{ $p->department ?: '-' }}</small>
              </td>
              <td>
                <span style="color: #059669; font-weight: 500; font-size: 0.88rem;">{{ $p->phone ?: '-' }}</span>
              </td>
              <td>
                <span style="color: var(--primary); font-size: 0.88rem;">{{ $p->email ?: '-' }}</span>
              </td>
              <td>
                <span class="tag-module" style="background: var(--tech-bg); color: var(--tech); border-color: var(--tech-border); font-size:0.75rem;">
                  {{ $p->event ?: 'Belum memilih event' }}
                </span>
              </td>
              <td style="text-align: center;">
                <div class="btn-action-group">
                  <!-- Detail (Bisa diakses Admin & Staff) -->
                  <a href="{{ route('peserta.show', $p->id) }}" class="btn-xs btn-xs-info" title="Lihat Detail Profil">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span>Detail</span>
                  </a>

                  <!-- Edit (Bisa diakses Admin & Staff) -->
                  <a href="{{ route('peserta.edit', $p->id) }}" class="btn-xs btn-xs-warning" title="Ubah Data">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    <span>Edit</span>
                  </a>
                  @can('delete-peserta')
                    <form action="{{ route('peserta.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta {{ addslashes($p->nama) }}?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-xs btn-xs-danger" title="Hapus Data (Hanya Admin)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <polyline points="3 6 5 6 21 6"></polyline>
                          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>Hapus</span>
                      </button>
                    </form>
                  @endcan
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; padding: 40px; color: var(--slate-400);">
                Tidak ada data peserta ditemukan. Silakan klik tombol <strong>"Tambah Peserta Baru"</strong> di atas.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
