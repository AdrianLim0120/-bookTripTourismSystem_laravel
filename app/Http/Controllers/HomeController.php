<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        // Fetch all packages from the database
        $packages = DB::table('packages')->get();

        // Pass the packages to the view
        return view('home', ['packages' => $packages]);
    }
    
    function show()
    {
        // Fetch all packages from the database
        $packages = DB::table('packages')->where('is_active', '1')->get();
        // Pass the packages to the view
        return view('home', ['packages' => $packages]);
    }
}
