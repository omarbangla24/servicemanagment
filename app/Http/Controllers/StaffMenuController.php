<?php

namespace App\Http\Controllers;

use App\Models\StaffMenu;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class StaffMenuController extends Controller
{
    public function index()
    {
        $menus = StaffMenu::orderBy('label')->get();
        return view('pages.management.staff_menus.index', compact('menus'));
    }

    public function create()
    {
        return view('pages.management.staff_menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|alpha_dash|unique:staff_menus,key',
            'label' => 'required|string',
            'route' => 'required|string',
            'request_pattern' => 'required|string',
            'icon' => 'nullable|string',
        ]);

        StaffMenu::create($data);
        Alert::success('Success', 'Staff menu created successfully');
        return redirect()->route('staffMenus.index');
    }

    public function edit(StaffMenu $staffMenu)
    {
        return view('pages.management.staff_menus.edit', ['menu' => $staffMenu]);
    }

    public function update(Request $request, StaffMenu $staffMenu)
    {
        $data = $request->validate([
            'key' => 'required|string|alpha_dash|unique:staff_menus,key,' . $staffMenu->id,
            'label' => 'required|string',
            'route' => 'required|string',
            'request_pattern' => 'required|string',
            'icon' => 'nullable|string',
        ]);

        $staffMenu->update($data);
        Alert::success('Success', 'Staff menu updated successfully');
        return redirect()->route('staffMenus.index');
    }

    public function destroy(StaffMenu $staffMenu)
    {
        $staffMenu->delete();
        Alert::success('Success', 'Staff menu deleted successfully');
        return redirect()->route('staffMenus.index');
    }
}
