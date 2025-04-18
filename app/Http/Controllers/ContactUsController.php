<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Gate;

class ContactUsController extends Controller
{
    public function index()
    {
        if (Gate::denies('access-user')) {
            abort(403, 'Only users can access this page.');
        }
        return view('contactUs');
    }
    public function store(Request $request){


        $validate=$request->validate([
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
        $contactUs->save();
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }


}
