<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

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
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect('/admin/home')->with('error', 'Admins are not allowed to access this page.');
        }

        $packages = Package::active()->get();
        return view('home', compact('packages'));

    }
    public function search(Request $request)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            abort(403, 'Admins are not allowed to access this page.');
        }

        $term = $request->input('query', '');

        $packages = Package::active()
            ->when($term, function ($q) use ($term) {
                $q->search($term);     // now both scopes exist
            })
            ->get();

        return view('segment.package_grid', compact('packages'))->render();
    }
}
