<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/brand/logo3.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/brand/logo3.png') }}" alt="" height="17">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/brand/logo3.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/brand/logo3.png') }}" alt="" height="17">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded header-profile-user" src="{{ auth()->user()->profile_picture }}" alt="Header Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text">{{ auth()->user()->name }}</span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text">
                        <i class="ri ri-circle-fill fs-10 text-success align-baseline"></i>
                        <span class="align-middle">Online</span>
                    </span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <h6 class="dropdown-header">Welcome {{ auth()->user()->name }}!</h6>
            <a class="dropdown-item" href="#">
                <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                <span class="align-middle">Profile</span>
            </a>
            <a class="dropdown-item" href="#">
                <i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
                <span class="align-middle">Change Password</span>
            </a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="dropdown-item" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                    <span class="align-middle">Logout</span>
                </a>
            </form>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu</span></li>

                @php
                    $dashboardIconColor = $menus->first()->icon_color
                        ?? config('global.default_menu_icon_color');
                @endphp
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                        <i class="ri-dashboard-2-line" style="color: {{ $dashboardIconColor }}"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Dynamic Menus --}}
                @foreach ($menus as $menu)
                    <li class="nav-item">
                        @if ($menu->systemSubMenus->isNotEmpty())
                            <a class="nav-link menu-link" href="#sidebarMenu{{ $menu->id }}"
                                data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="sidebarMenu{{ $menu->id }}">
                                <i class="fa {{ $menu->icon }}" style="color: {{ $menu->icon_color ?? config('global.default_menu_icon_color') }}"></i>
                                <span>{{ $menu->name }}</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarMenu{{ $menu->id }}">
                                <ul class="nav nav-sm flex-column">
                                    @foreach ($menu->systemSubMenus as $systemSubMenu)
                                        <li class="nav-item">
                                            <a href="{{ url($systemSubMenu->route) }}"
                                                class="nav-link {{ request()->is(ltrim($systemSubMenu->route, '/')) ? 'active' : '' }}">
                                                {{ $systemSubMenu->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <a class="nav-link menu-link" href="{{ url($menu->route ?? '#') }}">
                                <i class="fa {{ $menu->icon }}" style="color: {{ $menu->icon_color ?? config('global.default_menu_icon_color') }}"></i>
                                <span>{{ $menu->name }}</span>
                            </a>
                        @endif
                    </li>
                @endforeach

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>