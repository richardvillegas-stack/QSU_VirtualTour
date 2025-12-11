<?php

namespace App\Http\Controllers\Cabarroguis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;

class CabFeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'department_or_office' => 'required',
            'message' => 'required',
            'rating' => 'required|integer|min:0|max:5',
        ]);

        Feedback::create($validated);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
