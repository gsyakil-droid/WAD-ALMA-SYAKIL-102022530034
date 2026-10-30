@extends('peserta.layout')

@section('title', 'Edit Data Peserta - EventCraft')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Edit Data Peserta</h1>
      <p class="page-subtitle">Perbarui informasi profil peserta <strong>{{ $peserta->nama }}</strong> (ID #{{ $peserta->id }}).</p>
    </div>
    <div>
      <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        <span>Kembali ke Daftar</span>
      </a>
    </div>
  </div>

  <form class="form-card" action="{{ route('peserta.update', $peserta->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-grid">
      <!-- Nama Lengkap -->
      <div class="form-group">
        <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $peserta->nama) }}" required placeholder="Contoh: Budi Santoso" />
      </div>

      <!-- Asal Instansi / Kampus -->
      <div class="form-group">
        <label for="institution">Asal Instansi / Kampus</label>
        <input type="text" id="institution" name="institution" value="{{ old('institution', $peserta->institution) }}" placeholder="Contoh: Telkom University" />
      </div>

      <!-- Program Studi / Divisi -->
      <div class="form-group">
        <label for="department">Program Studi / Divisi</label>
        <input type="text" id="department" name="department" value="{{ old('department', $peserta->department) }}" placeholder="Contoh: S1 Informatika" />
      </div>

      <!-- Nomor Telepon / WhatsApp -->
      <div class="form-group">
        <label for="phone">Nomor WhatsApp / Kontak</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $peserta->phone) }}" placeholder="Contoh: 081234567890" />
      </div>

      <!-- Email Aktif -->
      <div class="form-group">
        <label for="email">Alamat Email Aktif</label>
        <input type="email" id="email" name="email" value="{{ old('email', $peserta->email) }}" placeholder="Contoh: peserta@email.com" />
      </div>

      <!-- Event Terdaftar -->
      <div class="form-group">
        <label for="event">Pilihan Event / Workshop</label>
        <input type="text" id="event" name="event" value="{{ old('event', $peserta->event) }}" placeholder="Contoh: Workshop RESTful API Architecture" />
      </div>

      <!-- Biodata / Catatan Profil -->
      <div class="form-group full-width">
        <label for="bio">Biodata Singkat / Catatan Peserta</label>
        <textarea id="bio" name="bio" rows="4" placeholder="Tuliskan pengalaman atau catatan peserta di sini...">{{ old('bio', $peserta->bio) }}</textarea>
      </div>
    </div>

    <div class="form-actions" style="margin-top: 24px; display:flex; justify-content:flex-end; gap:12px;">
      <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
        <span>Perbarui Data Peserta</span>
      </button>
    </div>
  </form>
@endsection
