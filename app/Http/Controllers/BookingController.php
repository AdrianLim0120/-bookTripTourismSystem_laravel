<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Package;
use Illuminate\Support\Facades\Gate;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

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

        $bookings = Booking::with('package') // eager load the related package
            ->where('user_id', $userId)
            ->get();

        $user = User::find($userId);

        if ($bookings->isEmpty()) {
            return view('admin.booking', [
                'user' => $user,
                'bookings' => $bookings,
                'noBookings' => true
            ]);
        }

        return view('admin.booking', [
            'user' => $user,
            'bookings' => $bookings
        ]);
    }


    public function store(Request $request)
    {

        if (!Auth::check()) {
            return redirect()->route('login')->with('noLogin', [
                'type' => 'error',
                'message' => 'Please login to book a package.'
            ]);
        }

        $data = $request->validate([
            'package_id' => 'required|exists:packages,package_id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $package = Package::findOrFail($data['package_id']);

        $existingBooking = Booking::where('user_id', Auth::user()->user_id)
            ->where('package_id', $package->package_id)
            ->first();

        if ($existingBooking) {

            $newQuantity = $existingBooking->quantity + $data['quantity'];

            $additionalCost = $package->price * $data['quantity'];

            $existingBooking->quantity = $newQuantity;
            $existingBooking->total_amount = $existingBooking->total_amount + $additionalCost;
            $existingBooking->updated_date = now();
            $existingBooking->save();

            return redirect()->route('packages.show', ['id' => $package->package_id])
                ->with('successUpdate', [
                    'type' => 'success',
                    'message' => 'Update successful!'
                ]);
        } else {
            Booking::create([
                'user_id' => Auth::user()->user_id,
                'package_id' => $package->package_id,
                'quantity' => $data['quantity'],
                'total_amount' => $package->price * $data['quantity'],
                'created_date' => now(),
            ]);

            return redirect()->route('packages.show', ['id' => $package->package_id])
                ->with('successBooking', [
                    'type' => 'success',
                    'message' => 'Booking successful!'
                ]);
        }
    }

    function showUpcomingBookings()
    {
        $bookings = Booking::leftJoin('packages', 'packages.package_id', '=', 'bookings.package_id')
            ->where('bookings.user_id', Auth::id())
            ->where('packages.date', '>', now())
            ->orderBy('packages.date', 'asc')
            ->select(
                'bookings.*',
                'packages.date as package_date',
                'packages.name as package_name'
            )
            ->paginate(25);

        return view('account.upcoming', compact('bookings'));
    }


}
