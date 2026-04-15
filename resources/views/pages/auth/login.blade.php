<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logoWikrama.jpeg') }}">
	<title>Login - SMK Wikrama</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

	<style>
		:root {
			--navy:#1a2744;--teal:#3ecfb2;--red:#f87171;--white:#ffffff;
			--text:#1e293b;--muted:#64748b;--border:#e2e8f0;
			--font-display:'Plus Jakarta Sans','Segoe UI',Arial,sans-serif;
			--font-body:'Nunito','Segoe UI',Arial,sans-serif;
			--radius-sm:8px;--radius-md:16px;--radius-lg:24px;
			--shadow-lg:0 20px 60px rgba(0,0,0,0.15);
			--transition:0.3s ease;
		}
		*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
		body{font-family:var(--font-body);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#f0f6ff 0%,#e8f4f0 60%,#fff8ec 100%);padding:24px;overflow:hidden}
		a{text-decoration:none;color:inherit}
		.bg-shape{position:fixed;border-radius:50%;opacity:0.15;pointer-events:none}
		.bg-shape-1{width:460px;height:460px;background:var(--teal);top:-150px;right:-120px}
		.bg-shape-2{width:320px;height:320px;background:#f5a623;bottom:-120px;left:-80px}
		.login-card{background:var(--white);border-radius:var(--radius-lg);padding:42px 38px;width:100%;max-width:460px;box-shadow:var(--shadow-lg);position:relative;z-index:1}
		.back-link{display:inline-flex;align-items:center;gap:6px;font-size:0.85rem;color:var(--muted);margin-bottom:18px}
		.back-link:hover{color:var(--navy)}
		.card-header{text-align:center;margin-bottom:28px}
		.card-logo{width:62px;height:62px;border-radius:50%;overflow:hidden;margin:0 auto 12px;border:3px solid var(--border)}
		.card-logo img{width:100%;height:100%;object-fit:cover}
		.card-header h1{font-family:var(--font-display);font-size:1.65rem;font-weight:800;color:var(--navy)}
		.card-header p{font-size:0.9rem;color:var(--muted);margin-top:6px}
		.alert-error{background:#fff1f2;border:1px solid #fecdd3;border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:18px;color:#be123c;font-size:0.88rem}
		.form-group{margin-bottom:16px}
		.form-group label{display:block;font-size:0.85rem;font-weight:700;color:var(--navy);margin-bottom:7px;font-family:var(--font-display)}
		.input-wrap{position:relative}
		.input-wrap i.icon-left{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
		.input-wrap input{width:100%;padding:11px 14px 11px 42px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-family:var(--font-body);font-size:0.93rem;color:var(--text);background:#f8fafc;outline:none;transition:border-color var(--transition),box-shadow var(--transition)}
		.input-wrap input:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(62,207,178,0.15);background:var(--white)}
		.input-wrap input.is-invalid{border-color:var(--red);background:#fff5f5}
		.input-wrap.has-toggle input{padding-right:44px}
		.toggle-pw{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);font-size:18px;cursor:pointer}
		.invalid-feedback{font-size:0.8rem;color:#ef4444;margin-top:5px}
		.remember-row{display:flex;align-items:center;gap:8px;margin:6px 0 18px}
		.remember-row input{accent-color:var(--navy)}
		.remember-row label{font-size:0.86rem;color:var(--muted)}
		.btn-submit{width:100%;padding:13px;border-radius:var(--radius-md);border:none;background:var(--navy);color:var(--white);font-weight:800;font-family:var(--font-display);font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all var(--transition)}
		.btn-submit:hover{background:#2d3f6b;transform:translateY(-2px)}
		.card-footer-link{text-align:center;margin-top:20px;font-size:0.88rem;color:var(--muted)}
		.card-footer-link a{color:var(--navy);font-weight:700;text-decoration:underline;text-underline-offset:3px}
		@media(max-width:520px){.login-card{padding:32px 20px}}
	</style>
</head>
<body>
	<div class="bg-shape bg-shape-1"></div>
	<div class="bg-shape bg-shape-2"></div>

	<div class="login-card">
		<a href="{{ route('landing') }}" class="back-link">
			<i class="bi bi-arrow-left"></i> Kembali ke landing page
		</a>

		<div class="card-header">
			<div class="card-logo">
				<img src="{{ asset('assets/images/logoWikrama.jpeg') }}" alt="Logo SMK Wikrama">
			</div>
			<h1>Masuk ke Akun</h1>
			<p>Login untuk mengakses sistem inventaris</p>
		</div>

		@if ($errors->has('email'))
			<div class="alert-error">
				<i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first('email') }}
			</div>
		@endif

		<form action="{{ route('login.process') }}" method="POST" id="loginForm">
			@csrf

			<div class="form-group">
				<label for="email">Email</label>
				<div class="input-wrap">
					<i class="bi bi-envelope-fill icon-left"></i>
					<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required autocomplete="email">
				</div>
			</div>

			<div class="form-group">
				<label for="password">Password</label>
				<div class="input-wrap has-toggle">
					<i class="bi bi-lock-fill icon-left"></i>
					<input type="password" id="password" name="password" placeholder="Masukkan password" class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required autocomplete="current-password">
					<button type="button" class="toggle-pw" data-target="password">
						<i class="bi bi-eye-fill" id="eye-password"></i>
					</button>
				</div>
				@error('password')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div class="remember-row">
				<input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
				<label for="remember">Ingat saya</label>
			</div>

			<button type="submit" class="btn-submit">
				<i class="bi bi-box-arrow-in-right"></i> Login
			</button>
		</form>
	</div>

	<script>
		document.querySelectorAll('.toggle-pw').forEach(btn => {
			btn.addEventListener('click', () => {
				const targetId = btn.getAttribute('data-target');
				const input = document.getElementById(targetId);
				const icon = document.getElementById('eye-' + targetId);
				if (input.type === 'password') {
					input.type = 'text';
					icon.className = 'bi bi-eye-slash-fill';
				} else {
					input.type = 'password';
					icon.className = 'bi bi-eye-fill';
				}
			});
		});
	</script>
</body>
</html>
