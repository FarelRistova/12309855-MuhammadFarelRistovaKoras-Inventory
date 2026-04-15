<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logoWikrama.jpeg') }}">
	<title>@yield('title', 'Dashboard') - SMK Wikrama</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

	<style>
		:root {
			--navy:#1a2744;--navy-light:#243258;--navy-dark:#111c38;
			--teal:#3ecfb2;--yellow:#f5a623;--green:#22c55e;--red:#f87171;
			--purple:#a78bfa;--white:#ffffff;--text:#1e293b;--muted:#64748b;
			--border:#e2e8f0;--light:#f0f4f8;--sidebar-w:240px;
			--font-display:'Plus Jakarta Sans','Segoe UI',Arial,sans-serif;
			--font-body:'Nunito','Segoe UI',Arial,sans-serif;
			--radius-sm:8px;--radius-md:16px;--radius-lg:24px;
			--shadow-sm:0 2px 8px rgba(0,0,0,0.06);
			--shadow-md:0 8px 24px rgba(0,0,0,0.10);
			--transition:0.3s ease;
		}
		*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
		html{scroll-behavior:smooth}
		body{font-family:var(--font-body);color:var(--text);background:var(--light);min-height:100vh;display:flex}
		a{text-decoration:none;color:inherit}

		.sidebar{width:var(--sidebar-w);min-height:100vh;background:var(--navy);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:200;transition:transform var(--transition)}
		.sidebar-brand{display:flex;align-items:center;gap:12px;padding:20px 20px 16px;border-bottom:1px solid rgba(255,255,255,0.08)}
		.sidebar-brand-logo{width:40px;height:40px;border-radius:var(--radius-sm);overflow:hidden;flex-shrink:0}
		.sidebar-brand-logo img{width:40px;height:40px;object-fit:cover}
		.sidebar-brand-text{display:flex;flex-direction:column}
		.sidebar-brand-text strong{font-family:var(--font-display);font-size:0.95rem;font-weight:800;color:var(--white);line-height:1.2}
		.sidebar-brand-text span{font-size:0.72rem;color:rgba(255,255,255,0.5);font-weight:500}

		.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto}
		.sidebar-section{margin-bottom:8px}
		.sidebar-section-label{font-size:0.7rem;font-weight:700;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:1.2px;padding:8px 20px 4px}
		.sidebar-item{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,0.6);font-size:0.9rem;font-weight:600;transition:all var(--transition);border-left:3px solid transparent;cursor:pointer}
		.sidebar-item i{font-size:18px;width:20px;text-align:center;flex-shrink:0}
		.sidebar-item:hover{color:var(--white);background:rgba(255,255,255,0.06);border-left-color:rgba(255,255,255,0.2)}
		.sidebar-item.active{color:var(--teal);background:rgba(62,207,178,0.1);border-left-color:var(--teal)}
		.sidebar-item.active i{color:var(--teal)}

		.sidebar-submenu{overflow:hidden;max-height:0;transition:max-height 0.3s ease}
		.sidebar-submenu.open{max-height:200px}
		.sidebar-subitem{display:flex;align-items:center;gap:8px;padding:8px 20px 8px 52px;color:rgba(255,255,255,0.5);font-size:0.85rem;font-weight:600;transition:all var(--transition)}
		.sidebar-subitem:hover{color:var(--white)}
		.sidebar-subitem.active{color:var(--teal)}
		.sidebar-subitem::before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0}
		.sidebar-chevron{margin-left:auto;font-size:14px;transition:transform var(--transition)}
		.sidebar-item.open .sidebar-chevron{transform:rotate(90deg)}

		/* =====================
			 MAIN LAYOUT
		===================== */
		.main-wrapper{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh}

		/* =====================
			 TOPBAR / NAVBAR
		===================== */
		.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow-sm)}
		.topbar-left{display:flex;align-items:center;gap:14px}
		.sidebar-toggle{background:none;border:none;cursor:pointer;color:var(--muted);font-size:22px;padding:4px;transition:color var(--transition);display:flex;align-items:center}
		.sidebar-toggle:hover{color:var(--navy)}
		.topbar-breadcrumb{display:flex;align-items:center;gap:6px;font-size:0.88rem;color:var(--muted)}
		.topbar-breadcrumb .current{color:var(--navy);font-weight:700;font-family:var(--font-display)}
		.topbar-right{display:flex;align-items:center;gap:12px}

		.user-dropdown{position:relative}
		.user-btn{display:flex;align-items:center;gap:8px;background:none;border:none;cursor:pointer;padding:6px 10px;border-radius:var(--radius-sm);transition:background var(--transition)}
		.user-btn:hover{background:var(--light)}
		.user-btn-avatar{width:34px;height:34px;border-radius:50%;background:var(--navy);display:flex;align-items:center;justify-content:center;color:var(--teal);font-size:16px}
		.user-btn-name{font-family:var(--font-display);font-size:0.88rem;font-weight:700;color:var(--navy)}
		.user-btn i.chevron{font-size:14px;color:var(--muted);transition:transform var(--transition)}
		.user-dropdown.open .user-btn i.chevron{transform:rotate(180deg)}
		.dropdown-menu{position:absolute;top:calc(100% + 8px);right:0;display:block;z-index:120;background:var(--white);border:1px solid var(--border);border-radius:var(--radius-md);box-shadow:var(--shadow-md);min-width:200px;padding:8px;opacity:0;visibility:hidden;transform:translateY(-8px);transition:all var(--transition)}
		.user-dropdown.open .dropdown-menu{opacity:1;visibility:visible;transform:translateY(0)}
		.dropdown-info{padding:10px 12px 12px;border-bottom:1px solid var(--border);margin-bottom:6px}
		.dropdown-info strong{display:block;font-family:var(--font-display);font-size:0.9rem;font-weight:800;color:var(--navy)}
		.dropdown-info span{font-size:0.78rem;color:var(--muted)}
		.dropdown-item{display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:var(--radius-sm);font-size:0.88rem;color:var(--text);transition:all var(--transition);cursor:pointer;border:none;background:none;width:100%;text-align:left;font-family:var(--font-body)}
		.dropdown-item:hover{background:var(--light);color:var(--navy)}
		.dropdown-item.danger{color:#ef4444}
		.dropdown-item.danger:hover{background:#fef2f2;color:#dc2626}
		.dropdown-item i{font-size:16px;width:18px;text-align:center}

		.icon-btn{background:none;border:none;cursor:pointer;color:var(--muted);font-size:20px;padding:6px 8px;border-radius:var(--radius-sm);transition:all var(--transition);display:flex;align-items:center}
		.icon-btn:hover{background:var(--light);color:var(--navy)}
		.dropdown-role-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;font-size:0.72rem;font-weight:700;font-family:var(--font-display)}
		.dropdown-role-badge.badge-admin{background:rgba(245,166,35,0.15);color:#d97706}
		.dropdown-role-badge.badge-staff{background:rgba(62,207,178,0.15);color:#059669}

		/* =====================
			 PAGE CONTENT
		===================== */
		.page-content{flex:1;padding:28px}

		/* =====================
			 FOOTER
		===================== */
		.page-footer{background:var(--white);border-top:1px solid var(--border);padding:16px 28px;display:flex;align-items:center;justify-content:space-between}
		.page-footer p{font-size:0.82rem;color:var(--muted)}
		.page-footer a{color:var(--teal);font-weight:600}

		.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:199}

		@media(max-width:900px){
			.sidebar{transform:translateX(calc(-1 * var(--sidebar-w)))}
			.sidebar.open{transform:translateX(0)}
			.sidebar-overlay.active{display:block}
			.main-wrapper{margin-left:0}
		}
		@media(max-width:600px){
			.page-content{padding:16px}
			.topbar{padding:0 16px}
			.page-footer{padding:14px 16px;flex-direction:column;gap:4px;align-items:flex-start}
		}
	</style>

	@stack('styles')
</head>
<body>

	<div class="sidebar-overlay" id="sidebarOverlay"></div>

	@include('layouts.partials.sidebar')

	<div class="main-wrapper">
		@include('layouts.partials.navbar', ['pageTitle' => trim($__env->yieldContent('title', 'Dashboard'))])

		<main class="page-content">
			@yield('content')
		</main>

		@include('layouts.partials.footer')
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const sidebar = document.getElementById('sidebar');
			const overlay = document.getElementById('sidebarOverlay');
			const toggleBtn = document.getElementById('sidebarToggle');

			if (toggleBtn && sidebar && overlay) {
				toggleBtn.addEventListener('click', () => {
					sidebar.classList.toggle('open');
					overlay.classList.toggle('active');
				});

				overlay.addEventListener('click', () => {
					sidebar.classList.remove('open');
					overlay.classList.remove('active');
				});
			}

			document.querySelectorAll('.sidebar-has-sub').forEach(toggle => {
				toggle.addEventListener('click', () => {
					const submenuId = toggle.dataset.submenu;
					const submenu = document.getElementById(submenuId);
					if (!submenu) return;
					toggle.classList.toggle('open');
					submenu.classList.toggle('open');
				});
			});
		});
	</script>

	@stack('scripts')
</body>
</html>
