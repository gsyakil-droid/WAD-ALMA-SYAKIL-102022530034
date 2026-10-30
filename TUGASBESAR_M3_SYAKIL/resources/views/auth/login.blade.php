<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - EventCraft</title>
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
      max-width: 440px;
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

  <h1 class="auth-title">Masuk ke Akun</h1>
  <p class="auth-subtitle">Kelola seluruh modul event &amp; registrasi peserta</p>

  @if(session('success'))
    <div style="background:var(--business-bg); color:#065f46; border:1px solid var(--business-border); padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:0.85rem;">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div style="background:var(--danger-bg); color:#991b1b; border:1px solid var(--danger-border); padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:0.85rem;">
      {{ $errors->first() }}
    </div>
  @endif

  <form action="{{ route('login.post') }}" method="POST">
    @csrf

    <div class="form-group" style="margin-bottom: 16px;">
      <label for="email">Alamat Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@eventcraft.com" style="width:100%;">
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi..." style="width:100%;">
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px;">
      Masuk Sekarang
    </button>
  </form>

  <div class="auth-footer">
    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    <div style="margin-top: 10px;">
      <a href="{{ route('peserta.index') }}" style="color:var(--slate-400); font-weight:normal; font-size:0.8rem;">&larr; Lewati / Langsung ke Modul Peserta</a>
    </div>
  </div>
</div>

</body>
</html>
