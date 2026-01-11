<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceOption;

class ServiceOptionSeeder extends Seeder
{
    public function run(): void
    {
        // Get services by name to add their specific options
        
        // Auto Detailing Options
        $autoServices = Service::where('category', 'Auto Detailing')->get();
        foreach ($autoServices as $service) {
            // Type options
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Type',
                'option_value' => 'Interior Only',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Type',
                'option_value' => 'Exterior Only',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Type',
                'option_value' => 'Full (Interior + Exterior)',
                'price_modifier' => 20,
                'duration_modifier' => 30,
            ]);
            
            // Add-ons
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Add-ons',
                'option_value' => 'Stain Removal',
                'price_modifier' => 15,
                'duration_modifier' => 20,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Add-ons',
                'option_value' => 'Pet Hair Removal',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Add-ons',
                'option_value' => 'Polishing',
                'price_modifier' => 25,
                'duration_modifier' => 30,
            ]);
        }

        // Window Cleaning Options
        $windowServices = Service::where('category', 'Window & Door Cleaning')->get();
        foreach ($windowServices as $service) {
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Coverage',
                'option_value' => 'Inside + Outside',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Coverage',
                'option_value' => 'Outside Only',
                'price_modifier' => -5,
                'duration_modifier' => -10,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Special',
                'option_value' => 'Special Stains',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Special',
                'option_value' => 'High Reach Required',
                'price_modifier' => 15,
                'duration_modifier' => 20,
            ]);
        }

        // Carpet & Upholstery Options
        $carpetService = Service::where('name', 'LIKE', '%Carpet%')->orWhere('name', 'LIKE', '%Upholstery%')->first();
        if ($carpetService) {
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Item Type',
                'option_value' => 'Carpet',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Item Type',
                'option_value' => 'Sofa',
                'price_modifier' => 5,
                'duration_modifier' => 10,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Item Type',
                'option_value' => 'Mattress',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Size',
                'option_value' => 'Small',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Size',
                'option_value' => 'Medium',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Size',
                'option_value' => 'Large',
                'price_modifier' => 20,
                'duration_modifier' => 30,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Condition',
                'option_value' => 'Heavy Stains',
                'price_modifier' => 15,
                'duration_modifier' => 20,
            ]);
            ServiceOption::create([
                'service_id' => $carpetService->id,
                'option_name' => 'Condition',
                'option_value' => 'Pet Damage',
                'price_modifier' => 20,
                'duration_modifier' => 25,
            ]);
        }

        // Hausmeister Service Options
        $hausmeisterService = Service::where('name', 'LIKE', '%Hausmeister%')->first();
        if ($hausmeisterService) {
            ServiceOption::create([
                'service_id' => $hausmeisterService->id,
                'option_name' => 'Repair Type',
                'option_value' => 'Electrical',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $hausmeisterService->id,
                'option_name' => 'Repair Type',
                'option_value' => 'Plumbing',
                'price_modifier' => 5,
                'duration_modifier' => 10,
            ]);
            ServiceOption::create([
                'service_id' => $hausmeisterService->id,
                'option_name' => 'Repair Type',
                'option_value' => 'Door Repair',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
            ServiceOption::create([
                'service_id' => $hausmeisterService->id,
                'option_name' => 'Repair Type',
                'option_value' => 'Furniture Assembly',
                'price_modifier' => 15,
                'duration_modifier' => 20,
            ]);
        }

        // Garden Maintenance Options
        $gardenServices = Service::where('category', 'Garden Maintenance')->get();
        foreach ($gardenServices as $service) {
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Garden Size',
                'option_value' => 'Small',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Garden Size',
                'option_value' => 'Medium',
                'price_modifier' => 15,
                'duration_modifier' => 30,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Garden Size',
                'option_value' => 'Large',
                'price_modifier' => 30,
                'duration_modifier' => 60,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Additional',
                'option_value' => 'Waste Disposal',
                'price_modifier' => 10,
                'duration_modifier' => 15,
            ]);
        }

        // Household Cleaning Options
        $householdServices = Service::where('category', 'Household Cleaning')->get();
        foreach ($householdServices as $service) {
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Size',
                'option_value' => 'Small (1-2 rooms)',
                'price_modifier' => 0,
                'duration_modifier' => 0,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Size',
                'option_value' => 'Medium (3-4 rooms)',
                'price_modifier' => 20,
                'duration_modifier' => 30,
            ]);
            ServiceOption::create([
                'service_id' => $service->id,
                'option_name' => 'Size',
                'option_value' => 'Large (5+ rooms)',
                'price_modifier' => 40,
                'duration_modifier' => 60,
            ]);
        }
    }
}
