<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function show($id)
    {
        $package = Package::findById($id); // Use the scope to find the package by ID

        if (!$package) {
            return redirect()->route('home')->with('error', 'Package not found.');
        }

        return view('packages.show', compact('package'));
    }
}
