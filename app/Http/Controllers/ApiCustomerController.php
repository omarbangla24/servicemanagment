<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ApiCustomerController extends Controller
{
    public function getData($id)
    {
        $customers = Customer::findOrFail($id);

        $currentDate = now()->toDateString();
        $currentTime = now()->toTimeString();

        // Hitung jumlah reservasi yang akan datang dalam satu query langsung
        $countReservations = Reservation::where('user_id', $customers->id_user)
            ->where('booking_date', '>=', $currentDate)
            ->whereIn('status', ['upcoming', 'processing'])
            ->count();

        return response()->json([
            'id' => $customers->id,
            'name' => $customers->name,
            'email' => $customers->users->email,
            'phone' => $customers->phone,
            'address' => $customers->address,
            'points' => (int) $customers->points,
            'photo' => $customers->photo,
            'count_reservasi' => (int) $countReservations,
        ]);
    }
}
