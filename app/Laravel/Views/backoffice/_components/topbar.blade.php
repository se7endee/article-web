<header class="top-header d-flex align-items-center justify-content-between px-3 gap-3">
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="sidebarToggle" class="icon-btn" aria-label="Toggle sidebar" aria-controls="sidebar"
            aria-expanded="true">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('backoffice.admin_account_management.index') }}"
            class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="brand-name anton-regular d-none d-sm-inline">Lorem Ipsum</span>
        </a>
    </div>

    <div class="d-flex align-items-center gap-1 gap-sm-2">

        <div class="dropdown">
            <button type="button" class="profile-toggle btn p-0 border-0 bg-transparent" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open user menu">
                <img src="{{ asset('assets/images/einstein.jpg') }}"
                    class="rounded-circle border border-2 border-white shadow-sm" width="40" height="40"
                    alt="Profile">
            </button>

            <ul class="dropdown-menu dropdown-menu-end header-menu shadow border-0 p-2" aria-labelledby="userDropdown">
                <li class="px-2 py-1 d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle" width="40"
                        height="40" alt="">
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate">{{ auth('admin')->user()->username }}</div>
                        <small class="text-muted d-block text-truncate">{{ auth('admin')->user()->email }}</small>
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('backoffice.admin_account_management.show', auth('admin')->user()->id) }}">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('backoffice.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
