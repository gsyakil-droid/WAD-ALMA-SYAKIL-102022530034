<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'EventCraft - Modul Peserta & Biodata')</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    /* Styling alert flash notification */
    .alert-banner {
      padding: 14px 18px;
      margin-bottom: 20px;
      border-radius: var(--radius-md);
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: var(--shadow-sm);
      animation: fadeIn 0.3s ease-in-out;
    }
    .alert-success {
      background-color: var(--business-bg);
      color: #065f46;
      border: 1px solid var(--business-border);
    }
    .alert-danger {
      background-color: var(--danger-bg);
      color: #991b1b;
      border: 1px solid var(--danger-border);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-6px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .btn-action-group {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-xs {
      padding: 6px 10px;
      font-size: 0.78rem;
      border-radius: 6px;
      cursor: pointer;
      border: 1px solid transparent;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .btn-xs-info {
      background: #f0f9ff;
      color: #0284c7;
      border-color: #bae6fd;
    }
    .btn-xs-info:hover {
      background: #e0f2fe;
    }
    .btn-xs-warning {
      background: #fffbeb;
      color: #b45309;
      border-color: #fde68a;
    }
    .btn-xs-warning:hover {
      background: #fef3c7;
    }
    .btn-xs-danger {
      background: #fef2f2;
      color: #dc2626;
      border-color: #fecaca;
    }
    .btn-xs-danger:hover {
      background: #fee2e2;
    }
    .role-badge {
      display: inline-flex;
      align-items: center;
      padding: 4px 10px;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .role-badge-admin {
      background: #fee2e2;
      color: #b91c1c;
      border: 1px solid #fca5a5;
    }
    .role-badge-staff {
      background: #e0f2fe;
      color: #0369a1;
      border: 1px solid #7dd3fc;
    }
  </style>
  @yield('custom_styles')
</head>
<body>

<div class="app-container">
  <!-- SIDEBAR NAVIGATION -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">E</div>
      <div class="brand-text">
        <h2>EventCraft</h2>
        <span>Sistem Event &amp; Workshop</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-title">Modul Utama Kelompok</div>
      
      <!-- Modul A -->
      <a href="javascript:void(0)" class="nav-item inactive-badge" style="cursor: default; opacity: 0.65;" title="Modul Master Event (Individu A)">
        <span style="display:flex; align-items:center; gap:12px;">
          <svg viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span style="display: flex; flex-direction: column;">
            <strong style="font-size: 0.85rem; color: var(--slate-700);">Master Event &amp; Silabus</strong>
            <small style="font-size: 0.7rem; color: var(--slate-400);">Individu A &bull; Master Event</small>
          </span>
        </span>
        <span class="tag-module">Modul A</span>
      </a>

      <!-- Modul B -->
      <a href="javascript:void(0)" class="nav-item inactive-badge" style="cursor: default; opacity: 0.65;" title="Modul Pendaftaran Speaker (Individu B)">
        <span style="display:flex; align-items:center; gap:12px;">
          <svg viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          <span style="display: flex; flex-direction: column;">
            <strong style="font-size: 0.85rem; color: var(--slate-700);">Pendaftaran Speaker</strong>
            <small style="font-size: 0.7rem; color: var(--slate-400);">Individu B &bull; Narasumber</small>
          </span>
        </span>
        <span class="tag-module">Modul B</span>
      </a>

      <!-- Modul C -->
      <a href="javascript:void(0)" class="nav-item inactive-badge" style="cursor: default; opacity: 0.65;" title="Modul Kategori Tiket & Benefit (Individu C)">
        <span style="display:flex; align-items:center; gap:12px;">
          <svg viewBox="0 0 24 24">
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
            <path d="M13 5v2"></path>
            <path d="M13 17v2"></path>
            <path d="M13 11v2"></path>
          </svg>
          <span style="display: flex; flex-direction: column;">
            <strong style="font-size: 0.85rem; color: var(--slate-700);">Kategori Tiket &amp; Benefit</strong>
            <small style="font-size: 0.7rem; color: var(--slate-400);">Individu C &bull; Pricing Tier</small>
          </span>
        </span>
        <span class="tag-module">Modul C</span>
      </a>

      <!-- Modul D: Active (Syakil Gufran) -->
      <a href="{{ route('peserta.index') }}" class="nav-item {{ request()->routeIs('peserta.*') ? 'active' : '' }}">
        <span style="display:flex; align-items:center; gap:12px;">
          <svg viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <span style="display: flex; flex-direction: column;">
            <strong style="font-size: 0.85rem; color: var(--primary);">Modul Peserta &amp; Biodata</strong>
            <small style="font-size: 0.7rem; color: var(--primary); opacity: 0.85;">Individu D &bull; Syakil Gufran</small>
          </span>
        </span>
        <span class="tag-module" style="background:var(--primary-light); color:var(--primary); border-color:rgba(79,70,229,0.3);">Modul D</span>
      </a>

      <div class="nav-section-title">Framework &amp; Arsitektur</div>
      <a href="javascript:void(0)" class="nav-item" style="cursor: default;">
        <svg viewBox="0 0 24 24">
          <polyline points="16 18 22 12 16 6"></polyline>
          <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
        <span>Laravel 10 MVC Architecture</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="user-snippet">
        <div class="user-avatar" style="background: {{ Auth::check() && Auth::user()->isAdmin() ? 'linear-gradient(135deg, #dc2626 0%, #b91c1c 100%)' : 'linear-gradient(135deg, #0284c7 0%, #0369a1 100%)' }};">
          {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'SG' }}
        </div>
        <div class="user-info" style="flex:1;">
          <div class="user-name">{{ Auth::check() ? Auth::user()->name : 'Syakil Gufran' }}</div>
          <div class="user-role">
            @if(Auth::check())
              Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong>
            @else
              NIM: 102022530034
            @endif
          </div>
        </div>
        @if(Auth::check())
          <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" title="Logout" style="background:none; border:none; color:var(--slate-400); cursor:pointer; padding:4px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
              </svg>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" title="Login" style="color:var(--slate-400); padding:4px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
              <polyline points="10 17 15 12 10 7"></polyline>
              <line x1="15" y1="12" x2="3" y2="12"></line>
            </svg>
          </a>
        @endif
      </div>
    </div>
  </aside>

  <!-- MAIN WRAPPER -->
  <main class="main-wrapper">
    <!-- TOP HEADER / NAVBAR -->
    <header class="top-header" style="justify-content: space-between;">
      <div style="display: flex; align-items: center; gap: 16px;">
        <span class="badge-role">Tubes WAD &bull; RBAC Middleware &amp; Authorization</span>
      </div>

      <!-- Informasi Pengguna & Role di Navbar -->
      <div style="display: flex; align-items: center; gap: 16px;">
        @if(Auth::check())
          <div style="display: flex; align-items: center; gap: 10px; font-size: 0.88rem; color: var(--slate-700);">
            <span>Login sebagai: <strong>{{ Auth::user()->name }}</strong></span>
            @if(Auth::user()->isAdmin())
              <span class="role-badge role-badge-admin">Admin</span>
            @else
              <span class="role-badge role-badge-staff">Staff / Petugas</span>
            @endif
          </div>
        @endif

        <div class="header-actions">
          <a href="{{ route('peserta.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Tambah Peserta Baru</span>
          </a>
        </div>
      </div>
    </header>

    <div class="content-body">
      <!-- Flash Notification Alerts -->
      @if(session('success'))
        <div class="alert-banner alert-success">
          <span><strong>Berhasil!</strong> {{ session('success') }}</span>
          <button type="button" onclick="this.parentElement.style.display='none'" style="background:none; border:none; font-size:1.1rem; cursor:pointer; color:#065f46;">&times;</button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert-banner alert-danger">
          <div>
            <strong>Terjadi Kesalahan:</strong>
            <ul style="margin: 6px 0 0 20px;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          <button type="button" onclick="this.parentElement.style.display='none'" style="background:none; border:none; font-size:1.1rem; cursor:pointer; color:#991b1b;">&times;</button>
        </div>
      @endif

      @yield('content')
    </div>
  </main>
</div>

@yield('scripts')
</body>
</html>
