<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Support\Facades\Gate;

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

    public function createAdmin()
    {
        return view('admin.createAdminForm');
    }
}
