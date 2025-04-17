<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function showAllUsers()
    {
        // $data = User::all();
        $data = User::paginate(5);
        return view('/admin/userInfo', ['users' => $data]);
    }
}
