<header class="top-header d-flex align-items-center justify-content-between px-3 gap-3">
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="sidebarToggle" class="icon-btn" aria-label="Toggle sidebar" aria-controls="sidebar"
            aria-expanded="true">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('web.home') }}" class="anton-regular fs-5 m-0 text-decoration-none text-black"> Lorem Ipsum</a>
    </div>

    <div class="d-flex align-items-center gap-1 gap-sm-2">
        @if (!auth()->user()->domain)
            <a href="{{ route('portal.settings.domain') }}"
                class="btn-primary-ink-danger px-3 py-2 d-none d-lg-block ">Set up my domain</a>
        @endif

        <div class="dropdown">
            <button type="button" class="profile-toggle btn p-0 border-0 bg-transparent" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open user menu">
                <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle" width="36"
                    height="36" alt="Profile">
            </button>

            <ul class="dropdown-menu dropdown-menu-end header-menu p-2" aria-labelledby="userDropdown">
                <li class="px-2 py-1 d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle" width="40"
                        height="40" alt="">
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate">
                            {{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}</div>
                        <small class="text-muted d-block text-truncate">{{ auth()->user()->email }}</small>
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('portal.settings.profile') }}">
                        <i class="bi bi-gear-wide-connected"></i> Settings
                    </a>
                </li>
                @if (auth()->user()->domain)
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2"
                            href="{{ route('domain.home', auth()->user()->domain) }}" target="_blank">
                            <i class="bi bi-eye-fill"></i> Preview My Website
                        </a>
                    </li>
                @endif

                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('portal.logout') }}">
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
