<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffWorkSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'day_of_week',
        'work_start_time',
        'work_end_time',
        'is_day_off',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
