<meta charset="UTF-8">
<meta name="description" content="Fashi Template">
<meta name="keywords" content="Fashi, site, creative, html">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>@yield('title', 'Fashi | eCommerce')</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<!-- Css Styles -->
<link rel="stylesheet" href="{{ asset('landing/css/bootstrap.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/font-awesome.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/themify-icons.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/elegant-icons.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/owl.carousel.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/nice-select.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/jquery-ui.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/slicknav.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('landing/css/style.css') }}" type="text/css">

@stack('css')