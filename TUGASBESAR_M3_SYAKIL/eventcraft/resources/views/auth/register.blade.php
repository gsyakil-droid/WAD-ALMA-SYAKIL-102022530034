<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Akun - EventCraft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    body {
      background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .auth-card {
      width: 100%;
      max-width: 460px;
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 36px 32px;
      box-shadow: var(--shadow-xl);
      border: 1px solid var(--slate-200);
    }
    .auth-brand {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
      justify-content: center;
    }
    .auth-title {
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--slate-900);
      text-align: center;
      margin-bottom: 6px;
    }
    .auth-subtitle {
      font-size: 0.85rem;
      color: var(--slate-500);
      text-align: center;
      margin-bottom: 24px;
    }
    .auth-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 0.85rem;
      color: var(--slate-500);
    }
    .auth-footer a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
    }
    .auth-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="auth-card">
  <div class="auth-brand">
    <div class="brand-icon" style="width:40px; height:40px; font-size:1.2rem; background:var(--primary); color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:700;">E</div>
    <div class="brand-text">
      <h2 style="font-size:1.2rem; color:var(--slate-900);">EventCraft</h2>
    </div>
  </div>

  <h1 class="auth-title">Daftar Akun Baru</h1>
  <p class="auth-subtitle">Registrasi untuk mengakses modul dengan hak akses role tertentu</p>

  @if($errors->any())
    <div style="background:var(--danger-bg); color:#991b1b; border:1px solid var(--danger-border); padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:0.85rem;">
      <ul style="margin: 0 0 0 16px;">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('register.post') }}" method="POST">
    @csrf

    <div class="form-group" style="margin-bottom: 16px;">
      <label for="name">Nama Lengkap</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Syakil Gufran" style="width:100%;">
    </div>

    <div class="form-group" style="margin-bottom: 16px;">
      <label for="email">Alamat Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="syakil@email.com" style="width:100%;">
    </div>

    <div class="form-group" style="margin-bottom: 16px;">
      <label for="role">Pilihan Role Akun</label>
      <select id="role" name="role" required style="width:100%; padding:10px 14px; border:1px solid var(--slate-300); border-radius:8px; font-size:0.9rem; background:#fff; color:var(--slate-800);">
        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff / Petugas (Lihat, Tambah, Ubah)</option>
        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Lihat, Tambah, Ubah, Hapus)</option>
      </select>
    </div>

    <div class="form-group" style="margin-bottom: 16px;">
      <label for="password">Password (min. 6 karakter)</label>
      <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter..." style="width:100%;">
    </div>

    <div class="form-group" style="margin-bottom: 22px;">
      <label for="password_confirmation">Konfirmasi Password</label>
      <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password..." style="width:100%;">
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px;">
      Daftar Sekarang
    </button>
  </form>

  <div class="auth-footer">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
  </div>
</div>

</body>
</html>
