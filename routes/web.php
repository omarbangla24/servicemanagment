<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\StaffMenuController;
use App\Models\Reservation;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//-------------------------------- AUTH ----------------------------------------------------
Route::prefix('/')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('indexAuth');
    Route::get('/create', [AuthController::class, 'create'])->name('registerAuth');
    Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticateAuth');
    Route::post('/store', [AuthController::class, 'store'])->name('storeAuth');
    Route::post('/out-auth', [AuthController::class, 'out'])->name('outAuth');
});

Route::middleware(['auth'])->group(function () {
//-------------------------------- DASHBOARD -----------------------------------------------
Route::get('/dashboard', [DashboardController::class, 'index'])->name('indexDashboard');

//-------------------------------- ADMIN ONLY MANAGEMENT (USERS, STAFF, CUSTOMERS) ---------
Route::middleware(['role:admin'])->group(function () {
    // USER MANAGEMENT
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('indexUser');
        Route::get('/create', [UserController::class, 'create'])->name('createUser');
        Route::post('/store', [UserController::class, 'store'])->name('storeUser');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('editUser');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('updateUser');
        Route::post('/reset-password/{id}', [UserController::class, 'resetPassword'])->name('resetPasswordUser');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('deleteUser');
    });

    // STAFF MANAGEMENT
    Route::prefix('staff')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('indexStaff');
        Route::get('/create', [StaffController::class, 'create'])->name('createStaff');
        Route::get('/edit/{id}', [StaffController::class, 'edit'])->name('editStaff');
        Route::post('/store', [StaffController::class, 'store'])->name('storeStaff');
        Route::post('/update/{id}', [StaffController::class, 'update'])->name('updateStaff');
        Route::delete('/delete/{id}', [StaffController::class, 'delete'])->name('deleteStaff');
    });

    // CUSTOMER MANAGEMENT
    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('indexCustomer');
        Route::get('/create', [CustomerController::class, 'create'])->name('createCustomer');
        Route::get('/edit/{id}', [CustomerController::class, 'edit'])->name('editCustomer');
        Route::post('/store', [CustomerController::class, 'store'])->name('storeCustomer');
        Route::post('/update/{id}', [CustomerController::class, 'update'])->name('updateCustomer');
        Route::delete('/delete/{id}', [CustomerController::class, 'delete'])->name('deleteCustomer');
    });

    // STAFF MENU CONFIGURATION
    Route::prefix('staff-menus')->group(function () {
        Route::get('/', [StaffMenuController::class, 'index'])->name('staffMenus.index');
        Route::get('/create', [StaffMenuController::class, 'create'])->name('staffMenus.create');
        Route::post('/store', [StaffMenuController::class, 'store'])->name('staffMenus.store');
        Route::get('/edit/{staffMenu}', [StaffMenuController::class, 'edit'])->name('staffMenus.edit');
        Route::put('/update/{staffMenu}', [StaffMenuController::class, 'update'])->name('staffMenus.update');
        Route::delete('/delete/{staffMenu}', [StaffMenuController::class, 'destroy'])->name('staffMenus.destroy');
    });

    //-------------------------------- SYSTEM SETTINGS (ADMIN ONLY) ---------------------------
    Route::prefix('system')->group(function () {
        Route::get('/', [SystemSettingController::class, 'index'])->name('indexSystem');
        Route::post('/update', [SystemSettingController::class, 'update'])->name('updateSystem');
    });

    //-------------------------------- RESERVATION LIST FOR ADMIN ----------------------------
    Route::get('reservationlist/admin', [ReservationController::class, 'indexAdmin'])->name('indexReservationAdmin');

    //-------------------------------- DEVELOPER ZONE (ADMIN ONLY) ---------------------------
    Route::get('/developer', [\App\Http\Controllers\DeveloperZoneController::class, 'index'])->name('developer.index');
});

//-------------------------------- SERVICES (ADMIN & STAFF, PER-STAFF MENU PERMISSION) -----
Route::middleware(['role:admin,staff', 'staff_menu:services'])->group(function () {
    Route::prefix('services')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('indexService');
        Route::get('/create', [ServiceController::class, 'create'])->name('createService');
        Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('editService');
        Route::post('/store', [ServiceController::class, 'store'])->name('storeService');
        Route::post('/update/{id}', [ServiceController::class, 'update'])->name('updateService');
        Route::delete('/delete/{id}', [ServiceController::class, 'delete'])->name('deleteService');

        // Category Routes
        Route::prefix('category')->group(function() {
            Route::get('/', [\App\Http\Controllers\CategoryController::class, 'index'])->name('indexCategory');
            Route::get('/create', [\App\Http\Controllers\CategoryController::class, 'create'])->name('createCategory');
            Route::post('/store', [\App\Http\Controllers\CategoryController::class, 'store'])->name('storeCategory');
            Route::get('/edit/{id}', [\App\Http\Controllers\CategoryController::class, 'edit'])->name('editCategory');
            Route::put('/update/{id}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('updateCategory');
            Route::delete('/delete/{id}', [\App\Http\Controllers\CategoryController::class, 'delete'])->name('deleteCategory');
        });
    });

});

//-------------------------------- RESERVATION LIST FOR STAFF (PER-STAFF MENU PERMISSION) --
Route::middleware(['role:admin,staff', 'staff_menu:reservation_data'])->group(function () {
    Route::get('reservationlist/staff', [ReservationController::class, 'indexStaff'])->name('indexReservationStaff');
});

//-------------------------------- CUSTOMER/ADMIN/STAFF RESERVATIONS & PAYMENTS ------------
Route::middleware(['role:admin,staff,customer'])->group(function () {
    Route::prefix('reservations')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('indexReservation');
        Route::get('/create1/{id}', [ReservationController::class, 'create1'])->name('create1Reservation');
        Route::post('/store1', [ReservationController::class, 'store1'])->name('store1Reservation');
        Route::get('/create2', [ReservationController::class, 'create2'])->name('create2Reservation');
        Route::post('/store2', [ReservationController::class, 'store2'])->name('store2Reservation');
        Route::get('/create3', [ReservationController::class, 'create3'])->name('create3Reservation');
        Route::post('/store3', [ReservationController::class, 'store3'])->name('store3Reservation');
    });

    //-------------------------------- PAYPAL (CUSTOMER) ------------------------------------
    Route::get('paypal/payment', [\App\Http\Controllers\PaypalController::class, 'payment'])->name('paypal.payment');
    Route::get('paypal/success', [\App\Http\Controllers\PaypalController::class, 'success'])->name('paypal.success');
    Route::get('paypal/cancel', [\App\Http\Controllers\PaypalController::class, 'cancel'])->name('paypal.cancel');
});

//-------------------------------- RESERVATION STATUS UPDATE (ADMIN, STAFF, CUSTOMER) ------
Route::post('reservations/update-status', [ReservationController::class, 'updateStatus'])
    ->middleware('role:admin,staff,customer')
    ->name('reservation.updateStatus');

}); // End of auth middleware group
