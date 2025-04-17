<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function index()
    {
        
        $packages = Package::all();

        return view('admin', ['bookedPackages' => $packages]);
    }
}
