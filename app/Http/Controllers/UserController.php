<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About; // import the model

class UserController extends Controller
{
    public function userDashboard()
    {
        $abouts = About::latest()->get();
        return view('user.UserDashboard', compact('abouts'));
    }
}
