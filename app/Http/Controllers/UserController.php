<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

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

    function profile()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function showUpdateForm($id)
    {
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
