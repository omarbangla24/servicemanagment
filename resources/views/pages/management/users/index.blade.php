@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>User Data</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item active">User Data</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Users</h5>
                            <a href="{{ route('createUser') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Add New User
                            </a>
                        </div>
                        <table class="table datatable" id="myTable">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Level</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center">
                                            {{ $user->email }}
                                        </td>
                                        <td class="text-center">
                                            {{ $user->roles }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('editUser', $user->id) }}" class="btn btn-warning m-1">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger m-1" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal{{ $user->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <button type="button" class="btn btn-info m-1" data-bs-toggle="modal"
                                                data-bs-target="#resetModal{{ $user->id }}"
                                                title="Reset Password">
                                                <i class="bi bi-key"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Reset Password Modal -->
                                    <div class="modal fade" id="resetModal{{ $user->id }}" tabindex="-1"
                                        aria-labelledby="resetModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="resetModalLabel">Reset Password</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to reset password for user with email
                                                    <strong>{{ $user->email }}</strong>?</p>
                                                    <p class="text-muted small">
                                                        <b>New Password:</b> 
                                                        @if($user->roles === 'admin')
                                                            admin123
                                                        @elseif($user->roles === 'staff')
                                                            staff123
                                                        @else
                                                            user123
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <form method="POST" action="{{ route('resetPasswordUser', $user->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-info">Reset</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel">Delete User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete user with email
                                                    <strong>{{ $user->email }}</strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <form method="POST" action="{{ route('deleteUser', $user->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
