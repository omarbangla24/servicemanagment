<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        $systems = SystemSetting::first();

        // Manipulasi waktu untuk setiap layanan
        foreach ($services as $layanan) {
            // Parse string waktu menggunakan Carbon
            $time = Carbon::parse($layanan->duration);

            // Logika untuk mengubah format waktu
            if ($time->hour > 0) {
                // If more than or equal to one hour, display in hour format
                $layanan->formatted_waktu = $time->hour . " hours " . $time->minute . " minutes";
            } elseif ($time->minute > 0) {
                // If more than or equal to one minute, display in minute format
                $layanan->formatted_waktu = $time->minute . " minutes";
            } else {
                // If less than one minute, display in second format
                $layanan->formatted_waktu = $time->second . " seconds";
            }
        }

        return view('pages.services.jenisLayanan.index', compact('services', 'systems'));
    }

    public function create()
    {
        $systems = SystemSetting::first();
        $categories = \App\Models\Category::all();
        return view('pages.services.jenisLayanan.create', compact('systems', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'duration' => ['required',  function ($attribute, $value, $fail) {
                if (strtotime($value) === strtotime('00:00')) {
                    $fail('Duration cannot be 00:00');
                }
            },],
        ], [
            'duration.required' => 'Service duration is required.',
        ]);

        $poin = $request->has('points') ? 'active' : 'inactive';

        // Use selected category or new one
        $categoryName = $request->category === 'Other' ? $request->new_category : $request->category;

        $service = [
            'name' => $request->name,
            'description' => $request->description,
            'duration' => $request->duration,
            'status' => $poin,
            'price' => $request->price,
            'category' => $categoryName,
        ];

        if ($request->hasFile('imageService')) {
            $tujuan_upload = 'img/DataService';
            $file = $request->file('imageService');
            $filegambar = time() . "_" . $file->getClientOriginalName();
            $file->move($tujuan_upload, $filegambar);
            $service['photo'] = $filegambar;
        }

        Service::create($service);
        Alert::success('Success', 'Successfully Added Data');
        return redirect()->route('indexService');
    }

    public function edit($id)
    {
        $service = Service::where('id', $id)->first();
        $systems = SystemSetting::first();
        $categories = \App\Models\Category::all();

        return view('pages.services.jenisLayanan.edit', compact('service', 'systems', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'duration' => ['required',  function ($attribute, $value, $fail) {
                if (strtotime($value) === strtotime('00:00')) {
                    $fail('Duration cannot be 00:00');
                }
            },],
        ], [
            'duration.required' => 'Service duration is required.',
        ]);
        $service = Service::findOrFail($id);
        $poin = $request->has('points') ? 'active' : 'inactive';

        if ($request->hasFile('imageService')) {
            $tujuan_upload = 'img/DataService';
            $file = $request->file('imageService');
            $filegambar = time() . "_" . $file->getClientOriginalName();

            if ($service->photo !== "default_foto.jpg") {
                $last_upload = 'img/DataService/' . $service->photo;
                if (File::exists($last_upload)) {
                    File::delete($last_upload);
                }
            }

            $service->photo = $filegambar;
            $file->move($tujuan_upload, $filegambar);
        }
        
        // Use selected category or new one
        $categoryName = $request->category === 'Other' ? $request->new_category : $request->category;

        $service->name = $request->name;
        $service->category = $categoryName;
        $service->description = $request->description;
        $service->duration = $request->duration;
        $service->status = $poin;
        $service->price = $request->price;
        $service->save();

        Alert::success('Success', 'Successfully Updated Data');
        return redirect()->route('indexService');
    }

    public function delete(Service $id)
    {
        if ($id->photo !== "default_foto.jpg") {
            $last_upload = 'img/DataService/' . $id->photo;
            if (File::exists($last_upload)) {
                File::delete($last_upload);
            }
        }
        $id->delete();
        Alert::success('Success', 'Service data successfully deleted.');
        return redirect()->back();
    }
}
