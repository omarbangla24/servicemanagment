@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Staff Menus</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item active">Staff Menus</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Configurable Staff Menus</h5>
                        <div class="d-flex justify-content-start mb-3">
                            <a href="{{ route('staffMenus.create') }}" class="btn btn-primary">Add Menu</a>
                        </div>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Key</th>
                                    <th>Label</th>
                                    <th>Route Name</th>
                                    <th>Request Pattern</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($menus as $menu)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $menu->key }}</td>
                                        <td>{{ $menu->label }}</td>
                                        <td>{{ $menu->route }}</td>
                                        <td>{{ $menu->request_pattern }}</td>
                                        <td>
                                            <a href="{{ route('staffMenus.edit', $menu->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('staffMenus.destroy', $menu->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
