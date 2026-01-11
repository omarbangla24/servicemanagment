@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Edit User</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item"><a href="{{ route('indexUser') }}">User Data</a></li>
                <li class="breadcrumb-item active">Edit User</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-start align-items-center">
                <h5 class="card-title">
                    User Information
                </h5>
            </div>
            <form action="{{ route('updateUser', $user->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="{{ old('email', $user->email) }}" required>
                    @if ($errors->has('email'))
                        <div class="text-danger">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label for="roles" class="form-label">Role</label>
                    <select class="form-control" id="roles" name="roles" required>
                        <option value="admin" {{ $user->roles === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ $user->roles === 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="customer" {{ $user->roles === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <small class="text-muted">Minimum 6 characters</small>
                </div>
                <p class="card-text d-flex justify-content-end">
                    <a href="{{ route('indexUser') }}" class="btn btn-danger m-1">Cancel</a>
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                </p>
            </form>
        </div>
    </div>
@endsection
