@extends('auth.common')
@section('content')
<div class="login-box">

    @if(session('error'))
    <div id="error-message" class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
    </div>
  
    <script>
        setTimeout(function() {
            const successMessage = document.getElementById('error-message');
            if (successMessage) {
                successMessage.classList.remove('show');
                successMessage.classList.add('fade');
            }
        }, 5000); 
    </script>
  @endif

  @if(session('success'))
  <div id="success-message" class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
  </div>

  <script>
      setTimeout(function() {
          const successMessage = document.getElementById('success-message');
          if (successMessage) {
              successMessage.classList.remove('show');
              successMessage.classList.add('fade');
          }
      }, 5000); 
  </script>
@endif
 
    <!-- /.login-logo -->
    <div class="card card-outline card-primary login-whole">
      <div class="card-header text-center d-flex justify-content-center align-items-center mt-3">
        <img src="{{url('assets/imgs/r-logo.png')}}" alt="AdminLTE Logo" class="login-image" style="opacity: 1">
        <a class="h3 fw-bold" >RENUKA HYDRAULICS</a>
          </div>
          <div class="card-body">
            <p class="h5 text-center">Reset Password</p>
            <form action="" method="post">
              @csrf
                  <div class="input-group mb-3">
                    <input name="password" id="password" type="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                          <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                    </div>
                    </div>
                  </div>
                 

                  <div class="input-group mb-3">
                    <input name="cpassword" id="cpassword" type="cpassword" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                          <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                    </div>
                    </div>
                  </div>
                  
                  <div class="row">
                   
                    <!-- /.col -->
                    <div class="col-4">
                          <button type="submit" class="btn btn-primary btn-block">Reset</button>
                    </div>
                    <!-- /.col -->
                  </div>
            </form>
              <p class="mb-1 mt-3">
                  <a href="{{route('login')}}">Remember Password?</a>
            </p>					
          </div>
          <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
		
@endsection
