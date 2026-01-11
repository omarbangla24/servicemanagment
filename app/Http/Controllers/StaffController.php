<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Staff;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('users')->get();
        return view('pages.management.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('pages.management.staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|unique:users,email,NULL,id,deleted_at,NULL',
            'password' => 'required|min:6',
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i|after:work_start_time',
        ], [
            'email.unique' => 'Email sudah digunakan.',
            'work_end_time.after' => 'Work end time must be after work start time.',
        ]);

        $user = User::create([
            'email'    => $validated['email'],
            'password' => Hash::make($request->password),
            'roles' => "staff",
        ]);

        $staffMember = [
            'name' => $request->name,
            'phone' => $request->phone,
            'work_start_time' => $request->work_start_time,
            'work_end_time' => $request->work_end_time,
            'user_id' => $user->id,
        ];

        $menuPermissions = $request->input('menu_permissions', []);
        if (! is_array($menuPermissions)) {
            $menuPermissions = [];
        }

        $staffMember['menu_permissions'] = $menuPermissions;

        if ($request->hasFile('imageStaff')) {
            $tujuan_upload = 'img/DataStaff';
            $file = $request->file('imageStaff');
            $filegambar = time() . "_" . $file->getClientOriginalName();
            $file->move($tujuan_upload, $filegambar);
            $staffMember['photo'] = $filegambar;
        }

        Staff::create($staffMember);
        // After staff is created, store optional weekly work schedule
        if ($request->filled('schedule')) {
            $this->syncWeeklySchedule($staffMemberModel = Staff::where('user_id', $user->id)->first(), $request->input('schedule', []));
        }
        Alert::success('Success', 'Successfully Added Data');
        return redirect()->route('indexStaff')->with($validated);
    }

    public function edit($id)
    {
        $staff = Staff::where('id', $id)->first();
        return view('pages.management.staff.edit', compact('staff'));
    }

    public function update(Request $request, $id)
    {
        $staffMember = Staff::findOrFail($id);

        $request->validate([
            'password' => 'nullable|min:6',
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i|after:work_start_time',
        ], [
            'work_end_time.after' => 'Work end time must be after work start time.',
        ]);

        if ($request->hasFile('imageStaff')) {
            $tujuan_upload = 'img/DataStaff';
            $file = $request->file('imageStaff');
            $filegambar = time() . "_" . $file->getClientOriginalName();

            if ($staffMember->photo !== "default_foto.jpg") {
                $last_upload = 'img/DataStaff/' . $staffMember->photo;
                if (File::exists($last_upload)) {
                    File::delete($last_upload);
                }
            }

            $staffMember->photo = $filegambar;
            $file->move($tujuan_upload, $filegambar);
        }

        if ($staffMember->users->email !== $request->email) {
            $validated = $request->validate([
                'email' => 'required|unique:users,email,' . $staffMember->users->id . ',id,deleted_at,NULL',
            ], [
                'email.unique' => 'Email sudah digunakan.',
            ]);

            $staffMember->users->email = $request->email;
            $staffMember->users->save();
        }

        $staffMember->name = $request->name;
        $staffMember->phone = $request->phone;
        $staffMember->work_start_time = $request->work_start_time;
        $staffMember->work_end_time = $request->work_end_time;

        $menuPermissions = $request->input('menu_permissions', $staffMember->menu_permissions ?? []);
        if (! is_array($menuPermissions)) {
            $menuPermissions = [];
        }

        $staffMember->menu_permissions = $menuPermissions;
        $staffMember->save();

        // Sync weekly schedule if provided
        if ($request->filled('schedule')) {
            $this->syncWeeklySchedule($staffMember, $request->input('schedule', []));
        }

        if ($request->filled('password')) {
            $staffMember->users->password = Hash::make($request->password);
            $staffMember->users->save();
        }

        if ($staffMember->users->email !== $request->email) {
            return redirect()->route('indexStaff')->with($validated);
        } else {
            Alert::success('Success', 'Successfully Updated Data');
            return redirect()->route('indexStaff');
        }
    }

    public function delete(User $id)
    {
        if ($id->staff->photo !== "default_foto.jpg") {
            $last_upload = 'img/DataStaff/' . $id->staff->photo;
            if (File::exists($last_upload)) {
                File::delete($last_upload);
            }
        }
        $id->delete();
        Alert::success('Success', 'Data staff successfully deleted.');
        return redirect()->back();
    }

    /**
     * Sync weekly work schedule (per day) for a staff member.
     */
    protected function syncWeeklySchedule(Staff $staffMember, array $schedule): void
    {
        // Clear existing schedule entries
        $staffMember->workSchedules()->delete();

        foreach ($schedule as $dayOfWeek => $data) {
            $start = $data['start'] ?? null;
            $end = $data['end'] ?? null;
            $isOff = ! empty($data['is_off']);

            // If marked off, save entry with is_day_off=true
            if ($isOff) {
                $staffMember->workSchedules()->create([
                    'day_of_week' => (int) $dayOfWeek,
                    'work_start_time' => null,
                    'work_end_time' => null,
                    'is_day_off' => true,
                ]);
                continue;
            }

            // If both start and end given, and end after start, store working period
            if ($start && $end && $start < $end) {
                $staffMember->workSchedules()->create([
                    'day_of_week' => (int) $dayOfWeek,
                    'work_start_time' => $start,
                    'work_end_time' => $end,
                    'is_day_off' => false,
                ]);
            }
        }
    }
}
