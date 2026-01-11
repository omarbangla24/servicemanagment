<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;

class SystemSettingController extends Controller
{
    public function index()
    {
        $systems = SystemSetting::first();
        return view('pages.settings.system.index', compact('systems'));
    }

    public function update(Request $request)
    {
        $systems = SystemSetting::first();

        if ($request->hasFile('imageLogo')) {
            $tujuan_upload = 'img/DataLogo';
            $file = $request->file('imageLogo');
            $filegambar = time() . "_" . $file->getClientOriginalName();

            if ($systems->logo !== "logo_default.png") {
                $last_upload = 'img/DataCustomer/' . $systems->logo;
                if (File::exists($last_upload)) {
                    File::delete($last_upload);
                }
            }

            $systems->logo = $filegambar;
            $file->move($tujuan_upload, $filegambar);
        }

        $systems->name = $request->name;
        $systems->phone = $request->phone;
        $systems->address = $request->address;
        $systems->opening_time = $request->opening_time;
        $systems->closing_time = $request->closing_time;
        $systems->currency = $request->currency ?? 'Rp';

        $systems->save();
        Alert::success('Success', 'Successfully Updated Data');
        return redirect()->route('indexSystem');
    }
}
