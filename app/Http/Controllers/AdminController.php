<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //

    public function index()
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        $packages = Package::all();

        return view('admin/home', ['packages' => $packages]);
    }

    public function showAdminForm()
    {
        return view('admin.createAdminForm');
    }

    public function createAdmin(Request $request)
    {
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users',
        //     'contact_number' => 'required|min:10|max:15|numeric',
        //     'password' => 'required|string|min:8|confirmed',
        // ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'contact_number' => 'required|digits_between:10,15',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_number = $request->contact_number;
        $user->password = Hash::make($request->password);
        $user->is_admin = 1;
        $user->save();

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');

    }
}
