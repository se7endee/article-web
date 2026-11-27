<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <nav class="sidebar-nav">

        <div class="sidebar-section-title">Overview</div>

        <a href="{{ route('portal.dashboard') }}"
            class="nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}" data-label="Dashboard">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="sidebar-section-title">Content Management System</div>

        <a href="{{ route('portal.cms.article') }}"
            class="nav-link {{ request()->routeIs('portal.cms.article*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Article</span>
        </a>
        <a href="{{ route('portal.cms.home') }}"
            class="nav-link {{ request()->routeIs('portal.cms.home*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Home</span>
        </a>
        <a href="{{ route('portal.cms.about') }}"
            class="nav-link {{ request()->routeIs('portal.cms.about*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">About Us</span>
        </a>
        <a href="{{ route('portal.cms.contact') }}"
            class="nav-link {{ request()->routeIs('portal.cms.contact*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Contact Us</span>
        </a>
        <a href="{{ route('portal.cms.faq') }}"
            class="nav-link {{ request()->routeIs('portal.cms.faq*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">FAQ</span>
        </a>

    </nav>
</aside>
