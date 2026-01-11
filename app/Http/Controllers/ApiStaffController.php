<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Reservation;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApiStaffController extends Controller
{
    public function getData(Request $request)
    {
        $bookingDate = $request->input('booking_date', Carbon::today()->toDateString());

    
        $setting = SystemSetting::first();
        $batasWaktu = $setting->closing_time;
    
        // Ambil tanggal dan jam saat ini
        $currentDate = now()->toDateString();
        $currentTime = now()->format('H:i:s');
    
        // Jika tanggal_pemesanan sama dengan tanggal hari ini dan waktu melebihi batas waktu
        if ($bookingDate === $currentDate && $currentTime > $batasWaktu) {
            // Kembalikan data kosong
            return response()->json([]);
        }
    
        // Ambil staff yang tidak memiliki pemesanan yang melebihi batas jam_berakhir
        $staff = Staff::select('id', 'name', 'photo')
            ->whereDoesntHave('reservations', function ($query) use ($request, $batasWaktu) {
                $query->whereDate('booking_date', $bookingDate)
                    // Pastikan jam_berakhir tidak melebihi batas waktu
                    ->where('end_time', '>', $batasWaktu);
            })
            ->distinct()
            ->get();
    
        return response()->json($staff);
    }    

    public function getDataById($id)
    {

        $staffMember = Staff::select('id', 'name')
            ->find($id);

        return response()->json($staffMember);
    }

    public function countStaffTransactions(){
        $today = Carbon::today();

        $staff = Staff::all();

        $data = $staff->map(function($staffMember) use ($today) {
            $total_reservasi = Reservation::where('staff_id', $staffMember->id)
                ->whereDate('booking_date', $today)
                ->count();

            return [
                'id' => $staffMember->id,
                'name' => $staffMember->name,
                'total_reservasi' => $total_reservasi
            ];
        });

        return response()->json($data);
    }
}
