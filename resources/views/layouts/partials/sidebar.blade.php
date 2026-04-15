{{--
  SIDEBAR COMPONENT
  Penggunaan: @include('components.sidebar')
  Pastikan $user atau auth()->user() tersedia di view
--}}

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-logo">
            <img src="{{ asset('assets/images/logoWikrama.jpeg') }}" alt="Logo SMK Wikrama">
        </div>
        <div class="sidebar-brand-text">
            <strong>SMK Wikrama</strong>
            <span>Inventory System</span>
        </div>
    </div>

    <nav class="sidebar-nav">

        <div class="sidebar-section">
            <div class="sidebar-section-label">Menu</div>
            <a href="{{ route('dashboard') }}"
                class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                Dashboard
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Items Data</div>

            {{-- Categories - hanya admin --}}
            @if (auth()->user()->isAdmin())
                <a href="{{ route('categories.index') }}"
                    class="sidebar-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tag-fill"></i>
                    Categories
                </a>
            @endif

            <a href="{{ route('items.index') }}"
                class="sidebar-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                Items
            </a>

            @if (auth()->user()->isStaff())
                <a href="{{ route('lendings.index') }}"
                    class="sidebar-item {{ request()->routeIs('lendings.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    Lending
                </a>
            @endif
        </div>

        <div class="sidebar-section">
            @if (auth()->user()->isAdmin())
                <div class="sidebar-section-label">Accounts</div>
            @endif
            <div class="sidebar-item sidebar-has-sub {{ request()->routeIs('users.*') || request()->routeIs('profile.*') ? 'open active' : '' }}"
                data-submenu="sub-users">
                <i class="bi bi-people-fill"></i>
                Users
                <i class="bi bi-chevron-right sidebar-chevron"></i>
            </div>
            <div class="sidebar-submenu {{ request()->routeIs('users.*') || request()->routeIs('profile.*') ? 'open' : '' }}"
                id="sub-users">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('users.admin') }}"
                        class="sidebar-subitem {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        Admin
                    </a>
                    <a href="{{ route('users.operator') }}"
                        class="sidebar-subitem {{ request()->routeIs('users.create') ? 'active' : '' }}">
                        Operator
                    </a>
                @endif
                @if (auth()->user()->isStaff())
                    <a href="{{ route('profile.edit') }}"
                        class="sidebar-subitem {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        Edit
                    </a>
                @endif
            </div>
        </div>

    </nav>

</aside>
