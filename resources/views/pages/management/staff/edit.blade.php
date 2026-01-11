@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Update Staff</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Management</li>
                <li class="breadcrumb-item"><a href="{{ route('indexStaff') }}">Data Staff</a></li>
                <li class="breadcrumb-item active">Update Staff</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-start align-items-center">
                <h5 class="card-title">
                    Staff
                </h5>
            </div>
            <form action="{{ route('updateStaff', $staff->id) }}" method="POST" enctype="multipart/form-data"
                class="row g-3">
                @csrf
                <div class="col-12">
                    <label for="photo" class="form-label">Photo Staff</label><br>
                    <input class="m-3" type="file" name="imageStaff" id="imageStaff" accept="image/*">
                    <div id="imagePreview">
                        @if ($staff && $staff->photo)
                            <img src="{{ asset('img/DataStaff/' . $staff->photo) }}" alt="Staff Image"
                                style="max-width: 200px;">
                        @endif
                    </div>
                </div>
                <div class="col-6">
                    <label for="name" class="form-label">Name Staff</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="{{ old('name', $staff->name) }}" maxlength="20" required>
                </div>
                <div class="col-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="{{ old('email', $staff->users->email) }}" required>
                    @if ($errors->has('email'))
                        <div class="text-danger">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>
                <div class="col-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone"
                        value="{{ old('phone', $staff->phone) }}" oninput="limitNumberLength(this, 14)">
                </div>
                <div class="col-3">
                    <label for="work_start_time" class="form-label">Work Start Time</label>
                    <input type="time" class="form-control" id="work_start_time" name="work_start_time"
                        value="{{ old('work_start_time', $staff->work_start_time ? \Carbon\Carbon::parse($staff->work_start_time)->format('H:i') : null) }}">
                </div>
                <div class="col-3">
                    <label for="work_end_time" class="form-label">Work End Time</label>
                    <input type="time" class="form-control" id="work_end_time" name="work_end_time"
                        value="{{ old('work_end_time', $staff->work_end_time ? \Carbon\Carbon::parse($staff->work_end_time)->format('H:i') : null) }}">
                </div>
                <div class="col-12 mt-2">
                    <label class="form-label">Weekly Work Schedule (optional)</label>
                    @php
                        $days = [
                            1 => 'Monday',
                            2 => 'Tuesday',
                            3 => 'Wednesday',
                            4 => 'Thursday',
                            5 => 'Friday',
                            6 => 'Saturday',
                            7 => 'Sunday',
                        ];
                        $existingSchedules = $staff->workSchedules->keyBy('day_of_week');
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th style="width: 160px">Start</th>
                                    <th style="width: 160px">End</th>
                                    <th style="width: 120px">Day Off</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($days as $dayNumber => $dayLabel)
                                    @php
                                        $schedule = $existingSchedules->get($dayNumber);
                                    @endphp
                                    <tr>
                                        <td>{{ $dayLabel }}</td>
                                        <td>
                                            <input type="time" name="schedule[{{ $dayNumber }}][start]"
                                                class="form-control form-control-sm"
                                                value="{{ old("schedule.$dayNumber.start", $schedule ? \Carbon\Carbon::parse($schedule->work_start_time)->format('H:i') : null) }}">
                                        </td>
                                        <td>
                                            <input type="time" name="schedule[{{ $dayNumber }}][end]"
                                                class="form-control form-control-sm"
                                                value="{{ old("schedule.$dayNumber.end", $schedule ? \Carbon\Carbon::parse($schedule->work_end_time)->format('H:i') : null) }}">
                                        </td>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    name="schedule[{{ $dayNumber }}][is_off]" value="1"
                                                    {{ old("schedule.$dayNumber.is_off", $schedule && $schedule->is_day_off ? 1 : 0) ? 'checked' : '' }}>
                                                <label class="form-check-label">Off</label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted">If you fill this weekly schedule, the system will use it automatically for time slots and off days. The single start/end time fields above act as a default when no weekly schedule is set.</small>
                </div>
                <div class="col-6">
                    <label for="password" class="form-label">New Password (optional)</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password">
                        <button type="button" class="btn-show-password input-group-text"
                            onclick="togglePasswordVisibility()">
                            <i id="password-toggle-icon" class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                    <small class="text-muted">Leave blank to keep current password</small>
                </div>
                <div class="col-12">
                    <label class="form-label">Menus this staff can see</label>
                    @php
                        $menus = \App\Models\StaffMenu::orderBy('label')->get();
                        $currentPermissions = is_array($staff->menu_permissions) ? $staff->menu_permissions : [];
                        $oldPermissions = (array) old('menu_permissions', $currentPermissions);
                    @endphp
                    @foreach ($menus as $menu)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="menu_{{ $menu->key }}"
                                name="menu_permissions[]" value="{{ $menu->key }}"
                                {{ in_array($menu->key, $oldPermissions, true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="menu_{{ $menu->key }}">{{ $menu->label }}</label>
                        </div>
                    @endforeach
                </div>
                <p class="card-text d-flex justify-content-end">
                    <a href="{{ route('indexStaff') }}" class="btn btn-danger m-1">Cancel</a>
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                </p>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        //foto
        $(document).ready(function() {
            // Image preview for question
            $("#imageStaff").change(function() {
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
                            var maxWidth = 200; // Set your maximum width
                            var maxHeight = 200; // Set your maximum height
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

        document.getElementById('name').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z\s]/g, ''); // Hanya huruf dan spasi
        });

        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9\s]/g, ''); // Hanya angka dan spasi
        });
    </script>
@endsection
