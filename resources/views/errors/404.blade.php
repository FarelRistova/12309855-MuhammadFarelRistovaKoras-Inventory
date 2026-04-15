<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - Halaman Tidak Ditemukan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #1a2744;
      --teal: #3ecfb2;
      --yellow: #f5a623;
      --text: #1e293b;
      --muted: #64748b;
      --white: #ffffff;
      --shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
      color: var(--text);
      background:
        radial-gradient(circle at 85% 10%, rgba(62, 207, 178, 0.22), transparent 45%),
        radial-gradient(circle at 10% 90%, rgba(245, 166, 35, 0.20), transparent 35%),
        linear-gradient(145deg, #f3f7ff 0%, #eff7f3 55%, #fff8ec 100%);
    }

    .card {
      width: min(680px, 100%);
      background: var(--white);
      border-radius: 24px;
      box-shadow: var(--shadow);
      padding: clamp(28px, 4vw, 48px);
      text-align: center;
    }

    .code {
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      font-size: clamp(54px, 10vw, 96px);
      font-weight: 800;
      line-height: 1;
      color: var(--navy);
      letter-spacing: 1px;
      margin-bottom: 8px;
    }

    .title {
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      font-size: clamp(24px, 4vw, 34px);
      font-weight: 800;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .desc {
      font-size: 1rem;
      color: var(--muted);
      max-width: 480px;
      margin: 0 auto 26px;
      line-height: 1.7;
    }

    .actions {
      display: flex;
      gap: 12px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      border-radius: 12px;
      padding: 12px 20px;
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      font-weight: 700;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .btn:hover { transform: translateY(-2px); }

    .btn-primary {
      background: var(--navy);
      color: #fff;
    }

    .btn-secondary {
      background: rgba(26, 39, 68, 0.08);
      color: var(--navy);
    }

    .meta {
      margin-top: 20px;
      font-size: 0.84rem;
      color: var(--muted);
    }

    .dot {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: var(--teal);
      margin-right: 6px;
      vertical-align: middle;
    }
  </style>
</head>
<body>
  <main class="card">
    <p class="code">404</p>
    <h1 class="title">Halaman Tidak Ditemukan</h1>
    <p class="desc">
      Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.
      Silakan kembali ke beranda atau kembali ke halaman sebelumnya.
    </p>

    <div class="actions">
      <a href="{{ route('landing') }}" class="btn btn-primary">Kembali ke Beranda</a>
      <a href="javascript:history.back()" class="btn btn-secondary">Halaman Sebelumnya</a>
    </div>

    <p class="meta"><span class="dot"></span>Error code: 404</p>
  </main>
</body>
</html>
