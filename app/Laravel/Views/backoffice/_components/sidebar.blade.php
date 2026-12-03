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
            class="nav-link {{ request()->routeIs('backoffice.admin_account_management.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-label">Admin Account Management</span>
        </a>
        <a href="{{ route('backoffice.user_account_management.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.user_account_management.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-label">User Account Management</span>
        </a>
        <a href="{{ route('backoffice.article_management.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.article_management.*') ? 'active' : '' }}">
            <i class="bi bi-folder-fill nav-icon"></i>
            <span class="nav-label">Article Management</span>
        </a>

        <div class="sidebar-section-title">Content Management System</div>


        <a href="{{ route('backoffice.cms.home.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.cms.home*') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill nav-icon"></i>
            <span class="nav-label">Home Page</span>
        </a>
        <a href="{{ route('backoffice.cms.about.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.cms.about.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-person-fill nav-icon"></i>
            <span class="nav-label">About Us Page</span>
        </a>
        <a href="{{ route('backoffice.cms.faq.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.cms.faq.*') ? 'active' : '' }}">
            <i class="bi bi-question-circle-fill nav-icon"></i>
            <span class="nav-label">FAQ Section</span>
        </a>
        <a href="{{ route('backoffice.cms.contact.index') }}"
            class="nav-link {{ request()->routeIs('backoffice.cms.contact.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill nav-icon"></i>
            <span class="nav-label">Contact Us Page</span>
        </a>
    </nav>
</aside>
