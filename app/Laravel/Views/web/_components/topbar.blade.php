<header>
    <div class="top-strip">
        <span>{{ now()->format('l, d F Y') }}</span>
        @guest
            <span>You are viewing as a guest</span>
        @endguest
    </div>

    <div class="masthead">
        <a href="{{ route('web.home') }}" class="nameplate">Lorem Ipsum</a>
    </div>
</header>

<nav class="navbar navbar-expand-lg navbar-light main-nav sticky-top">
    <div class="container-fluid px-0">
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('web.home') ? 'active' : '' }}"
                        href="{{ route('web.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('web.articles*') ? 'active' : '' }}"
                        href="{{ route('web.articles') }}">Articles</a>
                </li>
                {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.featured') ? 'active' : '' }}"
                            href="{{ route('web.featured') }}">Featured</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.trending') ? 'active' : '' }}"
                            href="{{ route('web.trending') }}">Trending</a>
                    </li> --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('web.about') ? 'active' : '' }}"
                        href="{{ route('web.about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('web.contact') ? 'active' : '' }}"
                        href="{{ route('web.contact') }}">Contact Us</a>
                </li>
            </ul>

            <div class="top-strip">
                <span>
                    @auth
                        <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle mx-1" width="25"
                            height="25" alt="">

                        <a>
                            {{ auth()->user()->first_name . ' ' . auth()->user()->last_name }} &middot;
                        </a>
                        <a href="{{ route('portal.dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('portal.auth.login') }}">Sign in</a>
                    @endauth
                </span>
            </div>
        </div>
    </div>
</nav>
