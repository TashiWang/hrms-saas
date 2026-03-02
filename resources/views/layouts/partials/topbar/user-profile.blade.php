<div class="dropdown ms-sm-3 header-item topbar-user">
    <button type="button" class="btn material-shadow-none"
        id="page-header-user-dropdown"
        data-bs-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false">
        <span class="d-flex align-items-center">
            <img class="rounded-circle header-profile-user"
                src="{{ auth()->user()->avatar ?? asset('assets/images/users/avatar-1.jpg') }}"
                alt="Header Avatar">
            <span class="text-start ms-xl-2">
                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                    {{ auth()->user()->name ?? 'Anna Adame' }}
                </span>
                <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">
                    {{ auth()->user()->position ?? 'Founder' }}
                </span>
            </span>
        </span>
    </button>
    <div class="dropdown-menu dropdown-menu-end">
        <h6 class="dropdown-header">{{ __('Welcome') }} {{ auth()->user()->name ?? 'Anna' }}!</h6>

        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Profile') }}</span>
        </a>
        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Messages') }}</span>
        </a>
        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Taskboard') }}</span>
        </a>
        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Help') }}</span>
        </a>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">
                {{ __('Balance') }}: <b>${{ auth()->user()->balance ?? '5971.67' }}</b>
            </span>
        </a>
        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <span class="badge bg-success-subtle text-success mt-1 float-end">{{ __('New') }}</span>
            <i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Settings') }}</span>
        </a>
        <a class="dropdown-item" href="{{ route('dashboard') }}">
            <i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
            <span class="align-middle">{{ __('Lock screen') }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a class="dropdown-item" href="{{ route('logout') }}"
                onclick="event.preventDefault(); this.closest('form').submit();">
                <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                <span class="align-middle">{{ __('Logout') }}</span>
            </a>
        </form>
    </div>
</div>