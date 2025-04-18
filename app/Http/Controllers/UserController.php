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

        // $data = User::all();
        $data = User::paginate(5);
        return view('/admin/userInfo', ['users' => $data]);
    }
}
