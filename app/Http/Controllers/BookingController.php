<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Package;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function showPackageBookings($package_id)
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        // Find the package
        $package = Package::findOrFail($package_id);

        // Get all users who booked this package
        $users = User::whereHas('bookings', function ($query) use ($package_id) {
            $query->where('package_id', $package_id);
        })->get();

        return view('admin.packageBookedUser', [
            'package' => $package,
            'users' => $users
        ]);
    }

    function showBooking($userId)
    {

        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        $bookings = DB::table('bookings')->where('user_id', $userId)->get();
        // $packageId = $bookings->get('package_id');
        // $packages = Packages::where('package_id', $packageId)->get();
        $packageIds = $bookings->pluck('package_id');
        $packages = DB::table('packages')->whereIn('package_id', $packageIds)->get()->keyBy('package_id');
        $user = User::find($userId);

        if ($bookings->isEmpty()) {
            return redirect()->route('home')->with('error', 'No bookings found for this user.');
        }
        return view('admin.booking', ['user' => $user, 'bookings' => $bookings, 'packages' => $packages]);
    }
}
