<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-layout="vertical"
    data-topbar="light"
    data-sidebar="dark"
    data-sidebar-size="lg"
    data-sidebar-image="none"
    data-preloader="disable"
    data-theme="default"
    data-theme-colors="default">

<head>
    @include('layouts.partials.head')
</head>

<body>

    {{-- Begin page --}}
    <div id="layout-wrapper">

        @include('layouts.partials.topbar')

        @include('layouts.partials.modals.remove-notification')

        @include('layouts.partials.sidebar')

        <div class="vertical-overlay"></div>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            @include('layouts.partials.footer')

        </div>

    </div>
    @include('layouts.partials.back-to-top')

    @include('layouts.partials.preloader')

    @include('layouts.partials.theme-customizer')

    @include('layouts.partials.scripts')

    @stack('scripts')

</body>
</html>