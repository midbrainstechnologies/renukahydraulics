@extends('admin.admin-common')
@section('content')
<div class="login-box" style="margin: 50px auto">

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
    <div class="card card-outline card-primary">
          <div class="card-header text-center">
            <a href="#" class="h3">{{ Auth::user()->name ?? '' }}</a>
          </div>
          <div class="card-body">
            <p class="h5 text-center">Change Password</p>
            <form action="" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input name="old_password" id="old_password" type="password" class="form-control" placeholder="Old Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
            
                <div class="input-group mb-3">
                    <input name="new_password" id="new_password" type="password" class="form-control" placeholder="New Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
            
                <div class="input-group mb-3">
                    <!-- Corrected field name -->
                    <input name="new_password_confirmation" id="new_password_confirmation" type="password" class="form-control" placeholder="Confirm New Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
            
                <div class="row">
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Reset</button>
                    </div>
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
