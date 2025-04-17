<?php

namespace App\Http\Controllers;
use App\Models\Packages;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function index()
    {
        
        $packages = Packages::all();

        return view('admin', ['bookedPackages' => $packages]);
    }
}
