<?php

namespace App\Http\Controllers;

use App\Models\Package;  
use Illuminate\Http\Request;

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
    
    function index()
    {
        $packages = Package::active()->get();
        return view('home', compact('packages'));
    }
    
    public function search(Request $request)
    {
        $term = $request->input('query', '');
    
        $packages = Package::active()
            ->when($term, function ($q) use ($term) {
                $q->search($term);     // now both scopes exist
            })
            ->get();
    
        return view('segment.package_grid', compact('packages'))->render();
    }
}
