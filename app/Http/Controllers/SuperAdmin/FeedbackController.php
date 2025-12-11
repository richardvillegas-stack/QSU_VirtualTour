<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Display a listing of feedbacks
     */
    public function index()
    {
        $feedbacks = Feedback::latest()->paginate(20);
        $feedbackCount = Feedback::count();

        return view('superadmin.feedback.index', compact('feedbacks', 'feedbackCount'));
    }

    /**
     * Mark feedback as read
     */
    public function markAsRead($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['is_read' => true]);

        return response()->json(['message' => 'Feedback marked as read']);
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
            return redirect()->back()->with('error', 'Failed to delete feedback.');
        }
    }
}
