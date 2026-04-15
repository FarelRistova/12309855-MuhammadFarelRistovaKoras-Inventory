<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logoWikrama.jpeg') }}">
  <title>Inventory Management - SMK Wikrama</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --navy:   #1a2744;
      --yellow: #f5a623;
      --teal:   #3ecfb2;
      --purple: #a78bfa;
      --green:  #22c55e;
      --red:    #f87171;
      --light:  #f0f4f8;
      --white:  #ffffff;
      --text:   #1e293b;
      --muted:  #64748b;
      --border: #e2e8f0;
      --font-display: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      --font-body:    'Nunito', 'Segoe UI', Arial, sans-serif;
      --radius-sm: 8px;
      --radius-md: 16px;
      --radius-lg: 24px;
      --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
      --shadow-md: 0 8px 24px rgba(0,0,0,0.10);
      --shadow-lg: 0 16px 48px rgba(0,0,0,0.14);
      --transition: 0.3s ease;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-body);
      color: var(--text);
      background: var(--white);
      line-height: 1.6;
      overflow-x: hidden;
    }
    .container { max-width: 1160px; margin: 0 auto; padding: 0 24px; }
    a { text-decoration: none; color: inherit; }
    address { font-style: normal; }

    .navbar {
      position: fixed; top: 0; left: 0; right: 0;
      z-index: 1000;
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      transition: box-shadow var(--transition);
    }
    .navbar.scrolled { box-shadow: var(--shadow-md); }
    .nav-inner {
      display: flex; align-items: center;
      justify-content: space-between; height: 68px;
    }
    .brand {
      display: flex; align-items: center; gap: 10px;
      font-family: var(--font-display); font-weight: 800;
      font-size: 1.05rem; color: var(--navy);
    }
    .brand-logo {
      width: 38px; height: 38px;
      background: var(--navy); border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center;
      color: var(--teal); overflow: hidden;
    }
    .brand-logo img { width: 38px; height: 38px; object-fit: cover; }
    .brand-logo i { font-size: 20px; }
    .nav-links { display: flex; gap: 32px; }
    .nav-links a {
      font-size: 0.93rem; font-weight: 600;
      color: var(--muted); transition: color var(--transition);
    }
    .nav-links a:hover { color: var(--navy); }
    .btn-login {
      display: flex; align-items: center; gap: 7px;
      background: var(--navy); color: var(--white);
      padding: 9px 22px; border-radius: var(--radius-sm);
      font-size: 0.9rem; font-weight: 700;
      font-family: var(--font-display);
      transition: background var(--transition), transform var(--transition);
    }
    .btn-login i { font-size: 16px; }
    .btn-login:hover { background: #2d3f6b; transform: translateY(-1px); }
    .menu-toggle {
      display: none; background: none; border: none;
      cursor: pointer; color: var(--navy); padding: 4px;
      font-size: 24px;
    }
    .mobile-menu {
      display: none; flex-direction: column;
      padding: 16px 24px; border-top: 1px solid var(--border);
      gap: 12px; background: var(--white);
    }
    .mobile-menu a { font-weight: 600; color: var(--muted); padding: 6px 0; }
    .mobile-menu a:hover { color: var(--navy); }
    .btn-login-mobile {
      background: var(--navy); color: var(--white) !important;
      padding: 10px 20px; border-radius: var(--radius-sm);
      text-align: center; font-weight: 700;
    }

    .hero {
      min-height: 100vh; padding: 100px 0 80px;
      background: linear-gradient(145deg, #f0f6ff 0%, #e8f4f0 60%, #fff8ec 100%);
      position: relative; overflow: hidden;
      display: flex; align-items: center;
    }
    .hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; }
    .shape { position: absolute; border-radius: 50%; opacity: 0.18; }
    .shape-1 { width: 480px; height: 480px; background: var(--teal); top: -120px; right: -100px; }
    .shape-2 { width: 300px; height: 300px; background: var(--yellow); bottom: -80px; left: -80px; }
    .shape-3 { width: 200px; height: 200px; background: var(--purple); top: 50%; left: 38%; transform: translate(-50%,-50%); }
    .hero-inner {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 60px; align-items: center;
      position: relative; z-index: 1;
    }
    .badge {
      display: inline-flex; align-items: center; gap: 7px;
      background: rgba(62,207,178,0.15); color: #059669;
      border: 1px solid rgba(62,207,178,0.4);
      padding: 6px 16px; border-radius: 999px;
      font-size: 0.82rem; font-weight: 700; margin-bottom: 20px;
      font-family: var(--font-display);
    }
    .badge i { font-size: 14px; }
    .hero-text h1 {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3rem); font-weight: 800;
      line-height: 1.2; color: var(--navy); margin-bottom: 20px;
    }
    .highlight { position: relative; display: inline-block; color: var(--navy); }
    .highlight::after {
      content: ''; position: absolute; left: 0; bottom: 2px;
      width: 100%; height: 8px; background: rgba(62,207,178,0.4);
      z-index: -1; border-radius: 4px;
    }
    .hero-text p { color: var(--muted); font-size: 1rem; max-width: 460px; margin-bottom: 32px; }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 40px; }
    .btn-primary {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--navy); color: var(--white);
      padding: 13px 28px; border-radius: var(--radius-md);
      font-weight: 700; font-family: var(--font-display);
      font-size: 0.95rem; transition: all var(--transition);
      box-shadow: 0 4px 16px rgba(26,39,68,0.3);
    }
    .btn-primary i { font-size: 18px; }
    .btn-primary:hover { background: #2d3f6b; transform: translateY(-2px); box-shadow: var(--shadow-lg); }
    .btn-outline {
      display: inline-flex; align-items: center; gap: 8px;
      background: transparent; color: var(--navy);
      border: 2px solid var(--navy); padding: 11px 24px;
      border-radius: var(--radius-md); font-weight: 700;
      font-family: var(--font-display); font-size: 0.95rem;
      transition: all var(--transition);
    }
    .btn-outline i { font-size: 18px; }
    .btn-outline:hover { background: var(--navy); color: var(--white); }
    .hero-stats { display: flex; align-items: center; gap: 20px; }
    .stat { text-align: center; }
    .stat strong {
      display: block; font-family: var(--font-display);
      font-size: 1.5rem; font-weight: 800; color: var(--navy);
    }
    .stat span { font-size: 0.78rem; color: var(--muted); font-weight: 600; }
    .stat-divider { width: 1px; height: 36px; background: var(--border); }

    .hero-illustration { position: relative; height: 380px; }
    .illus-card {
      position: absolute; background: var(--white);
      border-radius: var(--radius-md); box-shadow: var(--shadow-md);
      padding: 14px 18px; display: flex; align-items: center;
      gap: 12px; min-width: 190px;
      animation: float 3s ease-in-out infinite;
    }
    .illus-main      { top: 10px;  right: 0;   animation-delay: 0s; }
    .illus-secondary { top: 110px; right: 60px; animation-delay: 0.8s; }
    .illus-tertiary  { top: 210px; right: 10px; animation-delay: 1.5s; }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-8px); }
    }
    .illus-icon-wrap {
      width: 40px; height: 40px; border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .illus-icon-wrap i { font-size: 20px; }
    .illus-icon-wrap.teal   { background: rgba(62,207,178,0.15); color: #059669; }
    .illus-icon-wrap.yellow { background: rgba(245,166,35,0.15);  color: #d97706; }
    .illus-icon-wrap.navy   { background: rgba(26,39,68,0.1);     color: var(--navy); }
    .illus-label { font-size: 0.75rem; color: var(--muted); font-weight: 600; }
    .illus-value { font-size: 1rem; font-weight: 800; font-family: var(--font-display); color: var(--navy); }
    .illus-value.green { color: var(--green); }
    .illus-value.red   { color: var(--red); }
    .illus-shelves {
      position: absolute; bottom: 10px; left: 0;
      background: #eef2fb; border-radius: var(--radius-md);
      padding: 18px; display: flex; flex-direction: column;
      gap: 8px; width: 160px;
    }
    .shelf-row { display: flex; gap: 8px; justify-content: center; }
    .box { width: 36px; height: 32px; border-radius: 6px; }
    .b1 { background: #f5a623; } .b2 { background: #e67e22; }
    .b3 { background: #f39c12; } .b4 { background: #3ecfb2; }
    .b5 { background: #2db89e; }
    .shelf-base { width: 100%; height: 4px; background: #c8d3e8; border-radius: 2px; }
    .illus-worker {
      position: absolute; bottom: 15px; left: 175px;
      width: 52px; height: 52px; background: var(--navy);
      border-radius: 50%; display: flex; align-items: center;
      justify-content: center; color: var(--teal); box-shadow: var(--shadow-md);
    }
    .illus-worker i { font-size: 26px; }

    .flow-section { padding: 100px 0; background: var(--white); }
    .section-header { text-align: center; margin-bottom: 60px; }
    .section-sub {
      font-size: 0.85rem; font-weight: 700; color: var(--teal);
      text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px;
    }
    .section-header h2 {
      font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.5rem);
      font-weight: 800; color: var(--navy); margin-bottom: 12px;
    }
    .section-desc { color: var(--muted); font-size: 1rem; }
    .flow-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .flow-card {
      border-radius: var(--radius-lg); padding: 32px 24px 24px;
      display: flex; flex-direction: column; gap: 14px;
      transition: transform var(--transition), box-shadow var(--transition);
      position: relative; overflow: hidden;
    }
    .flow-card::before {
      content: ''; position: absolute; top: -30px; right: -30px;
      width: 100px; height: 100px; border-radius: 50%;
      background: rgba(255,255,255,0.12);
    }
    .flow-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .card-navy   { background: var(--navy);  color: var(--white); }
    .card-yellow { background: var(--yellow); color: var(--navy); }
    .card-purple { background: #ede9fe; color: #5b21b6; }
    .card-teal   { background: #d1faf3; color: #065f46; }
    .flow-card-icon {
      width: 52px; height: 52px; border-radius: var(--radius-sm);
      background: rgba(255,255,255,0.18);
      display: flex; align-items: center; justify-content: center;
    }
    .card-purple .flow-card-icon,
    .card-teal   .flow-card-icon { background: rgba(0,0,0,0.08); }
    .flow-card-icon i { font-size: 26px; }
    .flow-card h3 { font-family: var(--font-display); font-size: 1.08rem; font-weight: 800; }
    .flow-card p  { font-size: 0.88rem; opacity: 0.85; line-height: 1.55; flex: 1; }
    .flow-card-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 4px; }
    .step-badge { font-family: var(--font-display); font-size: 1.6rem; font-weight: 800; opacity: 0.22; line-height: 1; }
    .arrow-icon { font-size: 22px; opacity: 0.7; }

    .features-section { padding: 100px 0; background: var(--light); }
    .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .feature-item {
      background: var(--white); border-radius: var(--radius-lg);
      padding: 32px 28px; display: flex; flex-direction: column;
      gap: 14px; box-shadow: var(--shadow-sm);
      transition: transform var(--transition), box-shadow var(--transition);
      border: 1px solid var(--border);
    }
    .feature-item:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
    .feature-icon-wrap {
      width: 52px; height: 52px; border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center;
    }
    .feature-icon-wrap i { font-size: 24px; }
    .feature-icon-wrap.teal   { background: rgba(62,207,178,0.15);  color: #059669; }
    .feature-icon-wrap.yellow { background: rgba(245,166,35,0.15);  color: #d97706; }
    .feature-icon-wrap.navy   { background: rgba(26,39,68,0.08);    color: var(--navy); }
    .feature-icon-wrap.purple { background: rgba(167,139,250,0.15); color: #7c3aed; }
    .feature-item h4 { font-family: var(--font-display); font-size: 1rem; font-weight: 800; color: var(--navy); }
    .feature-item p  { font-size: 0.88rem; color: var(--muted); line-height: 1.6; }

    .cta-section { padding: 80px 0; background: var(--navy); }
    .cta-inner { display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap; }
    .cta-text h2 {
      font-family: var(--font-display); font-size: clamp(1.5rem, 2.5vw, 2rem);
      font-weight: 800; color: var(--white); margin-bottom: 10px; line-height: 1.3;
    }
    .cta-text p { color: rgba(255,255,255,0.65); font-size: 0.95rem; max-width: 480px; }
    .btn-cta {
      display: inline-flex; align-items: center; gap: 10px;
      background: var(--teal); color: var(--navy); padding: 14px 32px;
      border-radius: var(--radius-md); font-weight: 800;
      font-family: var(--font-display); font-size: 1rem;
      white-space: nowrap; transition: all var(--transition);
      box-shadow: 0 4px 20px rgba(62,207,178,0.4);
    }
    .btn-cta i { font-size: 18px; }
    .btn-cta:hover { background: #2db89e; transform: translateY(-2px); }

    .footer { background: #111827; color: rgba(255,255,255,0.75); padding: 64px 0 0; }
    .footer-inner {
      display: grid; grid-template-columns: 1.6fr 1fr 1fr;
      gap: 40px; padding-bottom: 48px;
    }
    .footer-brand .brand { margin-bottom: 16px; }
    .footer-brand .brand-name { color: var(--white); }
    .footer-brand .brand-logo { background: rgba(255,255,255,0.1); color: var(--teal); }
    .footer-brand p { font-size: 0.88rem; line-height: 1.7; }
    .footer-social { display: flex; gap: 12px; margin-top: 20px; }
    .footer-social a {
      width: 36px; height: 36px; border-radius: var(--radius-sm);
      background: rgba(255,255,255,0.08);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,0.6); transition: all var(--transition);
      font-size: 16px;
    }
    .footer-social a:hover { background: var(--teal); color: var(--navy); }
    .footer-col h5 {
      font-family: var(--font-display); font-size: 0.95rem;
      font-weight: 800; color: var(--white); margin-bottom: 18px;
    }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .footer-col ul li a { font-size: 0.88rem; color: rgba(255,255,255,0.6); transition: color var(--transition); }
    .footer-col ul li a:hover,
    .footer-col ul li a.active { color: var(--teal); }
    .footer-col address { font-size: 0.88rem; line-height: 1.8; color: rgba(255,255,255,0.6); }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding: 20px 24px; text-align: center; }
    .footer-bottom p { font-size: 0.82rem; color: rgba(255,255,255,0.35); }

    [data-animate], [data-animate-delay] {
      opacity: 0; transform: translateY(24px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    [data-animate-delay] { transition-delay: 0.25s; }
    [data-animate].visible,
    [data-animate-delay].visible { opacity: 1; transform: translateY(0); }

    @media (max-width: 1024px) {
      .flow-grid         { grid-template-columns: repeat(2, 1fr); }
      .features-grid     { grid-template-columns: repeat(2, 1fr); }
      .footer-inner      { grid-template-columns: 1fr 1fr; }
      .hero-inner        { grid-template-columns: 1fr; text-align: center; }
      .hero-actions      { justify-content: center; }
      .hero-stats        { justify-content: center; }
      .hero-illustration { display: none; }
      .hero              { padding-top: 120px; }
    }
    @media (max-width: 768px) {
      .nav-links   { display: none; }
      .btn-login   { display: none; }
      .menu-toggle { display: flex; }
      .mobile-menu.open { display: flex; }
      .flow-grid     { grid-template-columns: 1fr; }
      .features-grid { grid-template-columns: 1fr; }
      .footer-inner  { grid-template-columns: 1fr; gap: 32px; }
      .cta-inner     { flex-direction: column; text-align: center; }
      .hero-stats    { flex-direction: column; gap: 16px; }
      .stat-divider  { display: none; }
      .hero-actions  { flex-direction: column; align-items: center; }
      .btn-primary,
      .btn-outline   { width: 100%; justify-content: center; }
    }
  </style>
</head>
<body>

  <header class="navbar" id="navbar">
    <div class="container nav-inner">
      <div class="brand">
        <div class="brand-logo">
          <img src="{{ asset('assets/images/logoWikrama.jpeg') }}" alt="Logo">
        </div>
        <span class="brand-name">SMK Wikrama</span>
      </div>
      <a href="{{ route('login') }}" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i>
        Login
      </a>
      <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
        <i class="bi bi-list" id="menuIcon"></i>
      </button>
    </div>
    <div class="mobile-menu" id="mobileMenu">
      <a href="{{ route('login') }}" class="btn-login-mobile">Login</a>
    </div>
  </header>

  <section class="hero">
    <div class="hero-bg-shapes">
      <div class="shape shape-1"></div>
      <div class="shape shape-2"></div>
      <div class="shape shape-3"></div>
    </div>
    <div class="container hero-inner">
      <div class="hero-text" data-animate>
        <div class="badge">
          <i class="bi bi-lightning-charge-fill"></i>
          Sistem Manajemen Modern
        </div>
        <h1>Inventory Management of<br><span class="highlight">SMK Wikrama</span></h1>
        <p>Management of incoming and outgoing items at SMK Wikrama Bogor. Kelola inventaris sekolah dengan mudah, cepat, dan terstruktur.</p>
        <div class="hero-actions">
          <a href="{{ route('login') }}" class="btn-primary">
            <i class="bi bi-arrow-right-circle-fill"></i>
            Mulai Sekarang
          </a>
          <a href="#flow" class="btn-outline">
            <i class="bi bi-play-circle-fill"></i>
            Lihat Alur
          </a>
        </div>
        <div class="hero-stats">
          <div class="stat">
            <strong>500+</strong>
            <span>Item Tercatat</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat">
            <strong>100+</strong>
            <span>Pengguna Aktif</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat">
            <strong>99%</strong>
            <span>Akurasi Data</span>
          </div>
        </div>
      </div>
      <div class="hero-illustration" data-animate-delay>
        <div class="illus-card illus-main">
          <div class="illus-icon-wrap teal"><i class="bi bi-building"></i></div>
          <div>
            <p class="illus-label">Total Inventaris</p>
            <p class="illus-value">1,284 Item</p>
          </div>
        </div>
        <div class="illus-card illus-secondary">
          <div class="illus-icon-wrap yellow"><i class="bi bi-arrow-up-right"></i></div>
          <div>
            <p class="illus-label">Barang Masuk</p>
            <p class="illus-value green">+48 Hari ini</p>
          </div>
        </div>
        <div class="illus-card illus-tertiary">
          <div class="illus-icon-wrap navy"><i class="bi bi-arrow-down-left"></i></div>
          <div>
            <p class="illus-label">Barang Keluar</p>
            <p class="illus-value red">-12 Hari ini</p>
          </div>
        </div>
        <div class="illus-shelves">
          <div class="shelf-row">
            <div class="box b1"></div>
            <div class="box b2"></div>
            <div class="box b3"></div>
          </div>
          <div class="shelf-row">
            <div class="box b4"></div>
            <div class="box b5"></div>
          </div>
          <div class="shelf-base"></div>
        </div>
        <div class="illus-worker">
          <i class="bi bi-person-check-fill"></i>
        </div>
      </div>
    </div>
  </section>

  <section class="flow-section" id="flow">
    <div class="container">
      <div class="section-header" data-animate>
        <p class="section-sub">Bagaimana cara kerjanya?</p>
        <h2>Our system flow</h2>
        <p class="section-desc">Our inventory system workflow</p>
      </div>
      <div class="flow-grid">
        <div class="flow-card card-navy" data-animate>
          <div class="flow-card-icon"><i class="bi bi-database-fill"></i></div>
          <h3>Items Data</h3>
          <p>Kelola data barang inventaris sekolah secara terpusat dan terstruktur dengan mudah.</p>
          <div class="flow-card-footer">
            <span class="step-badge">01</span>
            <i class="bi bi-chevron-right arrow-icon"></i>
          </div>
        </div>
        <div class="flow-card card-yellow" data-animate>
          <div class="flow-card-icon"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
          <h3>Management Technician</h3>
          <p>Teknisi mengelola dan memantau kondisi barang serta melakukan pemeliharaan rutin.</p>
          <div class="flow-card-footer">
            <span class="step-badge">02</span>
            <i class="bi bi-chevron-right arrow-icon"></i>
          </div>
        </div>
        <div class="flow-card card-purple" data-animate>
          <div class="flow-card-icon"><i class="bi bi-hand-index-thumb-fill"></i></div>
          <h3>Managed Lending</h3>
          <p>Sistem peminjaman barang yang terkelola dengan baik, tercatat, dan dapat dipantau.</p>
          <div class="flow-card-footer">
            <span class="step-badge">03</span>
            <i class="bi bi-chevron-right arrow-icon"></i>
          </div>
        </div>
        <div class="flow-card card-teal" data-animate>
          <div class="flow-card-icon"><i class="bi bi-people-fill"></i></div>
          <h3>All Can Borrow</h3>
          <p>Semua warga sekolah dapat meminjam barang dengan proses yang mudah dan transparan.</p>
          <div class="flow-card-footer">
            <span class="step-badge">04</span>
            <i class="bi bi-check-circle-fill arrow-icon"></i>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer" id="contact">
    <div class="container footer-inner">
      <div class="footer-brand">
        <div class="brand">
          <div class="brand-logo">
            <img src="{{ asset('assets/images/logoWikrama.jpeg') }}" alt="Logo">
          </div>
          <span class="brand-name">SMK Wikrama</span>
        </div>
        <p>smkwikrama@sch.id</p>
        <p>001-7876-2876</p>
        <div class="footer-social">
          <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h5>Our Guidelines</h5>
        <ul>
          <li><a href="#">Terms</a></li>
          <li><a href="#" class="active">Privacy policy</a></li>
          <li><a href="#">Cookie Policy</a></li>
          <li><a href="#">Discover</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Our address</h5>
        <address>
          Jalan Wangun Tengah<br>
          Sindangsari<br>
          Jawa Barat
        </address>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; {{ date('Y') }} SMK Wikrama Bogor. All rights reserved.</p>
    </div>
  </footer>

  {{-- untuk animasi di landing page --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {

      // 1. Sticky Navbar
      const navbar = document.getElementById('navbar');
      window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 20);
      });

      // 2. Mobile Menu Toggle
      const menuToggle = document.getElementById('menuToggle');
      const mobileMenu = document.getElementById('mobileMenu');
      const menuIcon   = document.getElementById('menuIcon');

      if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
          mobileMenu.classList.toggle('open');
          const isOpen = mobileMenu.classList.contains('open');
          menuIcon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
        });
        mobileMenu.querySelectorAll('a').forEach(link => {
          link.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
            menuIcon.className = 'bi bi-list';
          });
        });
      }

      // 3. Scroll Reveal
      const observerOpts = { threshold: 0.12, rootMargin: '0px 0px -40px 0px' };
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, observerOpts);

      document.querySelectorAll('[data-animate], [data-animate-delay]').forEach(el => observer.observe(el));

      document.querySelectorAll('.flow-card').forEach((card, i) => {
        card.style.transitionDelay = `${i * 0.1}s`;
        card.setAttribute('data-animate', '');
        observer.observe(card);
      });
      document.querySelectorAll('.feature-item').forEach((item, i) => {
        item.style.transitionDelay = `${i * 0.08}s`;
        item.setAttribute('data-animate', '');
        observer.observe(item);
      });

      // 4. Active Nav on Scroll
      const navLinks = document.querySelectorAll('.nav-links a');
      const sectionObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            navLinks.forEach(link => {
              link.style.color = link.getAttribute('href') === `#${entry.target.id}` ? 'var(--navy)' : '';
            });
          }
        });
      }, { threshold: 0.4 });
      document.querySelectorAll('section[id]').forEach(s => sectionObs.observe(s));

      // 5. Smooth Scroll
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
          const target = document.querySelector(anchor.getAttribute('href'));
          if (target) {
            e.preventDefault();
            window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth' });
          }
        });
      });

      // 6. Animated Counter
      const stats = document.querySelectorAll('.stat strong');
      let counted = false;
      function animateCount(el) {
        const text = el.textContent;
        const hasPlus = text.includes('+'), hasPct = text.includes('%');
        const num = parseInt(text.replace(/[^0-9]/g, ''), 10);
        if (isNaN(num)) return;
        let step = 0;
        const timer = setInterval(() => {
          step++;
          el.textContent = Math.min(Math.round((num / 50) * step), num) + (hasPlus ? '+' : hasPct ? '%' : '');
          if (step >= 50) clearInterval(timer);
        }, 1500 / 50);
      }
      const heroObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !counted) { counted = true; stats.forEach(animateCount); }
        });
      }, { threshold: 0.5 });
      const heroStats = document.querySelector('.hero-stats');
      if (heroStats) heroObs.observe(heroStats);
    });
  </script>
</body>
</html>
