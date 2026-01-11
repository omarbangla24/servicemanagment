<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::create([
            'name' => 'Aara Services',
            'address' => 'Iserlohn-Hennen, Germanya',
            'phone' => '0123-4567-89',
            'opening_time' => '08:00:00',
            'closing_time' => '18:00:00',
            'currency' => '€',
        ]);
    }
}
