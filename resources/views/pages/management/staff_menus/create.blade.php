@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Add Staff Menu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item"><a href="{{ route('staffMenus.index') }}">Staff Menus</a></li>
                <li class="breadcrumb-item active">Add</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">New Staff Menu</h5>
            <form action="{{ route('staffMenus.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-6">
                    <label for="key" class="form-label">Key (unique, e.g. services)</label>
                    <input type="text" class="form-control" id="key" name="key" value="{{ old('key') }}" required>
                    @error('key')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="label" class="form-label">Label</label>
                    <input type="text" class="form-control" id="label" name="label" value="{{ old('label') }}" required>
                    @error('label')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="route" class="form-label">Route Name</label>
                    <input type="text" class="form-control" id="route" name="route" value="{{ old('route') }}" required>
                    <small class="text-muted">Example: indexService, indexReservationStaff</small>
                    @error('route')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="request_pattern" class="form-label">Request Pattern</label>
                    <input type="text" class="form-control" id="request_pattern" name="request_pattern" value="{{ old('request_pattern') }}" required>
                    <small class="text-muted">Example: services*, reservationlist*</small>
                    @error('request_pattern')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="icon" class="form-label">Icon Class (optional)</label>
                    <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon') }}">
                    <small class="text-muted">Example: bi bi-bag</small>
                    @error('icon')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <p class="card-text d-flex justify-content-end">
                    <a href="{{ route('staffMenus.index') }}" class="btn btn-danger m-1">Cancel</a>
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                </p>
            </form>
        </div>
    </div>
@endsection
