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

    @if (session('success') || session('error'))
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Footer Section Begin -->
    @include('layouts.landing.footer')
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    @include('layouts.landing.scripts')
</body>

</html>
