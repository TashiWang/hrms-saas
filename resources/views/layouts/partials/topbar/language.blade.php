@php
    $languages = [
        ['code' => 'en', 'flag' => 'us.svg',      'label' => 'English',  'native' => 'English'],
        ['code' => 'sp', 'flag' => 'spain.svg',    'label' => 'Spanish',  'native' => 'Española'],
        ['code' => 'gr', 'flag' => 'germany.svg',  'label' => 'German',   'native' => 'Deutsche'],
        ['code' => 'it', 'flag' => 'italy.svg',    'label' => 'Italian',  'native' => 'Italiana'],
        ['code' => 'ru', 'flag' => 'russia.svg',   'label' => 'Russian',  'native' => 'русский'],
        ['code' => 'ch', 'flag' => 'china.svg',    'label' => 'Chinese',  'native' => '中国人'],
        ['code' => 'fr', 'flag' => 'french.svg',   'label' => 'French',   'native' => 'français'],
        ['code' => 'ar', 'flag' => 'ae.svg',       'label' => 'Arabic',   'native' => 'Arabic'],
    ];
@endphp

<div class="dropdown ms-1 topbar-head-dropdown header-item">
    <button type="button"
        class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
        data-bs-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false">
        <img id="header-lang-img"
            src="{{ asset('assets/images/flags/' . (session('locale_flag', 'us.svg'))) }}"
            alt="Header Language" height="20" class="rounded">
    </button>
    <div class="dropdown-menu dropdown-menu-end">
        @foreach ($languages as $lang)
            <a href="javascript:void(0);"
                class="dropdown-item notify-item language py-2"
                data-lang="{{ $lang['code'] }}"
                title="{{ $lang['label'] }}">
                <img src="{{ asset('assets/images/flags/' . $lang['flag']) }}"
                    alt="{{ $lang['label'] }}" class="me-2 rounded" height="18">
                <span class="align-middle">{{ $lang['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>