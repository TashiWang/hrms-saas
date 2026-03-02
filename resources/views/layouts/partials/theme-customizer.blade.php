<div class="customizer-setting d-none d-md-block">
    <div class="btn-info rounded-pill shadow-lg btn btn-icon btn-lg p-2"
        data-bs-toggle="offcanvas"
        data-bs-target="#theme-settings-offcanvas"
        aria-controls="theme-settings-offcanvas">
        <i class='mdi mdi-spin mdi-cog-outline fs-22'></i>
    </div>
</div>

{{-- Theme Settings Offcanvas --}}
<div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">
    <div class="d-flex align-items-center bg-primary bg-gradient p-3 offcanvas-header">
        <h5 class="m-0 me-2 text-white">{{ __('Theme Customizer') }}</h5>
        <button type="button" class="btn-close btn-close-white ms-auto"
            id="customizerclose-btn"
            data-bs-dismiss="offcanvas"
            aria-label="{{ __('Close') }}">
        </button>
    </div>
    <div class="offcanvas-body p-0">
        <div data-simplebar class="h-100">
            <div class="p-4">

                {{-- Layout --}}
                <h6 class="mb-0 fw-semibold text-uppercase">{{ __('Layout') }}</h6>
                <p class="text-muted">{{ __('Choose your layout') }}</p>
                <div class="row gy-3">
                    @foreach ([
                        ['id' => '01', 'value' => 'vertical',   'label' => 'Vertical'],
                        ['id' => '02', 'value' => 'horizontal', 'label' => 'Horizontal'],
                        ['id' => '03', 'value' => 'twocolumn',  'label' => 'Two Column'],
                        ['id' => '04', 'value' => 'semibox',    'label' => 'Semi Box'],
                    ] as $layout)
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout{{ $layout['id'] }}"
                                    name="data-layout" type="radio"
                                    value="{{ $layout['value'] }}"
                                    class="form-check-input">
                                <label class="form-check-label p-0 avatar-md w-100 material-shadow"
                                    for="customizer-layout{{ $layout['id'] }}">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __($layout['label']) }}</h5>
                        </div>
                    @endforeach
                </div>

                <div class="form-check form-switch form-switch-md mb-3 mt-4">
                    <input type="checkbox" class="form-check-input" id="sidebarUserProfile">
                    <label class="form-check-label" for="sidebarUserProfile">
                        {{ __('Sidebar User Profile Avatar') }}
                    </label>
                </div>

                {{-- Color Scheme --}}
                <h6 class="mt-4 mb-0 fw-semibold text-uppercase">{{ __('Color Scheme') }}</h6>
                <p class="text-muted">{{ __('Choose Light or Dark Scheme.') }}</p>
                <div class="colorscheme-cardradio">
                    <div class="row">
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio"
                                    name="data-bs-theme" id="layout-mode-light" value="light">
                                <label class="form-check-label p-0 avatar-md w-100 material-shadow"
                                    for="layout-mode-light">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __('Light') }}</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio dark">
                                <input class="form-check-input" type="radio"
                                    name="data-bs-theme" id="layout-mode-dark" value="dark">
                                <label class="form-check-label p-0 avatar-md w-100 bg-dark material-shadow"
                                    for="layout-mode-dark">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-white bg-opacity-10 d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-white bg-opacity-10 rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-white bg-opacity-10"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-white bg-opacity-10 d-block p-1"></span>
                                                <span class="bg-white bg-opacity-10 d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __('Dark') }}</h5>
                        </div>
                    </div>
                </div>

                {{-- Topbar Color --}}
                <h6 class="mt-4 mb-0 fw-semibold text-uppercase">{{ __('Topbar Color') }}</h6>
                <p class="text-muted">{{ __('Choose Light or Dark Topbar Color.') }}</p>
                <div class="row">
                    @foreach ([['id' => 'light', 'label' => 'Light'], ['id' => 'dark', 'label' => 'Dark']] as $option)
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio"
                                    name="data-topbar"
                                    id="topbar-color-{{ $option['id'] }}"
                                    value="{{ $option['id'] }}">
                                <label class="form-check-label p-0 avatar-md w-100 material-shadow"
                                    for="topbar-color-{{ $option['id'] }}">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="{{ $option['id'] === 'dark' ? 'bg-primary' : 'bg-light' }} d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __($option['label']) }}</h5>
                        </div>
                    @endforeach
                </div>

                {{-- Sidebar Color --}}
                <h6 class="mt-4 mb-0 fw-semibold text-uppercase">{{ __('Sidebar Color') }}</h6>
                <p class="text-muted">{{ __('Choose a color of Sidebar.') }}</p>
                <div class="row">
                    @foreach ([['id' => 'light', 'label' => 'Light'], ['id' => 'dark', 'label' => 'Dark']] as $option)
                        <div class="col-4">
                            <div class="form-check sidebar-setting card-radio"
                                data-bs-toggle="collapse" data-bs-target="#collapseBgGradient.show">
                                <input class="form-check-input" type="radio"
                                    name="data-sidebar"
                                    id="sidebar-color-{{ $option['id'] }}"
                                    value="{{ $option['id'] }}">
                                <label class="form-check-label p-0 avatar-md w-100 material-shadow"
                                    for="sidebar-color-{{ $option['id'] }}">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="{{ $option['id'] === 'dark' ? 'bg-primary' : 'bg-white border-end' }} d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 {{ $option['id'] === 'dark' ? 'bg-white bg-opacity-10' : 'bg-primary-subtle' }} rounded mb-2"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __($option['label']) }}</h5>
                        </div>
                    @endforeach
                </div>

                {{-- Preloader --}}
                <h6 class="mt-4 mb-0 fw-semibold text-uppercase">{{ __('Preloader') }}</h6>
                <p class="text-muted">{{ __('Choose a preloader.') }}</p>
                <div class="row">
                    @foreach ([['value' => 'enable', 'label' => 'Enable'], ['value' => 'disable', 'label' => 'Disable']] as $option)
                        <div class="col-4">
                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio"
                                    name="data-preloader"
                                    id="preloader-view-{{ $option['value'] }}"
                                    value="{{ $option['value'] }}">
                                <label class="form-check-label p-0 avatar-md w-100 material-shadow"
                                    for="preloader-view-{{ $option['value'] }}">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">{{ __($option['label']) }}</h5>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
    <div class="offcanvas-footer border-top p-3 text-center">
        <div class="row">
            <div class="col-6">
                <button type="button" class="btn btn-light w-100" id="reset-layout">
                    {{ __('Reset') }}
                </button>
            </div>
            <div class="col-6">
                <a href="https://1.envato.market/velzon-admin" target="_blank"
                    class="btn btn-primary w-100">
                    {{ __('Buy Now') }}
                </a>
            </div>
        </div>
    </div>
</div>