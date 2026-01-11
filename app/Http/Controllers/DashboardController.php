<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $role = auth()->user()->roles;

            switch ($role) {
                case 'admin':
                    $myData = Admin::all()->where('user_id', '=', auth()->user()->id)->first();
                    $reservation = Reservation::where('booking_date', today()->toDateString())->whereIn('status', ['upcoming', 'processing'])->count();
                    $totalReservations = Reservation::count();
                    $pendapatan = Reservation::whereYear('booking_date', now()->year)
                        ->whereIn('status', ['finished'])
                        ->whereMonth('booking_date', now()->month)
                        ->sum('cost');
                    $customers = Customer::count();
                    $systems = SystemSetting::first();
                    $datas = [
                        'myData' => $myData,
                        'countReservations' => $reservation,
                        'totalReservations' => $totalReservations,
                        'pendapatan' => $pendapatan,
                        'countCustomer' => $customers,
                        'systems' => $systems,
                    ];
                    break;
                case 'staff':
                    $id_staff = auth()->user()->staff->id;
                    $myData = Staff::all()->where('user_id', auth()->user()->id)->first();
                    $reservation = Reservation::where('booking_date', today()->toDateString())->where('staff_id', $id_staff)->whereIn('status', ['upcoming', 'processing'])->count();
                    $datas = [
                        'myData' => $myData,
                        'countReservations' => $reservation,
                    ];
                    break;
                case 'customer':
                    $id_user = auth()->user()->id;
                    $myData = Customer::all()->where('user_id', auth()->user()->id)->first();
                    $reservation = Reservation::where('booking_date', '>=', today()->toDateString())
                        ->where('user_id', $id_user)
                        ->count();
                    $datas = [
                        'myData' => $myData,
                        'countReservations' => $reservation,
                    ];
                    break;
            }
        }
        return view('pages.dashboard.dashboard', $datas);
    }
}
