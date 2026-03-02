@php
    $apps = [
        ['name' => 'GitHub',     'img' => 'github.png'],
        ['name' => 'Bitbucket',  'img' => 'bitbucket.png'],
        ['name' => 'Dribbble',   'img' => 'dribbble.png'],
        ['name' => 'Dropbox',    'img' => 'dropbox.png'],
        ['name' => 'Mail Chimp', 'img' => 'mail_chimp.png'],
        ['name' => 'Slack',      'img' => 'slack.png'],
    ];
@endphp

<div class="dropdown topbar-head-dropdown ms-1 header-item">
    <button type="button"
        class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
        data-bs-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false">
        <i class='bx bx-category-alt fs-22'></i>
    </button>
    <div class="dropdown-menu dropdown-menu-lg p-0 dropdown-menu-end">
        <div class="p-3 border-top-0 border-start-0 border-end-0 border-dashed border">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 fw-semibold fs-15">{{ __('Web Apps') }}</h6>
                </div>
                <div class="col-auto">
                    <a href="#!" class="btn btn-sm btn-soft-info">
                        {{ __('View All Apps') }}
                        <i class="ri-arrow-right-s-line align-middle"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="p-2">
            <div class="row g-0">
                @foreach ($apps as $index => $app)
                    @if ($index % 3 === 0 && $index !== 0)
                        </div><div class="row g-0">
                    @endif
                    <div class="col">
                        <a class="dropdown-icon-item" href="#!">
                            <img src="{{ asset('assets/images/brands/' . $app['img']) }}"
                                alt="{{ $app['name'] }}">
                            <span>{{ $app['name'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>