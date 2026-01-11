<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'services';

    protected $guarded = [
        'id',
    ];
    protected $dates = ['deleted_at'];

    public function options()
    {
        return $this->hasMany(ServiceOption::class);
    }

    public function reservations()
    {
        return $this->belongsToMany(Reservation::class, 'reservation_services')
                    ->withPivot('selected_options', 'service_price', 'service_duration')
                    ->withTimestamps();
    }
}
