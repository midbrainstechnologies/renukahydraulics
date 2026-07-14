@extends('auth.common')
@section('content')
    <div class="login-box">
        @if (session('success'))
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
                }, 3000);
            </script>
        @endif

        <!-- /.login-logo -->
        <div class="card card-outline card-primary login-whole">
            <div class="card-header text-center d-flex justify-content-center align-items-center mt-3">
                <img src="{{ url('assets/imgs/r-logo.png') }}" alt="AdminLTE Logo" class="login-image" style="opacity: 1">
                <a class="h3 fw-bold">RENUKA HYDRAULICS</a>
            </div>
            <div class="card-body login-card">
                <p class="login-box-msg">LOGIN TO CONTINUE</p>
                <form method="post" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email"
                            value="{{ old('email') }}" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>


                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Password"
                            required>
                        <div class="input-group-append">
                            <div class="input-group-text" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                    </div>

                    <script>
                        const passwordInput = document.getElementById('password');
                        const togglePassword = document.getElementById('togglePassword');
                        const icon = togglePassword.querySelector('i');

                        togglePassword.addEventListener('click', function() {
                            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                            passwordInput.setAttribute('type', type);
                            icon.classList.toggle('fa-eye');
                            icon.classList.toggle('fa-eye-slash');
                        });
                    </script>

                    <select name="store_id" class="form-control input-group">
                        <option value="">Select Store</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}">{{ $store->name }}</option>
                        @endforeach
                    </select>



                    <!-- Display email validation error -->
                    @error('email')
                        <p style="color:red">{{ $message }}</p>
                    @enderror

                    <div class="row">
                        <!-- Uncomment the Remember Me checkbox if needed -->
                        <!-- <div class="col-8">
                          <div class="icheck-primary">
                              <input type="checkbox" id="remember" name="remember">
                              <label for="remember">Remember Me</label>
                          </div>
                      </div> -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </div>
                    </div>
                </form>


                <p class="mb-1 mt-3">
                    <a href="{{ route('password.request') }}">Forgot Password?</a>
                </p>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>

    </body>

    </html>
@endsection
