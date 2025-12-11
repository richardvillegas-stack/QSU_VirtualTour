<?php

namespace App\Http\Controllers\Maddela;

use App\Http\Controllers\Controller;
use App\Models\Maddela\Feedback;
use App\Models\Maddela\MaddelaHomepageVirtualTour;
use App\Models\CampusGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class MaddelaController extends Controller
{
    public function landing()
    {
        return view('user.Maddela.MaddelaLandingPage');
    }

    public function mapTour()
    {
        $tours = \App\Models\CabMapTourMaddela::maddela()->active()->orderBy('sort_order', 'asc')->get();
        return view('user.Maddela.MaddelaMapTour', compact('tours'));
    }

    public function userDashboard()
    {
        try {
            // Check if the feedback table exists
            if (Schema::hasTable('cab_feedbacks')) {
                $goodCount = Feedback::maddela()->where('rating', '>=', 4)->count();
                $averageCount = Feedback::maddela()->where('rating', '=', 3)->count();
                $poorCount = Feedback::maddela()->where('rating', '<=', 2)->count();
            } else {
                // Default values if table doesn't exist
                $goodCount = 0;
                $averageCount = 0;
                $poorCount = 0;
            }

            $contact = \App\Models\Maddela\Contact::maddela()->first();
            if (!$contact) {
                $contact = (object) [
                    'phone' => '0912 345 6789',
                    'gmail' => 'qsu.maddela@gmail.com',
                    'fb_page' => 'https://facebook.com/QSUMaddelaPage'
                ];
            }

            if (Schema::hasTable('campus_gallery')) {
                $abouts = CampusGallery::maddela()->get();
            } else {
                $abouts = collect(); // Empty collection if table doesn't exist
            }

            // Get Homepage Virtual Tours (Navigate Tour)
            if (Schema::hasTable('maddela_homepage_virtual_tours')) {
                $homepageVirtualTours = MaddelaHomepageVirtualTour::active()->get();
            } else {
                $homepageVirtualTours = collect();
            }

            return view('user.Maddela.MaddelaDashboard', compact('goodCount','averageCount','poorCount','contact','abouts','homepageVirtualTours'));

        } catch (\Exception $e) {
            // Fallback values in case of any error
            $goodCount = 0;
            $averageCount = 0;
            $poorCount = 0;
            $contact = \App\Models\Maddela\Contact::maddela()->first();
            if (!$contact) {
                $contact = (object) [
                    'phone' => '0912 345 6789',
                    'gmail' => 'qsu.maddela@gmail.com',
                    'fb_page' => 'https://facebook.com/QSUMaddelaPage'
                ];
            }
            if (Schema::hasTable('campus_gallery')) {
                $abouts = CampusGallery::maddela()->get();
            } else {
                $abouts = collect(); // Empty collection if table doesn't exist
            }

            $homepageVirtualTours = collect();

            return view('user.Maddela.MaddelaDashboard', compact('goodCount','averageCount','poorCount','contact','abouts','homepageVirtualTours'));
        }
    }

    public function virtualTour()
    {
        $tours = \App\Models\VirtualTourMaddela::maddela()->active()
                           ->orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        return view('user.Maddela.MaddelaVirtualTour', compact('tours'));
    }

    public function feedback()
    {
        $contact = \App\Models\Maddela\Contact::maddela()->first();
        if (!$contact) {
            $contact = (object) [
                'phone' => '0912 345 6789',
                'gmail' => 'qsu.maddela@gmail.com',
                'fb_page' => 'https://facebook.com/QSUMaddelaPage'
            ];
        }
        return view('user.Maddela.MaddelaFeedback', compact('contact'));
    }

    public function contact()
    {
        $contacts = \App\Models\Maddela\Contact::maddela()->get();
        return view('user.Maddela.MaddelaContact', compact('contacts'));
    }

    public function about()
    {
        return view('user.Maddela.MaddelaAbout');
    }

    public function store(Request $request)
    {
        // FIXED VALIDATION RULES WITH CUSTOM MESSAGES
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rating' => 'required|integer|between:1,5',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'department_or_office' => 'required|string|max:255'
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'rating.required' => 'Please select a rating.',
            'rating.between' => 'Rating must be between 1 and 5.',
            'subject.required' => 'Please enter a subject for your feedback.',
            'message.required' => 'Please enter your feedback message.',
            'department_or_office.required' => 'Please select your department or office.',
        ]);

        try {
            \App\Models\Maddela\Feedback::create($validated);
            return redirect()->back()->with('success', 'Thank you for your feedback! We appreciate your input.');
        } catch (\Exception $e) {
            Log::error('Error storing feedback: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to submit feedback. Please try again.')->withInput();
        }
    }
}
