@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>System Settings</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Settings</li>
                <li class="breadcrumb-item active">System</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
        <div class="row">
            <div class="col-xl-12">

                <div class="card">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#sistem">System</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sistem-edit">Edit
                                    System</button>
                            </li>

                        </ul>
                        <div class="tab-content pt-2">
                            {{-- Overview --}}
                            <div class="tab-pane fade show active sistem" id="sistem">
                                <h5 class="card-title">Logo</h5>
                                <img src="{{ asset('img/DataLogo/' . $systems->logo) }}" alt="Logo"
                                    style="max-width: 300px;">

                                <h5 class="card-title">Profile Details</h5>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Company Name</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->name }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Phone Number</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->phone }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Address</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->address }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Operating Hours</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->opening_time }} -
                                        {{ $systems->closing_time }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Currency</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->currency ?? 'Rp' }}</div>
                                </div>

                                {{-- <h5 class="card-title">Details System</h5>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Amount Pembatalan Customer (sehari)</div>
                                    <div class="col-lg-9 col-md-8">{{ $systems->jumlah_pembatalan }} kali</div>
                                </div> --}}
                            </div>

                        </div>

                        {{-- Edit --}}
                        <div class="tab-pane fade profile-edit pt-3" id="sistem-edit">

                            <!-- System Edit Form -->
                            <form action="{{ route('updateSystem') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Logo</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div id="imagePreview">
                                            @if ($systems && $systems->logo)
                                                <img src="{{ asset('img/DataLogo/' . $systems->logo) }}" alt="Logo"
                                                    style="max-width: 300px; max-height: 300px;">
                                            @endif
                                        </div>
                                        <div class="pt-2">
                                            <input class="m-3" type="file" name="imageLogo" id="imageLogo"
                                                accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="name" class="col-md-4 col-lg-3 col-form-label">Company
                                        Name</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="name" type="text" class="form-control" id="name"
                                            value="{{ old('name', $systems->name) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="phone" class="col-md-4 col-lg-3 col-form-label">Phone Number</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="phone" type="text" class="form-control" id="phone"
                                            value="{{ old('phone', $systems->phone) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="address" class="col-md-4 col-lg-3 col-form-label">Address</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="address" type="text" class="form-control" id="address"
                                            value="{{ old('address', $systems->address) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="opening_time" class="col-md-4 col-lg-3 col-form-label">Operating
                                        Hours</label>
                                    <div class="col-md-4 col-lg-4">
                                        <input name="opening_time" type="time" class="form-control"
                                            id="opening_time"
                                            value="{{ old('opening_time', $systems->opening_time) }}"
                                            required>
                                    </div>
                                    <label for="closing_time"
                                        class="col-md-2 col-lg-2 col-form-label">to</label>
                                    <div class="col-md-4 col-lg-3">
                                        <input name="closing_time" type="time" class="form-control"
                                            id="closing_time"
                                            value="{{ old('closing_time', $systems->closing_time) }}"
                                            required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="currency" class="col-md-4 col-lg-3 col-form-label">Currency Symbol</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="currency" type="text" class="form-control" id="currency"
                                            value="{{ old('currency', $systems->currency ?? 'Rp') }}" maxlength="10" required>
                                    </div>
                                </div>

                                {{-- <div class="row mb-3">
                                    <label for="jumlah_pembatalan" class="col-md-4 col-lg-3 col-form-label">Amount
                                        Pembatalan Customer (sehari)</label>
                                    <div class="col-md-4 col-lg-4">
                                        <input name="jumlah_pembatalan" type="number" class="form-control"
                                            id="jumlah_pembatalan"
                                            value="{{ old('jumlah_pembatalan', $systems->jumlah_pembatalan) }}" required>
                                    </div>
                                </div> --}}


                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form><!-- End Profile Edit Form -->

                        </div>
                    </div>
                </div>
            </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        //foto
        $(document).ready(function() {
            // Image preview for question
            $("#imageLogo").change(function() {
                readURL(this, "#imagePreview");
            });

            // Function to read and display image preview
            function readURL(input, previewId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var img = new Image();
                        img.src = e.target.result;
                        img.onload = function() {
                            var maxWidth = 100; // Set your maximum width
                            var maxHeight = 100; // Set your maximum height
                            var width = img.width;
                            var height = img.height;

                            // Calculate new width and height while maintaining aspect ratio
                            if (width > maxWidth || height > maxHeight) {
                                var ratio = Math.min(maxWidth / width, maxHeight / height);
                                width = width * ratio;
                                height = height * ratio;
                            }

                            $(previewId).html('<img src="' + e.target.result +
                                '" width="' + width + '" height="' + height + '" />');
                        };
                    };
                    reader.readAsDataURL(input.files[0]);
                }

            }
        });
    </script>
@endsection
