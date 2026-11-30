<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('layouts.landing.head')
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    @include('layouts.landing.header')
    <!-- Header End -->

    <!-- Main Content -->
    @yield('content')

    <!-- Footer Section Begin -->
    @include('layouts.landing.footer')
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    @include('layouts.landing.scripts')
</body>

</html>
