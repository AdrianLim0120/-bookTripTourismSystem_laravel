<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            abort(403, 'Admins are not allowed to access this page.');
        }
        return view('contactUs');
    }
    public function store(Request $request){

        if (!Auth::check()) {
            return redirect()->route('login')->with('noLogin', [
                'type' => 'error',
                'message' => 'Please login to continue this section.'
            ]);
        }

        $data=$request->validate([
            'testimonial' => 'required',
            'problem'=>'required',
            'rating'=>'required',
            'satisfaction'=>'required',
        ]);

        $contactUs= new ContactUs();
        $contactUs->testimonial=$request->input('testimonial');
        $contactUs->problem=$request->input('problem');
        $contactUs->rating=$request->input('rating');
        $contactUs->satisfaction=$request->input('satisfaction');
        $contactUs->user_id=Auth::user()->user_id;
        $contactUs->save();
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }


}
