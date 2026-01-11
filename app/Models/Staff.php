<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'staff';

    protected $guarded = [
        'id',
    ];
    protected $dates = ['deleted_at'];

    protected $casts = [
        'menu_permissions' => 'array',
    ];

    public function users(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reservations(){
        return $this->hasOne(Reservation::class, 'staff_id', 'id');
    }

    public function workSchedules()
    {
        return $this->hasMany(StaffWorkSchedule::class);
    }
}
