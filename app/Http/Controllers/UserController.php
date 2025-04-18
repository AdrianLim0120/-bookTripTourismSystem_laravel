<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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

}
