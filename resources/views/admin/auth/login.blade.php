<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    @section('title', 'Admin Login - Roksyn Admin')
    @include('layouts.admin.head')
  </head>
  <body>

    <!--authentication-->
     <div class="container-fluid my-5">
        <div class="row">
           <div class="col-12 col-md-8 col-lg-6 col-xl-5 col-xxl-4 mx-auto">
            <div class="card border-3">
              <div class="card-body p-5">
                  <img src="{{ asset('admin/images/logo-icon.png') }}" class="mb-4" width="45" alt="Roksyn Admin">
                  <h4 class="fw-bold">Admin Login</h4>
                  <p class="mb-0">Enter your admin credentials to access dashboard</p>

                  @if ($errors->any())
                      <div class="alert alert-danger mt-4 mb-0">
                          <ul class="mb-0 ps-3">
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                          </ul>
                      </div>
                  @endif

                  <div class="form-body mt-4">
                    <form class="row g-3" action="{{ route('admin.login.submit') }}" method="POST">
                      @csrf
                      <div class="col-12">
                        <label for="inputEmailAddress" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               id="inputEmailAddress" value="{{ old('email') }}" placeholder="admin@ecommerce.com" required autofocus>
                      </div>
                      <div class="col-12">
                        <label for="inputChoosePassword" class="form-label">Password</label>
                        <div class="input-group" id="show_hide_password">
                          <input type="password" name="password" class="form-control border-end-0 @error('password') is-invalid @enderror"
                                 id="inputChoosePassword" placeholder="Enter Password" required>
                          <a href="javascript:;" class="input-group-text bg-transparent"><i class="bi bi-eye-slash-fill"></i></a>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" name="remember" value="1" id="flexSwitchCheckChecked" {{ old('remember') ? 'checked' : '' }}>
                          <label class="form-check-label" for="flexSwitchCheckChecked">Remember Me</label>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="d-grid">
                          <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                      </div>
                    </form>
                  </div>

              </div>
            </div>
           </div>
        </div><!--end row-->
     </div>
    <!--authentication-->

    <!--plugins-->
    <script src="{{ asset('admin/js/jquery.min.js') }}"></script>
    <script>
      $(document).ready(function () {
        $("#show_hide_password a").on('click', function (event) {
          event.preventDefault();
          if ($('#show_hide_password input').attr("type") == "text") {
            $('#show_hide_password input').attr('type', 'password');
            $('#show_hide_password i').addClass("bi-eye-slash-fill");
            $('#show_hide_password i').removeClass("bi-eye-fill");
          } else if ($('#show_hide_password input').attr("type") == "password") {
            $('#show_hide_password input').attr('type', 'text');
            $('#show_hide_password i').removeClass("bi-eye-slash-fill");
            $('#show_hide_password i').addClass("bi-eye-fill");
          }
        });
      });
    </script>

  </body>
</html>
