@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Edit Staff Menu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item"><a href="{{ route('staffMenus.index') }}">Staff Menus</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Edit Staff Menu</h5>
            <form action="{{ route('staffMenus.update', $menu->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-6">
                    <label for="key" class="form-label">Key</label>
                    <input type="text" class="form-control" id="key" name="key" value="{{ old('key', $menu->key) }}" required>
                    @error('key')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="label" class="form-label">Label</label>
                    <input type="text" class="form-control" id="label" name="label" value="{{ old('label', $menu->label) }}" required>
                    @error('label')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="route" class="form-label">Route Name</label>
                    <input type="text" class="form-control" id="route" name="route" value="{{ old('route', $menu->route) }}" required>
                    @error('route')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="request_pattern" class="form-label">Request Pattern</label>
                    <input type="text" class="form-control" id="request_pattern" name="request_pattern" value="{{ old('request_pattern', $menu->request_pattern) }}" required>
                    @error('request_pattern')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="icon" class="form-label">Icon Class (optional)</label>
                    <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $menu->icon) }}">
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
