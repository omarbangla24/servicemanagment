<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('users')->get();
        return view('pages.management.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('pages.management.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|unique:users,email,NULL,id,deleted_at,NULL',
        ], [
            'email.unique' => 'Email sudah digunakan.',
        ]);

        $user = User::create([
            'email'    => $validated['email'],
            'password' => Hash::make($request->password),
            'roles' => "customers",
        ]);

        $customers = [
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_id' => $user->id,
        ];

        if ($request->hasFile('imageCustomer')) {
            $tujuan_upload = 'img/DataCustomer';
            $file = $request->file('imageCustomer');
            $filegambar = time() . "_" . $file->getClientOriginalName();
            $file->move($tujuan_upload, $filegambar);
            $customers['photo'] = $filegambar;
        }

        Customer::create($customers);
        Alert::success('Success', 'Successfully Added Data');
        return redirect()->route('indexCustomer')->with($validated);
    }

    public function edit($id)
    {
        $customer = Customer::where('id', $id)->first();
        return view('pages.management.customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customers = Customer::findOrFail($id);

        if ($request->hasFile('imageCustomer')) {
            $tujuan_upload = 'img/DataCustomer';
            $file = $request->file('imageCustomer');
            $filegambar = time() . "_" . $file->getClientOriginalName();

            if ($customers->photo !== "default_foto.jpg") {
                $last_upload = 'img/DataCustomer/' . $customers->photo;
                if (File::exists($last_upload)) {
                    File::delete($last_upload);
                }
            }

            $customers->photo = $filegambar;
            $file->move($tujuan_upload, $filegambar);
        }

        if ($customers->users->email !== $request->email) {
            $validated = $request->validate([
                'email' => 'required|unique:users,email,' . $customers->users->id . ',id,deleted_at,NULL',
            ], [
                'email.unique' => 'Email sudah digunakan.',
            ]);

            $customers->users->email = $request->email;
            $customers->users->save();

        }

        $customers->name = $request->name;
        $customers->phone = $request->phone;
        $customers->address = $request->address;
        $customers->save();

        if ($customers->users->email !== $request->email) {
            return redirect()->route('indexCustomer')->with($validated);
        } else {
            Alert::success('Success', 'Successfully Updated Data');
            return redirect()->route('indexCustomer');
        }
    }

    public function delete(User $id)
    {
        if ($id->customers->photo !== "default_foto.jpg") {
            $last_upload = 'img/DataCustomer/' . $id->customers->photo;
            if (File::exists($last_upload)) {
                File::delete($last_upload);
            }
        }
        $id->delete();
        Alert::success('Success', 'Customer data successfully deleted.');
        return redirect()->back();
    }
}
