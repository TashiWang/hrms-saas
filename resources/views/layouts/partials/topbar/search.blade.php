<form class="app-search d-none d-md-block">
    <div class="position-relative">
        <input type="text" class="form-control" placeholder="{{ __('Search...') }}"
            autocomplete="off" id="search-options" value="">
        <span class="mdi mdi-magnify search-widget-icon"></span>
        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
            id="search-close-options"></span>
    </div>
    <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
        <div data-simplebar style="max-height: 320px;">

            <div class="dropdown-header">
                <h6 class="text-overflow text-muted mb-0 text-uppercase">{{ __('Recent Searches') }}</h6>
            </div>

            <div class="dropdown-item bg-transparent text-wrap">
                <a href="{{ route('dashboard') }}" class="btn btn-soft-secondary btn-sm rounded-pill">
                    how to setup <i class="mdi mdi-magnify ms-1"></i>
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-soft-secondary btn-sm rounded-pill">
                    buttons <i class="mdi mdi-magnify ms-1"></i>
                </a>
            </div>

            <div class="dropdown-header mt-2">
                <h6 class="text-overflow text-muted mb-1 text-uppercase">{{ __('Pages') }}</h6>
            </div>

            <a href="javascript:void(0);" class="dropdown-item notify-item">
                <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                <span>{{ __('Analytics Dashboard') }}</span>
            </a>

            <a href="javascript:void(0);" class="dropdown-item notify-item">
                <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                <span>{{ __('Help Center') }}</span>
            </a>

            <a href="javascript:void(0);" class="dropdown-item notify-item">
                <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                <span>{{ __('My account settings') }}</span>
            </a>

            <div class="dropdown-header mt-2">
                <h6 class="text-overflow text-muted mb-2 text-uppercase">{{ __('Members') }}</h6>
            </div>

            <div class="notification-list">
                @foreach ($searchMembers ?? [] as $member)
                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                        <div class="d-flex">
                            <img src="{{ asset('assets/images/users/' . $member['avatar']) }}"
                                class="me-3 rounded-circle avatar-xs" alt="user-pic">
                            <div class="flex-grow-1">
                                <h6 class="m-0">{{ $member['name'] }}</h6>
                                <span class="fs-11 mb-0 text-muted">{{ $member['role'] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                {{-- Fallback static members if no data passed --}}
                @if (empty($searchMembers))
                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                        <div class="d-flex">
                            <img src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                class="me-3 rounded-circle avatar-xs" alt="user-pic">
                            <div class="flex-grow-1">
                                <h6 class="m-0">Angela Bernier</h6>
                                <span class="fs-11 mb-0 text-muted">Manager</span>
                            </div>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                        <div class="d-flex">
                            <img src="{{ asset('assets/images/users/avatar-3.jpg') }}"
                                class="me-3 rounded-circle avatar-xs" alt="user-pic">
                            <div class="flex-grow-1">
                                <h6 class="m-0">David Grasso</h6>
                                <span class="fs-11 mb-0 text-muted">Web Designer</span>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>

        
    </div>
</form>