<!DOCTYPE html>
<html lang="en">

<head>
    @include('portal._components.metas')
    @include('portal._components.styles')
    @yield('page-styles')
</head>

<body class="min-vh-100 d-flex flex-column gap-4">
    @include('portal._components.topbar')
    <div class="wrapper">
        @include('portal._components.sidebar')
        <div class="main-content">
            @include('portal._components.notifications')
            @yield('content')
        </div>

    </div>

    @include('portal._components.scripts')
    @yield('page-scripts')
</body>

</html>
