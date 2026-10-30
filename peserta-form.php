<?php

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Input Peserta & Biodata</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="app-container">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <div class="brand-icon">E</div>
        <div class="brand-text">
          <h2>EventCraft</h2>
          <span>Sistem Event & Workshop</span>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section-title">Modul Utama Kelompok</div>
      
        <a href="javascript:void(0)" class="nav-item inactive-badge" style="cursor: default; opacity: 0.7;" title="Modul Master Event (Individu A)">
          <span style="display:flex;align-items:center;gap:12px;">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span style="display:flex;flex-direction:column;">
              <strong style="font-size:0.85rem;color:var(--slate-700);">Master Event &amp; Silabus</strong>
              <small style="font-size:0.7rem;color:var(--slate-400);">Individu A • Master Event</small>
            </span>
          </span>
          <span class="tag-module">Modul A</span>
        </a>
        <a href="javascript:void(0)" onclick="openModuleInfoModal('B')" class="nav-item inactive-badge" title="Klik untuk melihat spesifikasi arsitektur &amp; relasi Modul B">
          <span style="display:flex;align-items:center;gap:12px;">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span style="display:flex;flex-direction:column;">
              <strong style="font-size:0.85rem;color:var(--slate-700);">Pendaftaran Speaker</strong>
              <small style="font-size:0.7rem;color:var(--slate-400);">Individu B • Narasumber</small>
            </span>
          </span>
          <span class="tag-module">Modul B</span>
        </a>
        <a href="javascript:void(0)" onclick="openModuleInfoModal('C')" class="nav-item inactive-badge" title="Klik untuk melihat spesifikasi arsitektur &amp; relasi Modul C">
          <span style="display:flex;align-items:center;gap:12px;">
            <svg viewBox="0 0 24 24"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M13 5v2"></path><path d="M13 17v2"></path><path d="M13 11v2"></path></svg>
            <span style="display:flex;flex-direction:column;">
              <strong style="font-size:0.85rem;color:var(--slate-700);">Kategori Tiket &amp; Benefit</strong>
              <small style="font-size:0.7rem;color:var(--slate-400);">Individu C • Pricing Tier</small>
            </span>
          </span>
          <span class="tag-module">Modul C</span>
        </a>
        <a href="index.html" class="nav-item active">
          <span style="display:flex;align-items:center;gap:12px;">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span style="display:flex;flex-direction:column;">
              <strong style="font-size:0.85rem;color:var(--primary);">Modul Peserta &amp; Biodata</strong>
              <small style="font-size:0.7rem;color:var(--primary);opacity:0.85;">Individu D • Profil &amp; Kontak</small>
            </span>
          </span>
          <span class="tag-module" style="background:var(--primary-light);color:var(--primary);border-color:rgba(79,70,229,0.3);">Modul D</span>
        </a>
        <div class="nav-section-title">Dokumentasi &amp; API</div>
        <a href="README.md" target="_blank" class="nav-item">
          <svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
          <span>Laravel MVC &amp; API Docs</span>
        </a>
      </nav>
      <div class="sidebar-footer">
        <div class="user-snippet">
          <div class="user-avatar" style="background: linear-gradient(135deg, #059669 0%, #0d9488 100%);">ID</div>
          <div class="user-info">
            <div class="user-name">Individu D</div>
            <div class="user-role">Modul Peserta &amp; Biodata</div>
          </div>
        </div>
      </div>
    </aside>

    <main class="main-wrapper">
      <header class="top-header">
        <div style="display:flex;align-items:center;gap:16px;">
          <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Menu">☰</button>
          <span class="badge-role">Sistem Pengelolaan Event &amp; Workshop</span>
        </div>
        <div class="header-actions">
          <a href="eventcraft.php" class="btn btn-secondary">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span>Kembali ke Daftar</span>
          </a>
        </div>
      </header>

      <div class="content-body">
        <div class="page-header">
          <h1 class="page-title">Formulir Peserta &amp; Biodata</h1>
          <p class="page-subtitle">Masukkan atau ubah data profil peserta event.</p>
        </div>

        <form id="pesertaForm" class="form-card" action="proses-insert.php" method="POST">
          <div class="form-grid">
            <div class="form-group">
   <label for="nama">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" required placeholder="Contoh: Budi Santoso" />
            </div>
            <div class="form-group">
              <label for="institution">Asal Instansi / Kampus</label>
              <input type="text" id="institution" name="institution" placeholder="Universitas XYZ" />
            </div>
            <div class="form-group">
              <label for="department">Program Studi / Divisi</label>
              <input type="text" id="department" name="department" placeholder="Teknik Informatika" />
            </div>
            <div class="form-group">
              <label for="phone">Nomor Kontak / WhatsApp</label>
              <input type="tel" id="phone" name="phone" placeholder="+62 812-3456-7890" />
            </div>
            <div class="form-group">
              <label for="email">Email Aktif</label>
              <input type="email" id="email" name="email" placeholder="nama@domain.com" />
            </div>
            <div class="form-group">
              <label for="event">Event Terdaftar</label>
              <input type="text" id="event" name="event" placeholder="Workshop UI/UX" />
            </div>
            <div class="form-group full-width">
              <label for="bio">Deskripsi Profil / Catatan Biodata</label>
              <textarea id="bio" name="bio" rows="4" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="reset" class="btn btn-outline">Batal</button>
          </div>
        </form>
      </div>
    </main>
  </div>

 
</body>
</html>
