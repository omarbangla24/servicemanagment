<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Service;
use Illuminate\Http\Request;

class ApiServiceController extends Controller
{
    public function getData()
    {
        $services = Service::all();
        $data = []; // Untuk menampung data yang sudah diformat

        foreach ($services as $layanan) {
            // Parse string waktu menggunakan Carbon
            $time = Carbon::parse($layanan->duration);

            // Logika untuk mengubah format waktu
            if ($time->hour > 0) {
                $layanan->formatted_waktu = $time->hour . " hours " . $time->minute . " minutes";
            } elseif ($time->minute > 0) {
                $layanan->formatted_waktu = $time->minute . " minutes";
            } else {
                $layanan->formatted_waktu = $time->second . " seconds";
            }

            // Add updated data to array
            $data[] = [
                'id' => $layanan->id,
                'name' => $layanan->name,
                'category' => $layanan->category, // Added category
                'description' => $layanan->description,
                'duration' => $layanan->duration,
                'point_active' => $layanan->points_aktif, // Translating key
                'price' => (int) $layanan->price,
                'photo' => $layanan->photo,
                'formatted_time' => $layanan->formatted_waktu, // Translating key
            ];
        }

        // Group by category
        $groupedData = collect($data)->groupBy('category');

        // Return grouped data as JSON
        return response()->json($groupedData);
    }

    public function getDataById($id)
    {
        $layanan = Service::select('id', 'name', 'price', 'status')
            ->find($id);

        // Inisialisasi variabel point
        $poin = null;

        // Jika point_aktif bernilai 'active', kalkulasi point sebagai 1% dari harga
        if ($layanan && $layanan->points_aktif === 'active') {
            $poin = $layanan->price * 0.01;
        } else {
            $poin = 0;
        }

        // Kembalikan respons JSON dengan tambahan field point
        return response()->json([
            'id' => $layanan->id,
            'name' => $layanan->name,
            'price' => (int) $layanan->price,
            'points' => (int) $poin
        ]);
    }
}
