<!DOCTYPE html>
<html lang="en">

<head>
    @include('web._components.metas')
    @include('web._components.styles')
    @yield('page-styles')
</head>

<body class="container min-vh-100 d-flex flex-column gap-4">
    @include('web._components.topbar')

    @yield('content')

    @include('web._components.scripts')
    @yield('page-scripts')
    @include('web._components.footer')
</body>

</html>
