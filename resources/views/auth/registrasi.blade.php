@extends('auth.main')

@section('content')
    <main>
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="index.html" class="logo d-flex align-items-center w-auto">
                                    <img src="{{ asset('img/DataLogo/' . $systemData->logo) }}" alt="">
                                    <span class="d-none d-lg-block">{{ $systemData->name }}</span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3" style="width: 35rem;">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Registrasi</h5>
                                        <p class="text-center small">Enter your data to create an account</p>
                                    </div>

                                    <form action="{{ route('storeAuth') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                        <div class="col-7 mb-3">
                                            <label for="name" class="form-label">Name Lengkap</label>
                                            <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" required>
                                            <div class="invalid-feedback">Please enter full name</div>
                                        </div>

                                        <div class="col-5 mb-3">
                                            <label for="email" class="form-label">Email Anda</label>
                                            <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                                            <div class="invalid-feedback">Please enter a valid name!</div>
                                            @error('email')
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror
                                        </div>
        
                                        <div class="col-7 mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" name="address" class="form-control" id="address" value="{{ old('address') }}"
                                                required>
                                            <div class="invalid-feedback">Please enter a valid address</div>
                                        </div>

                                        <div class="col-5 mb-3">
                                            <label for="phone" class="form-label">No Telp</label>
                                            <input type="number" name="phone" class="form-control" id="phone" value="{{ old('phone') }}" required>
                                            <div class="invalid-feedback">Please enter phone number</div>
                                        </div>
    
                                        <div class="col-12 mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password" name="password"
                                                    required>
                                                <button type="button" class="btn-show-password input-group-text"
                                                    onclick="togglePasswordVisibility()">
                                                    <i id="password-toggle-icon" class="bi bi-eye-slash"></i>
                                                </button>
                                            </div>
                                            <div class="invalid-feedback">Please enter your password</div>
                                        </div>
    
                                        <div class="col-12 mb-4">
                                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password_confirmation"
                                                    name="password_confirmation" required>
                                                <button type="button" class="btn-show-password-konfirmasi input-group-text"
                                                    onclick="toggleKonfirmasiVisibility()">
                                                    <i id="password-toggle-icon" class="bi bi-eye-slash"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
    
                                        <div class="col-12 mb-3">
                                            <button class="btn btn-primary w-100" type="submit">Create Account</button>
                                        </div>
    
                                        <div class="col-12">
                                            <p class="small mb-0">Already have an account? <a href="{{ route('indexAuth') }}">Sign In</a>
                                            </p>
                                        </div>
                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
    <script>
        //password
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var passwordButton = document.querySelector(".btn-show-password");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordButton.innerHTML = '<i class="bi bi-eye"></i>';
            } else {
                passwordInput.type = "password";
                passwordButton.innerHTML = '<i class="bi bi-eye-slash"></i>';
            }
        }
        //password konfirmasi
        function toggleKonfirmasiVisibility() {
            var passwordInput = document.getElementById("password_confirmation");
            var passwordButton = document.querySelector(".btn-show-password-konfirmasi");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordButton.innerHTML = '<i class="bi bi-eye"></i>';
            } else {
                passwordInput.type = "password";
                passwordButton.innerHTML = '<i class="bi bi-eye-slash"></i>';
            }
        }
    </script>
@endsection