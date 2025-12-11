<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the feedback for SuperAdmin.
     */
    public function index()
    {
        $feedbacks = Feedback::orderBy('created_at', 'desc')->paginate(10);
        return view('superadmin.feedback.index', compact('feedbacks'));
    }

    /**
     * Show the form for creating a new feedback.
     */
    public function create()
    {
        return view('user.CabFeedback');
    }

    /**
     * Store a newly created feedback in storage.
     */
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
            Feedback::create($validated);
            return redirect()->back()->with('success', 'Thank you for your feedback! We appreciate your input.');
        } catch (\Exception $e) {
            Log::error('Error storing feedback: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to submit feedback. Please try again.')->withInput();
        }
    }

    /**
     * Display the specified feedback.
     */
    public function show($id)
    {
        try {
            $feedback = Feedback::findOrFail($id);
            return view('superadmin.feedback.show', compact('feedback'));
        } catch (\Exception $e) {
            Log::error('Error fetching feedback: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Feedback not found.');
        }
    }

    /**
     * Remove the specified feedback from storage.
     */
    public function destroy($id)
    {
        try {
            $feedback = Feedback::findOrFail($id);
            $feedback->delete();
            
            return redirect()->back()->with('success', 'Feedback deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting feedback: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete feedback.');
        }
    }

    /**
     * Mark feedback as read - COMPLETELY FIXED
     */
    public function markAsRead($id)
    {
        try {
            $feedback = Feedback::findOrFail($id);
            $feedback->update([
                'is_read' => true,
                'read_at' => now()
            ]);

            // Check if it's an AJAX request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Feedback marked as read successfully.'
                ]);
            }

            return redirect()->back()->with('success', 'Feedback marked as read successfully.');
        } catch (\Exception $e) {
            Log::error('Error marking feedback as read: ' . $e->getMessage());
            
            // Check if it's an AJAX request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to mark feedback as read.'
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to mark feedback as read.');
        }
    }

    /**
     * API: Get feedbacks for real-time dashboard
     */
    public function apiIndex()
    {
        try {
            $feedbacks = Feedback::orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($feedback) {
                    return [
                        'id' => $feedback->id,
                        'name' => $feedback->name,
                        'email' => $feedback->email,
                        'rating' => $feedback->rating,
                        'subject' => $feedback->subject,
                        'message' => $feedback->message,
                        'is_read' => $feedback->is_read,
                        'created_at' => $feedback->created_at->diffForHumans(),
                    ];
                });

            return response()->json($feedbacks);
        } catch (\Exception $e) {
            Log::error('Error fetching feedbacks API: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    /**
     * API: Get feedback statistics
     */
    public function apiStats()
    {
        try {
            $total = Feedback::count();
            $unread = Feedback::where('is_read', false)->count();
            $averageRating = Feedback::avg('rating');
            $positive = Feedback::where('rating', '>=', 4)->count();
            $negative = Feedback::where('rating', '<=', 2)->count();

            return response()->json([
                'total' => $total,
                'unread' => $unread,
                'average_rating' => round($averageRating, 1),
                'positive' => $positive,
                'negative' => $negative,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching feedback stats: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    /**
     * API: Get single feedback
     */
    public function apiShow($id)
    {
        try {
            $feedback = Feedback::findOrFail($id);
            return response()->json([
                'id' => $feedback->id,
                'name' => $feedback->name,
                'email' => $feedback->email,
                'rating' => $feedback->rating,
                'subject' => $feedback->subject,
                'message' => $feedback->message,
                'is_read' => $feedback->is_read,
                'created_at' => $feedback->created_at->format('M d, Y h:i A'),
                'read_at' => $feedback->read_at ? $feedback->read_at->format('M d, Y h:i A') : null,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching feedback: ' . $e->getMessage());
            return response()->json(['error' => 'Feedback not found'], 404);
        }
    }
}