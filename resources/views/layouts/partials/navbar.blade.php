<header class="topbar">
  <div class="topbar-left">

    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
      <i class="bi bi-list"></i>
    </button>

    <div class="topbar-breadcrumb">
      <span>SMK Wikrama</span>
      <i class="bi bi-chevron-right" style="font-size:12px;opacity:0.5"></i>
      <span class="current">{{ $pageTitle ?? 'Dashboard' }}</span>
    </div>
  </div>

  <div class="topbar-right">

    <div class="user-dropdown" id="userDropdown">
      <button class="user-btn" id="userBtn">
        <div class="user-btn-avatar">
          <i class="bi bi-person-fill"></i>
        </div>
        <span class="user-btn-name">{{ auth()->user()->name }}</span>
        <i class="bi bi-chevron-down chevron"></i>
      </button>

      <div class="dropdown-menu" id="dropdownMenu">
        <div class="dropdown-info">
          <strong>{{ auth()->user()->name }}</strong>
          <span>{{ auth()->user()->email }}</span>
          <div style="margin-top:4px">
            <span class="dropdown-role-badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
              <i class="bi bi-{{ auth()->user()->isAdmin() ? 'shield-fill-check' : 'person-badge-fill' }}"></i>
              {{ ucfirst(auth()->user()->role) }}
            </span>
          </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" id="logoutForm">
          @csrf
          <button type="submit" class="dropdown-item danger">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </form>
      </div>
    </div>

  </div>
</header>

<style>
  .icon-btn{background:none;border:none;cursor:pointer;color:var(--muted);font-size:20px;padding:6px 8px;border-radius:var(--radius-sm);transition:all var(--transition);display:flex;align-items:center}
  .icon-btn:hover{background:var(--light);color:var(--navy)}
  .dropdown-role-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;font-size:0.72rem;font-weight:700;font-family:var(--font-display)}
  .dropdown-role-badge.badge-admin{background:rgba(245,166,35,0.15);color:#d97706}
  .dropdown-role-badge.badge-staff{background:rgba(62,207,178,0.15);color:#059669}
</style>

<script>
  (function() {
    const userDropdown = document.getElementById('userDropdown');
    const userBtn      = document.getElementById('userBtn');
    if (!userBtn) return;

    userBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdown.classList.toggle('open');
    });
    document.addEventListener('click', () => userDropdown.classList.remove('open'));
    document.getElementById('dropdownMenu')?.addEventListener('click', e => e.stopPropagation());
  })();
</script>
