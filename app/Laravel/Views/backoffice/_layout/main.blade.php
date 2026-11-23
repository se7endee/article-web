<!DOCTYPE html>
<html lang="en" class="no-transition">

<head>
    @include('backoffice._components.metas')
    @include('backoffice._components.styles')
    @yield('page-styles')
</head>

<body class="min-vh-100 d-flex flex-column gap-4">
    @include('backoffice._components.topbar')

    <div class="wrapper">
        @include('backoffice._components.sidebar')
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <main class="main-content">
            @include('backoffice._components.notifications')
            @yield('content')
        </main>
    </div>

    @include('backoffice._components.scripts')
    @yield('page-scripts')
</body>

</html>
