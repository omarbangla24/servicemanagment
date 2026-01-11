<?php

namespace App\Http\Controllers;

use App\Events\MessageCreated;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\ServiceOption;
use App\Models\Staff;
use App\Models\SystemSetting;
use App\Notifications\ReservationConfirmedNotification;
use App\Notifications\ReservationReminderNotification;
use App\Notifications\ReviewRequestNotification;
use App\Notifications\StaffEnRouteNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ReservationController extends Controller
{
    public function index()
    {
        $services = Service::all();
        $systems = SystemSetting::first();

        foreach ($services as $service) {
            $service->formatted_waktu = $this->formatTime($service->duration);
        }

        return view('pages.reservations.create.index', compact('services', 'systems'));
    }

    protected function formatTime($duration)
    {
        $time = Carbon::parse($duration);

        if ($time->hour > 0 && $time->minute > 0) {
            return $time->hour . ' hour ' . $time->minute . ' minutes';
        }

        if ($time->hour > 0) {
            return $time->hour . ' hour';
        }

        if ($time->minute > 0) {
            return $time->minute . ' minutes';
        }

        return $time->second . ' seconds';
    }

    public function create1($id)
    {
        $services = Service::findOrFail($id);
        $services->formatted_waktu = $this->formatTime($services->duration);

        $date = Carbon::today()->toDateString();

        // For now, show all staff; time conflicts are validated in store3
        $staff = Staff::select('id', 'name', 'photo')->get();

        return view('pages.reservations.create.create1', compact('staff', 'services', 'date'));
    }

    public function store1(Request $request)
    {
        // Menyimpan staff_id dan service_id ke dalam session (Step 1)
        session()->put('step1.staff_id', $request->input('staff_id'));
        session()->put('step1.service_id', $request->input('service_id'));

        // Redirect ke halaman berikutnya atau halaman lain setelah memilih staff dan layanan
        return redirect()->route('create2Reservation'); // Ganti dengan route yang sesuai
    }

    public function create2(Request $request)
    {
        $id_layanan = $request->session()->get('step1')['service_id'];
        $id_staff = $request->session()->get('step1')['staff_id'];

        $services = Service::findOrFail($id_layanan);
        $services->formatted_waktu = $this->formatTime($services->duration);

        $staffMember = Staff::findOrFail($id_staff);
        // Use selected date from query (tanggal) or default to today
        $date = $request->input('tanggal', Carbon::today()->toDateString());

        $setting = SystemSetting::first();

        // Try to get per-day schedule for this staff (1=Mon..7=Sun)
        $dayOfWeek = Carbon::parse($date)->dayOfWeekIso; // 1..7
        $dailySchedule = $staffMember->workSchedules()->where('day_of_week', $dayOfWeek)->first();

        // If day is explicitly off, no slots
        if ($dailySchedule && $dailySchedule->is_day_off) {
            $availableSlots = [];
            return view('pages.reservations.create.create2', compact('availableSlots', 'services', 'staffMember', 'date'));
        }

        // Determine opening and closing times (daily schedule > staff default > system settings)
        $openingTimeStr = $dailySchedule->work_start_time
            ?? $staffMember->work_start_time
            ?? $setting->opening_time;

        $closingTimeStr = $dailySchedule->work_end_time
            ?? $staffMember->work_end_time
            ?? $setting->closing_time;

        $openingDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $openingTimeStr);
        $closingDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $closingTimeStr);

        // If configuration is invalid (opening after closing), just return no slots
        if ($openingDateTime->gte($closingDateTime)) {
            $availableSlots = [];
            return view('pages.reservations.create.create2', compact('availableSlots', 'services', 'staffMember', 'date'));
        }

        // Base on opening time, but for today don't allow times in the past
        $now = Carbon::now();
        if ($date === Carbon::today()->toDateString() && $now->gt($openingDateTime)) {
            // Round up to the next 30 minutes
            $currentStart = $now->copy();
            $minute = $currentStart->minute;
            $currentStart->minute = ceil($minute / 30) * 30;
            if ($currentStart->minute === 60) {
                $currentStart->addHour()->minute = 0;
            }
            $currentStart->second = 0;
        } else {
            $currentStart = $openingDateTime->copy();
        }

        // Duration of selected service in minutes
        $durationParts = explode(':', $services->duration);
        $serviceDuration = ((int) $durationParts[0]) * 60 + (int) $durationParts[1];

        $availableSlots = [];

        // Get existing reservations for that staff and date
        $reservations = Reservation::whereDate('booking_date', $date)
            ->where('staff_id', $id_staff)
            ->whereIn('status', ['upcoming', 'processing'])
            ->orderBy('start_time')
            ->get(['start_time', 'end_time'])
            ->map(function ($item) use ($date) {
                return [
                    'start' => Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $item->start_time),
                    'end' => Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $item->end_time),
                ];
            })->values();

        $cursor = $currentStart->copy();

        foreach ($reservations as $res) {
            $reservedStart = $res['start'];
            $reservedEnd = $res['end'];

            // Fill free slots before this reservation
            while ($cursor->copy()->addMinutes($serviceDuration)->lte($reservedStart) && $cursor->lt($closingDateTime)) {
                $slotEnd = $cursor->copy()->addMinutes($serviceDuration);
                if ($slotEnd->gt($closingDateTime)) {
                    break;
                }
                $availableSlots[] = [
                    'start_time' => $cursor->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                ];
                $cursor->addMinutes($serviceDuration);
            }

            // Move cursor to the end of this reservation if needed
            if ($cursor->lt($reservedEnd)) {
                $cursor = $reservedEnd->copy();
            }
        }

        // Fill remaining time after last reservation
        while ($cursor->copy()->addMinutes($serviceDuration)->lte($closingDateTime)) {
            $slotEnd = $cursor->copy()->addMinutes($serviceDuration);
            $availableSlots[] = [
                'start_time' => $cursor->format('H:i:s'),
                'end_time' => $slotEnd->format('H:i:s'),
            ];
            $cursor->addMinutes($serviceDuration);
        }

        return view('pages.reservations.create.create2', compact('availableSlots', 'services', 'staffMember', 'date'));
    }

    public function store2(Request $request)
    {
        // Menyimpan staff_id, service_id, dan slot ke dalam session (Step 2)
        session()->put('step2.staff_id', $request->input('staff_id'));
        session()->put('step2.service_id', $request->input('service_id'));
        session()->put('step2.availableSlots', $request->input('availableSlots'));
        session()->put('step2.date', $request->input('date'));

        // Redirect ke halaman berikutnya atau halaman lain setelah memilih staff dan layanan
        return redirect()->route('create3Reservation'); // Ganti dengan route yang sesuai
    }

    public function create3(Request $request)
    {
        $id_layanan = $request->session()->get('step2')['service_id'];
        $id_staff = $request->session()->get('step2')['staff_id'];
        $slot = json_decode($request->session()->get('step2')['availableSlots'], true);
        $date = $request->session()->get('step2')['date'] ?? Carbon::today()->toDateString();

        // Ambil data layanan dan staff berdasarkan ID yang disimpan di session
        $service = Service::findOrFail($id_layanan);
        $staff = Staff::findOrFail($id_staff);
        $systems = SystemSetting::first();

        $service->formatted_waktu = $this->formatTime($service->duration);

        return view('pages.reservations.create.create3', compact('staff', 'service', 'slot', 'systems', 'date'));
    }

    public function store3(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'option_ids' => 'nullable|array',
            'option_ids.*' => 'integer|exists:service_options,id',
            'address' => 'nullable|string',
            'floor_level' => 'nullable|string',
            'parking_available' => 'nullable|in:Yes,No',
            'frequency' => 'nullable|in:One-time,Weekly,Monthly',
        ]);

        $tanggal = $request->input('booking_date', Carbon::today()->toDateString());
        $layanan = Service::findOrFail($request->service_id);

        // Base duration & price from service
        $durasiArray = explode(':', $layanan->duration);
        $durasiMenit = ($durasiArray[0] * 60) + $durasiArray[1];

        $totalPrice = $request->filled('total_price') ? (float) $request->total_price : (float) $layanan->price;
        $totalDurationMinutes = $request->filled('total_duration') ? (int) $request->total_duration : $durasiMenit;

        $selectedOptions = [];

        if ($request->filled('option_ids')) {
            $options = ServiceOption::whereIn('id', $request->option_ids)->get();

            // Recalculate from base to ensure integrity
            $totalPrice = (float) $layanan->price;
            $totalDurationMinutes = $durasiMenit;

            foreach ($options as $option) {
                $totalPrice += (float) $option->price_modifier;
                $totalDurationMinutes += (int) $option->duration_modifier;
                $selectedOptions[] = [
                    'option_name' => $option->option_name,
                    'option_value' => $option->option_value,
                ];
            }
        }

        // Hitung jam berakhir dengan menambahkan total durasi dalam menit (service + add-ons)
        $jam_berakhir = date("H:i:s", strtotime("+$totalDurationMinutes minutes", strtotime($request->start_time)));

        $conflict = Reservation::where('booking_date', $tanggal)
            ->where('staff_id', $request->staff_id)
            ->whereIn('status', ['upcoming', 'processing'])
            ->where(function ($query) use ($request, $jam_berakhir) {
                // Memastikan tidak ada tumpang tindih waktu
                $query->where(function ($q) use ($request) {
                    // Jam awal dari reservasi baru lebih besar atau sama dengan jam_berakhir dari reservasi lama
                    $q->where('start_time', '<', $request->start_time)
                        ->where('end_time', '>', $request->start_time);
                })
                    ->orWhere(function ($q) use ($jam_berakhir) {
                        // Jam berakhir dari reservasi baru lebih kecil atau sama dengan jam_awal dari reservasi lama
                        $q->where('start_time', '<', $jam_berakhir)
                            ->where('end_time', '>', $jam_berakhir);
                    });
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'The selected time conflicts with another reservation.',
            ], 400);
        }

        $reservation = Reservation::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'booking_date' => $tanggal,
            'start_time' => $request->start_time,
            'end_time' => $jam_berakhir,
            'cost' => $totalPrice,
            'travel_fee' => 0,
            'total_amount' => $totalPrice,
            'service_id' => $request->service_id,
            'user_id' => auth()->user()->id,
            'staff_id' => $request->staff_id,
            'status' => 'upcoming',
            'address' => $request->address,
            'floor_level' => $request->floor_level,
            'parking_available' => $request->parking_available ?? 'No',
            'frequency' => $request->frequency ?? 'One-time',
        ]);

        // Attach selected options to pivot for detailed view (single main service)
        if (! empty($selectedOptions)) {
            $reservation->services()->attach($layanan->id, [
                'selected_options' => json_encode($selectedOptions),
                'service_price' => $totalPrice,
                'service_duration' => $totalDurationMinutes,
            ]);
        }

        // Ensure services relationship is loaded for notifications
        $reservation->load('services');
        $data = [
            "staff_id" => $request->staff_id,
            "end_time" => $jam_berakhir,
        ];
        MessageCreated::dispatch($data);

        // Send immediate confirmation email to customer (prefer reservation email, fallback to user email)
        $customerEmail = $reservation->email ?? optional($reservation->users)->email;
        if ($customerEmail) {
            Notification::route('mail', $customerEmail)
                ->notify(new ReservationConfirmedNotification($reservation));

            // Schedule reminder email 24 hours before start time
            $startDateTime = \Carbon\Carbon::parse($reservation->booking_date . ' ' . $reservation->start_time);
            $reminderTime = $startDateTime->copy()->subDay();

            if ($reminderTime->isFuture()) {
                Notification::route('mail', $customerEmail)
                    ->notify((new ReservationReminderNotification($reservation))->delay($reminderTime));
            }
        }

        if (auth()->user()->roles == 'staff') {
            return redirect()->route('indexReservationStaff');
        } elseif (auth()->user()->roles == 'customer') {
            return redirect()->route('indexDashboard');
        }

        // Default redirect (e.g. for admin) so the request never returns an empty response
        return redirect()->route('indexReservationAdmin');
    }

    public function indexStaff(Request $request)
    {
        // Ambil tanggal dari input atau gunakan tanggal hari ini jika tidak ada input
        $date = $request->input('tanggal', Carbon::today()->toDateString());
        $currentTime = Carbon::now()->toTimeString();

        $id_staff = auth()->user()->staff->id;

        // Ambil data berdasarkan tanggal yang dipilih
        $reservations = Reservation::with([
            'users.customers' => function ($query) {
                $query->withTrashed();
            },
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            },
            'users' => function ($query) {
                $query->withTrashed();
            },
        ])->whereDate('booking_date', '=', $date)->where('staff_id', $id_staff)->orderBy('booking_date', 'asc')->orderBy('start_time', 'asc')->get();

        $currentReservation = Reservation::whereDate('booking_date', '=', $date)
            ->where('staff_id', $id_staff)
            ->whereIn('status', ['upcoming', 'processing'])
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>=', $currentTime)
            ->first();

        $systems = SystemSetting::first();
        return view('pages.reservations.indexStaff', compact('reservations', 'date', 'currentReservation', 'systems'));
    }

    public function indexAdmin(Request $request)
    {
        $staffId = $request->input('staff_id');
        $date = $request->input('tanggal');

        $query = Reservation::with([
            'users.customers' => function ($query) {
                $query->withTrashed();
            },
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            },
            'users' => function ($query) {
                $query->withTrashed();
            },
        ]);

        if ($date) {
            $query->whereDate('booking_date', '=', $date);
        }

        if ($staffId) {
            $query->where('staff_id', $staffId);
        }

        // Latest reservations first
        $reservations = $query->orderBy('booking_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(20)
            ->withQueryString();

        $systems = SystemSetting::first();
        $staffList = Staff::orderBy('name')->get();

        return view('pages.reservations.indexAdmin', compact('reservations', 'date', 'systems', 'staffList', 'staffId'));
    }

    public function updateStatus(Request $request)
    {
        $reservation = Reservation::find($request->id);
        if ($reservation) {
            // Handle payment marking
            if ($request->action === 'mark_paid') {
                $reservation->payment_status = 'paid';
                $reservation->payment_completed_at = now();

                if ($request->filled('payment_method')) {
                    $reservation->payment_method = $request->payment_method;
                }

                if ($request->filled('transaction_id')) {
                    $reservation->payment_transaction_id = $request->transaction_id;
                }

                // Auto-confirm booking when payment is marked as paid
                if ($reservation->status === 'verification') {
                    $reservation->status = 'upcoming';
                }

                $reservation->save();

                \RealRashid\SweetAlert\Facades\Alert::success('Success', 'Payment marked as paid successfully');
                return redirect()->back();
            }

            // Handle status update
            if ($request->status == 'finished') {
                $customers = Customer::where('user_id', $reservation->user_id)->first();

                if ($customers) {
                    $customers->points = $customers->points + $reservation->points_earned;
                    $customers->save();
                }

                // Schedule review request email 2 hours after completion
                $customerEmail = $reservation->email ?? optional($reservation->users)->email;
                if ($customerEmail) {
                    Notification::route('mail', $customerEmail)
                        ->notify((new ReviewRequestNotification($reservation))->delay(now()->addHours(2)));
                }
            }

            if ($request->status == 'en_route') {
                $customerEmail = $reservation->email ?? optional($reservation->users)->email;
                if ($customerEmail) {
                    Notification::route('mail', $customerEmail)
                        ->notify(new StaffEnRouteNotification($reservation));
                }
            }

            if ($request->status == 'canceled') {
                $reservation->cancelled_at = now();
            }

            $reservation->status = $request->status;
            $reservation->save();

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Status successfully updated.']);
            }

            \RealRashid\SweetAlert\Facades\Alert::success('Success', 'Status updated successfully');
            return redirect()->back();
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Reservation not found.'], 404);
        }

        \RealRashid\SweetAlert\Facades\Alert::error('Error', 'Reservation not found');
        return redirect()->back();
    }
}
