<meta charset="utf-8" />
<title>@yield('title', 'Dashboard') | {{ config('app.name', 'Velzon') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="Premium Admin & Dashboard" name="description" />
<meta content="Themesbrand" name="author" />
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- App favicon --}}
<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

{{-- Layout config Js --}}
<script src="{{ asset('assets/js/layout.js') }}"></script>

{{-- Bootstrap Css --}}
<link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

{{-- Icons Css --}}
<link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

{{-- DataTables Vendor Css --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

{{-- App Css --}}
<link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

{{-- Custom Css --}}
<link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

@stack('styles')