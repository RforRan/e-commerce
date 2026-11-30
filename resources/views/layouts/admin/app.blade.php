<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    @include('layouts.admin.head')
  </head>
  <body>

    <!--start header-->
    @include('layouts.admin.header')
    <!--end header-->

    <!--start sidebar-->
    @include('layouts.admin.sidebar')
    <!--end sidebar-->

    <!--start main content-->
    <main class="page-content">
      @yield('content')
    </main>
    <!--end main content-->

    <!--start footer-->
    @include('layouts.admin.footer')
    <!--end footer-->

    <!--start scripts-->
    @include('layouts.admin.scripts')
    <!--end scripts-->

  </body>
</html>
