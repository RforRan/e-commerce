<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Roksyn - Bootstrap 5 Admin Template')</title>

<!--plugins-->
<link href="{{ asset('admin/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet">
<link href="{{ asset('admin/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet">
<link href="{{ asset('admin/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet">
<!-- loader-->
<link href="{{ asset('admin/css/pace.min.css') }}" rel="stylesheet">
<script src="{{ asset('admin/js/pace.min.js') }}"></script>
<!--Styles-->
<link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('admin/css/icons.css') }}">

<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="{{ asset('admin/css/main.css') }}" rel="stylesheet">
<link href="{{ asset('admin/css/dark-theme.css') }}" rel="stylesheet">
<link href="{{ asset('admin/css/semi-dark-theme.css') }}" rel="stylesheet">
<link href="{{ asset('admin/css/minimal-theme.css') }}" rel="stylesheet">
<link href="{{ asset('admin/css/shadow-theme.css') }}" rel="stylesheet">

@stack('css')