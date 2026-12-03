<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <nav class="sidebar-nav">

        <div class="sidebar-section-title">Overview</div>

        <a href="{{ route('portal.dashboard') }}"
            class="nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}" data-label="Dashboard">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="sidebar-section-title">Content Management System</div>

        <a href="{{ route('portal.article.index') }}"
            class="nav-link {{ request()->routeIs('portal.cms.article*') ? 'active' : '' }}">
            <i class="bi bi-house nav-icon"></i>
            <span class="nav-label">Article</span>
        </a>
    </nav>
</aside>
