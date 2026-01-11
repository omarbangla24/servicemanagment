<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApiReservationController extends Controller
{
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'id_layanan' => 'required',
            'booking_date' => 'required|date',
            'id_staff' => 'required',
        ]);

        // Jam buka dan tutup toko
        $setting = SystemSetting::first();
        $jamBuka = Carbon::createFromFormat('H:i:s', $setting->opening_time);

        if (Carbon::today()->toDateString() === $request->booking_date && Carbon::now()->greaterThan($jamBuka)) {
            $tokoBuka = Carbon::now();
            $tokoBuka->minute = ceil($tokoBuka->minute / 30) * 30;
            if ($tokoBuka->minute === 60) {
                $tokoBuka->addHour()->minute = 0;
            }
            $tokoBuka->second = 0;
        } else {
            $tokoBuka = $jamBuka;
        }
        $tokoTutup = Carbon::createFromFormat('H:i:s', $setting->closing_time);

        // Data reservasi (contoh)
        $reservations = Reservation::where('booking_date', $request->booking_date)
            ->where('staff_id', $request->id_staff)
            ->whereIn('status', ['upcoming', 'processing'])
            ->get(['start_time', 'end_time'])
            ->map(function ($item) {
                return [
                    'start_time' => $item->start_time, // Kolom dari database sudah dalam format string
                    'end_time' => $item->end_time,
                ];
            })->toArray();

        // Duration layanan yang dipilih (dalam menit)
        $layanan = Service::select('duration')->find($request->id_layanan);
        $serviceDuration = Carbon::parse($layanan->duration)->hour * 60 + Carbon::parse($layanan->duration)->minute;

        // Konversi reservasi ke waktu
        $reservations = collect($reservations)->map(function ($reservation) {
            return [
                'start_time' => Carbon::createFromFormat('H:i:s', $reservation['start_time']),
                'end_time' => Carbon::createFromFormat('H:i:s', $reservation['end_time']),
            ];
        });

        // Cari slot kosong
        $availableSlots = $this->findAvailableSlots($tokoBuka, $tokoTutup, $reservations, $serviceDuration);

        return response()->json($availableSlots);
    }

    private function findAvailableSlots($tokoBuka, $tokoTutup, $reservations, $serviceDuration)
    {
        $availableSlots = [];
        $startTime = $tokoBuka;

        // Addkan dummy akhir untuk mempermudah perhitungan slot terakhir
        $reservations = $reservations->sortBy('start_time');
        $reservations->push(['start_time' => $tokoTutup, 'end_time' => $tokoTutup]);

        foreach ($reservations as $reservation) {
            $reservedStart = $reservation['start_time'];
            $reservedEnd = $reservation['end_time'];

            // Periksa apakah ada ruang antara waktu saat ini dan awal reservasi
            while ($startTime->addMinutes($serviceDuration)->lte($reservedStart)) {
                $availableSlots[] = [
                    'start_time' => $startTime->copy()->subMinutes($serviceDuration)->format('H:i:s'),
                    'end_time' => $startTime->format('H:i:s'),
                ];
            }

            // Set waktu mulai ke waktu selesai reservasi jika berada dalam slot
            $startTime = max($startTime, $reservedEnd);
        }

        return $availableSlots;
    }

    public function getData($user_id)
    {
        // Active / upcoming reservations for a given user
        $reservation = Reservation::with([
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            }
        ])->where('user_id', $user_id)
            ->whereIn('status', ['verification', 'upcoming', 'processing'])
            ->whereRaw("STR_TO_DATE(CONCAT(booking_date, ' ', end_time), '%Y-%m-%d %H:%i:%s') >= ?", [now()])
            ->orderByRaw("status = 'processing' DESC, created_at DESC")
            ->get();

        $data = [];
        foreach ($reservation as $r) {
            $data[] = [
                'id' => $r->id,
                'name' => $r->name,
                'booking_date' => $r->booking_date,
                'start_time' => $r->start_time,
                'end_time' => $r->end_time,
                'staff' => optional($r->staff)->name,
                'service' => optional($r->service)->name,
                'status' => $r->status,
            ];
        }

        return response()->json($data);
    }

    public function getDataId($id)
    {
        $reservation = Reservation::with([
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            }
        ])->findOrFail($id);

        $data = [
            'id' => $id,
            'name' => $reservation->name,
            'booking_date' => $reservation->booking_date,
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'points_used' => $reservation->points_used,
            'cost' => $reservation->cost,
            'staff' => optional($reservation->staff)->name,
            'service' => optional($reservation->service)->name,
            'status' => $reservation->status,
            'address' => $reservation->address,
            'floor_level' => $reservation->floor_level,
            'parking_available' => $reservation->parking_available,
            'preferred_time_slot' => $reservation->preferred_time_slot,
            'frequency' => $reservation->frequency,
            'phone' => $reservation->phone,
            'email' => $reservation->email,
            'payment_method' => $reservation->payment_method,
            'coupon_code' => $reservation->coupon_code,
        ];
        return response()->json($data);
    }

    public function getDataHistory($user_id)
    {
        $reservation = Reservation::with([
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            }
        ])->where('user_id', $user_id)->orderBy('created_at', 'desc')->get();

        $data = [];
        foreach ($reservation as $r) {
            $data[] = [
                'id' => $r->id,
                'name' => $r->name,
                'booking_date' => $r->booking_date,
                'start_time' => $r->start_time,
                'end_time' => $r->end_time,
                'staff' => optional($r->staff)->name,
                'service' => optional($r->service)->name,
                'status' => $r->status,
            ];
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $layanan = Service::find($request->id_layanan);

        // Konversi durasi layanan dari format H:i:s ke total menit
        $durasiArray = explode(':', $layanan->duration);
        $durasiMenit = ($durasiArray[0] * 60) + $durasiArray[1];

        // Hitung jam berakhir dengan menambahkan durasi dalam menit
        $jam_berakhir = date("H:i:s", strtotime("+$durasiMenit minutes", strtotime($request->start_time)));

        $conflict = Reservation::where('booking_date', $request->booking_date)
            ->where('staff_id', $request->id_staff)
            ->whereIn('status', ['upcoming', 'processing'])
            ->where(function ($query) use ($request, $jam_berakhir) {
                $query->where(function ($q) use ($request, $jam_berakhir) {
                    // Memastikan tidak ada tumpang tindih waktu
                    // Jika jam_awal baru berada di antara jam_awal lama dan jam_berakhir lama
                    $q->where('start_time', '<', $jam_berakhir)
                        ->where('end_time', '>', $request->start_time);
                })
                    ->orWhere(function ($q) use ($request, $jam_berakhir) {
                        // Jika jam_berakhir baru berada di antara jam_awal lama dan jam_berakhir lama
                        $q->where('start_time', '<', $request->start_time)
                            ->where('end_time', '>', $jam_berakhir);
                    });
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu yang dipilih bertabrakan dengan reservasi lain.',
            ], 400);
        }

        // Save reservasi baru
        $reservation = Reservation::create([
            'name' => $request->name,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $jam_berakhir,
            'points_earned' => $request->points_didapatkan,
            'points_used' => $request->points_digunakan,
            'cost' => $request->cost,
            'service_id' => $request->id_layanan,
            'user_id' => $request->id_user,
            'staff_id' => $request->id_staff,
            'status' => 'verification',
            // New Fields
            'address' => $request->address,
            'floor_level' => $request->floor_level,
            'parking_available' => $request->parking_available,
            'preferred_time_slot' => $request->preferred_time_slot,
            'frequency' => $request->frequency,
            'phone' => $request->phone,
            'email' => $request->email,
            'payment_method' => $request->payment_method,
            'coupon_code' => $request->coupon_code,
        ]);

        $customers = Customer::where('user_id', $request->id_user)->first();

        if ($customers) {
            $customers->points = $request->points_total;
            $customers->save();
        }

        return response()->json([
            'success' => true,
            'reservationId' => $reservation->id
        ], 201);
    }

    public function getDataVerification($id){
        $reservation = Reservation::with([
            'service' => function ($query) {
                $query->withTrashed();
            },
            'staff' => function ($query) {
                $query->withTrashed();
            }
        ])->findOrFail($id);

        $data = [
            'id' => $id,
            'payment_photo' => $reservation->payment_photo,
            'created_at' => $reservation->created_at,
        ];
        return response()->json($data);
    }

    public function storeVerification(Request $request, $id)
    {
        $request->validate([
            'imagePayment' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('imagePayment')) {
            try {

                $file = $request->file('imagePayment');
                $tujuan_upload = 'img/DataPayment';
                $filegambar = time() . "_" . $file->getClientOriginalName();
                $file->move($tujuan_upload, $filegambar);

                $reservation = Reservation::with([
                    'service' => function ($query) {
                        $query->withTrashed();
                    },
                    'staff' => function ($query) {
                        $query->withTrashed();
                    }
                ])->findOrFail($id);

                $last_upload = 'img/DataPayment/' . $reservation->photo_payment;
                if (File::exists($last_upload)) {
                    File::delete($last_upload);
                }

                $reservation->photo_payment = $filegambar;
                $reservation->save();

                return response()->json([
                    'message' => 'Image uploaded successfully'
                ], 200);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Failed to upload image'], 500);
            }
        }

        return response()->json(['message' => 'No image found'], 400);
    }

    public function cancel($id)
    {
        $reservation = Reservation::find($id);
        $currentTime = Carbon::now();
        $reservation->status = 'canceled';
        $reservation->cancelled_at = $currentTime;
        $reservation->save();

        return response()->json(['message' => 'Pesanan berhasil dibatalkan.']);
    }
}
