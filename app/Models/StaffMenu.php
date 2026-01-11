<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'route',
        'request_pattern',
        'icon',
    ];
}
