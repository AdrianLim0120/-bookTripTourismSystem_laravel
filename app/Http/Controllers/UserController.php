<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function showAllUsers()
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        $data = User::where('is_admin', 0)->paginate(5); // Only non-admin users
        return view('admin.userInfo', ['users' => $data]);
    }

    public function profile()
    {
        if (Gate::denies('access-user')) {
            abort(403, 'Only users can access this page.');
        }

        // get the logged-in user
        $user = Auth::user();

        // load upcoming bookings for this user
        $upcoming = Booking::leftJoin('packages', 'packages.package_id', '=', 'bookings.package_id')
            ->where('bookings.user_id', $user->user_id)
            ->where('packages.date',    '>', now())
            ->orderBy('packages.date',  'asc')
            ->select([
                'bookings.*',
                'packages.date as package_date',
                'packages.package_name as package_name',
            ])
            ->paginate(25);

        $past = Booking::leftJoin('packages', 'packages.package_id', '=', 'bookings.package_id')
            ->where('bookings.user_id', $user->user_id)
            ->where('packages.date',    '<=', now())
            ->orderBy('packages.date',  'asc')
            ->select([
                'bookings.*',
                'packages.date as package_date',
                'packages.package_name as package_name',
            ])
            ->paginate(25);

        // pass BOTH user and bookings into the profile view
        return view('profile', compact('user', 'upcoming','past'));
    }


    public function showUpdateForm($id)
    {
        if (Gate::denies('access-user')) {
            abort(403, 'Only users can access this page.');
        }
        $user = User::findOrFail($id);
        return view('account.updateForm', compact('user'));
    }

    public function update(Request $request, $id)
    {

        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'password' => 'nullable|string|min:8'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profile updated successfully');
    }
}
