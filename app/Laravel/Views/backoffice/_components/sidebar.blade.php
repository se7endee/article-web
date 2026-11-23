<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <nav class="sidebar-nav">

        <div class="sidebar-section-title">Overview</div>

        <a href="{{ route('backoffice.dashboard') }}"
            class="nav-link {{ request()->routeIs('backoffice.dashboard') ? 'active' : '' }}" data-label="Dashboard">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="sidebar-section-title">Main</div>



        <a href="{{ route('backoffice.admin_account_management.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.admin_account_management.*') ? 'active' : '' }}"
            data-label="Admin Account Management">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-label">Admin Account Management</span>
        </a>

        <a href="{{ route('backoffice.user_account_management.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.user_account_management.*') ? 'active' : '' }}"
            data-label="Admin Account Management">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-label">User Account Management</span>
        </a>

    </nav>
</aside>
