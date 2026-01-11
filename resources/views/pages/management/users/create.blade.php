@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Add New User</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item"><a href="{{ route('indexUser') }}">User Data</a></li>
                <li class="breadcrumb-item active">Add New User</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">User Information</h5>

                        <!-- User Form -->
                        <form method="POST" action="{{ route('storeUser') }}">
                            @csrf
                            <div class="row mb-3">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="roles" class="col-sm-2 col-form-label">Role</label>
                                <div class="col-sm-10">
                                    <select class="form-select @error('roles') is-invalid @enderror"
                                            id="roles" name="roles" required>
                                        <option value="">Select Role</option>
                                        <option value="admin" {{ old('roles') == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="staff" {{ old('roles') == 'staff' ? 'selected' : '' }}>Staff</option>
                                        <option value="customer" {{ old('roles') == 'customer' ? 'selected' : '' }}>Customer</option>
                                    </select>
                                    @error('roles')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" class="btn btn-primary m-1">Create User</button>
                                    <a href="{{ route('indexUser') }}" class="btn btn-danger m-1">Cancel</a>
                                </div>
                            </div>

                        </form><!-- End User Form -->

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
