<x-user-header />
<h1>Hi, {{ Auth::user()->name }}!</h1>
<h1>Hi, {{ Auth::user()->user_id }}!</h1>
<p>Welcome to your profile</p>
@php

    dd(auth()->user()->is_admin);
@endphp