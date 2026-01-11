<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemSetting extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'system_settings';

    protected $guarded = [
        'id',
    ];
    protected $dates = ['deleted_at'];
}
