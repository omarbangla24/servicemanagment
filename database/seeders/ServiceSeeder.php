<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // 1. Auto Aufbereitung (Car Detailing)
            [
                'name' => 'Car Ext. Hand Wash',
                'description' => 'Exterior Hand Wash. Small: €30, Large: €35, SUV/Van: €45.',
                'duration' => '00:30:00',
                'status' => 'active',
                'price' => 30, // Base price (Small)
                'category' => 'Auto Detailing',
            ],
            [
                'name' => 'Car Int. Basic',
                'description' => 'Interior Basic Cleaning. Small: €40, Large: €45, SUV/Van: €55.',
                'duration' => '00:45:00',
                'status' => 'active',
                'price' => 40,
                'category' => 'Auto Detailing',
            ],
            [
                'name' => 'Car Int. & Ext. Basic',
                'description' => 'Interior & Exterior Basic. Small: €80, Large: €90, SUV/Van: €110.',
                'duration' => '01:30:00',
                'status' => 'active',
                'price' => 80,
                'category' => 'Auto Detailing',
            ],
            [
                'name' => 'Car Int. & Ext. Intensive',
                'description' => 'Interior & Exterior Intensive. Small: €120, Large: €140, SUV/Van: €170.',
                'duration' => '02:30:00',
                'status' => 'active',
                'price' => 120,
                'category' => 'Auto Detailing',
            ],
            [
                'name' => 'Car Premium Complete',
                'description' => 'Premium Complete Detailing. Small: €180, Large: €210, SUV/Van: €250.',
                'duration' => '04:00:00',
                'status' => 'active',
                'price' => 180,
                'category' => 'Auto Detailing',
            ],
            // Car Extras
            [
                'name' => 'Upholstery Cleaning',
                'description' => 'Extra for car seats/upholstery. Starts from €90.',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 90,
                'category' => 'Auto Detailing Extras',
            ],
            [
                'name' => 'Leather Care',
                'description' => 'Extra leather care treatment. Starts from €60.',
                'duration' => '00:45:00',
                'status' => 'active',
                'price' => 60,
                'category' => 'Auto Detailing Extras',
            ],
            [
                'name' => 'Engine Bay Cleaning',
                'description' => 'Professional engine bay cleaning. €30.',
                'duration' => '00:30:00',
                'status' => 'active',
                'price' => 30,
                'category' => 'Auto Detailing Extras',
            ],
            [
                'name' => 'Ozone Treatment',
                'description' => 'Odor removal with Ozone. €40.',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 40,
                'category' => 'Auto Detailing Extras',
            ],

            // 2. Gartenpflege & Rasenmähen (Garden Maintenance)
            [
                'name' => 'Garden Cleaning',
                'description' => 'Garden cleaning. Center size breakdown: Small €50, Medium €100, Large €150-200.',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 50,
                'category' => 'Garden Maintenance',
            ],
            [
                'name' => 'Lawn Mowing',
                'description' => 'Lawn mowing service. Small €20-40, Medium €40-70, Large €70-120. (Price listed is minimum)',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 20,
                'category' => 'Garden Maintenance',
            ],

            // 3. Fenster & Tür Reinigung (Window & Door Cleaning)
            [
                'name' => 'Window Cleaning',
                'description' => 'Single Window (In+Out): €8-15. Balcony Door: €12-20. Complete House (up to 10): €90-150.',
                'duration' => '00:15:00', // per window approx
                'status' => 'active',
                'price' => 8,
                'category' => 'Window & Door Cleaning',
            ],
            [
                'name' => 'Door Cleaning (Ext)',
                'description' => 'House door (inc Glass & Frame): €15-25.',
                'duration' => '00:20:00',
                'status' => 'active',
                'price' => 15,
                'category' => 'Window & Door Cleaning',
            ],
            [
                'name' => 'Door Cleaning (Int)',
                'description' => 'Interior door (Apartment/House): €5-10 per door.',
                'duration' => '00:10:00',
                'status' => 'active',
                'price' => 5,
                'category' => 'Window & Door Cleaning',
            ],

            // 4. Haushaltsreinigung (Household Cleaning)
            [
                'name' => 'Regular Cleaning',
                'description' => 'Regular household cleaning. €24.90/hour. Min booking 2 hours.',
                'duration' => '02:00:00', // Min booking
                'status' => 'active',
                'price' => 49.80, // 2 * 24.90
                'category' => 'Household Cleaning',
            ],
            [
                'name' => 'One-off Cleaning',
                'description' => 'One-time cleaning service. €26.90/hour.',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 26.90,
                'category' => 'Household Cleaning',
            ],
            [
                'name' => 'Deep Cleaning',
                'description' => 'Deep / Grundreinigung. €29.90/hour.',
                'duration' => '01:00:00',
                'status' => 'active',
                'price' => 29.90,
                'category' => 'Household Cleaning',
            ],
        ];

        foreach ($services as $data) {
            Service::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'duration' => $data['duration'],
                'status' => $data['status'],
                'price' => $data['price'],
                'category' => $data['category'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
