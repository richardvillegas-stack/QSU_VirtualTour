<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminLog;
use App\Models\Feedback;
use App\Models\CampusGallery;
use App\Models\VirtualTour;
use App\Models\CabHomepageVirtualTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        try {
            // Get user stats
            $userStats = [
                'total' => User::count(),
                'increase' => '12%',
            ];

            // Get tour stats
            $tourStats = [
                'total' => 1500,
                'increase' => '8%',
            ];

            // Get feedback stats
            $feedbackStats = [
                'total' => Feedback::count(),
                'increase' => '5%',
                'good' => Feedback::where('rating', '>=', 4)->count(),
                'average' => Feedback::where('rating', '=', 3)->count(),
                'poor' => Feedback::where('rating', '<=', 2)->count(),
            ];

            // Calculate percentages
            $totalFeedbacks = $feedbackStats['total'];
            if ($totalFeedbacks > 0) {
                $feedbackStats['good_percent'] = round(($feedbackStats['good'] / $totalFeedbacks) * 100) . '%';
                $feedbackStats['average_percent'] = round(($feedbackStats['average'] / $totalFeedbacks) * 100) . '%';
                $feedbackStats['poor_percent'] = round(($feedbackStats['poor'] / $totalFeedbacks) * 100) . '%';
            } else {
                $feedbackStats['good_percent'] = '0%';
                $feedbackStats['average_percent'] = '0%';
                $feedbackStats['poor_percent'] = '0%';
            }

            // Get issue stats
            $issueStats = [
                'total' => 3,
                'decrease' => '25%',
            ];

            // Get recent logs
            $logs = AdminLog::latest()->take(10)->get();

            $feedbackCount = Feedback::count();

            return view('superadmin.dashboard', compact(
                'userStats',
                'tourStats',
                'feedbackStats',
                'issueStats',
                'logs',
                'feedbackCount'
            ));
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());

            // Return default values on error
            return view('superadmin.dashboard', [
                'userStats' => ['total' => 0, 'increase' => '0%'],
                'tourStats' => ['total' => 0, 'increase' => '0%'],
                'feedbackStats' => [
                    'total' => 0,
                    'increase' => '0%',
                    'good' => 0,
                    'average' => 0,
                    'poor' => 0,
                    'good_percent' => '0%',
                    'average_percent' => '0%',
                    'poor_percent' => '0%'
                ],
                'issueStats' => ['total' => 0, 'decrease' => '0%'],
                'logs' => collect(),
                'feedbackCount' => 0
            ]);
        }
    }

    public function getDashboardStats()
    {
        try {
            $stats = [
                'users' => User::count(),
                'tours' => VirtualTour::count() + CabHomepageVirtualTour::count(),
                'feedbacks' => Feedback::count(),
                'issues' => 3, // This could be calculated based on system issues
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Error fetching dashboard stats: ' . $e->getMessage());
            return response()->json([
                'users' => 0,
                'tours' => 0,
                'feedbacks' => 0,
                'issues' => 0
            ], 500);
        }
    }

    public function getFeedbackStats()
    {
        $total = Feedback::count();
        $good = Feedback::where('rating', '>=', 4)->count();
        $average = Feedback::where('rating', '=', 3)->count();
        $poor = Feedback::where('rating', '<=', 2)->count();

        return response()->json([
            'success' => true,
            'total' => $total,
            'good' => $good,
            'average' => $average,
            'poor' => $poor,
            'good_percent' => $total > 0 ? round(($good / $total) * 100) . '%' : '0%',
            'average_percent' => $total > 0 ? round(($average / $total) * 100) . '%' : '0%',
            'poor_percent' => $total > 0 ? round(($poor / $total) * 100) . '%' : '0%',
            'increase' => '5%'
        ]);
    }

    public function manageAdmins()
    {
        $admins = User::whereIn('role', ['admin', 'superadmin'])->get();
        $feedbackCount = Feedback::count();
        return view('superadmin.manage-admins', compact('admins', 'feedbackCount'));
    }

    public function addAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,superadmin',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password; // Will be hashed by User model
        $user->role = $request->role;
        $user->email_verified_at = now();
        $user->save();

        Log::info('Admin user created', [
            'admin_id' => $user->id, // Use the new admin's ID
            'new_admin_id' => $user->id,
            'email' => $user->email
        ]);

        return redirect()->route('superadmin.manageAdmins')
            ->with('success', 'Admin added successfully.');
    }

    public function deleteAdmin($id)
    {
        $admin = User::findOrFail($id);

        // Prevent deleting the default admin (ID 1)
        if ($admin->id === 1) {
            return redirect()->route('superadmin.manageAdmins')
                ->with('error', 'You cannot delete the default admin account.');
        }

        $admin->delete();

        Log::info('Admin user deleted', [
            'admin_id' => 1, // System admin ID
            'deleted_admin_id' => $id
        ]);

        return redirect()->route('superadmin.manageAdmins')
            ->with('success', 'Admin deleted successfully.');
    }

    public function logs()
    {
        $logs = AdminLog::latest()->paginate(50);
        return view('superadmin.logs', compact('logs'));
    }

    public function logsData()
    {
        $logs = AdminLog::latest()->take(100)->get();
        return response()->json($logs);
    }

    public function getAdminLogs()
    {
        $logs = AdminLog::latest()->take(50)->get();
        return response()->json($logs);
    }

    public function deleteLog($id)
    {
        $log = AdminLog::findOrFail($id);
        $log->delete();

        Log::info('Admin log deleted', [
            'admin_id' => 1, // Default admin ID since auth is removed
            'log_id' => $id
        ]);

        return redirect()->route('superadmin.logs')
            ->with('success', 'Log deleted successfully.');
    }

    public function campusGalleryIndex()
    {
        $galleries = CampusGallery::all();
        $feedbackCount = Feedback::count();
        return view('superadmin.campus-gallery.index', compact('galleries', 'feedbackCount'));
    }

    public function campusGalleryCreate()
    {
        $feedbackCount = Feedback::count();
        return view('superadmin.campus-gallery.create', compact('feedbackCount'));
    }

    public function campusGalleryStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campus-gallery', 'public');
        }

        CampusGallery::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath ?? null,
        ]);

        Log::info('Campus gallery created', [
            'admin_id' => 1, // Default admin ID since auth is removed
            'title' => $request->title
        ]);

        return redirect()->route('superadmin.campus-gallery.index')
            ->with('success', 'Campus gallery created successfully.');
    }

    public function campusGalleryEdit($id)
    {
        $gallery = CampusGallery::findOrFail($id);
        $feedbackCount = Feedback::count();
        return view('superadmin.campus-gallery.edit', compact('gallery', 'feedbackCount'));
    }

    public function campusGalleryUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gallery = CampusGallery::findOrFail($id);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campus-gallery', 'public');
            $gallery->image = $imagePath;
        }

        $gallery->title = $request->title;
        $gallery->description = $request->description;
        $gallery->save();

        Log::info('Campus gallery updated', [
            'admin_id' => 1, // Default admin ID since auth is removed
            'gallery_id' => $gallery->id,
            'title' => $request->title
        ]);

        return redirect()->route('superadmin.campus-gallery.index')
            ->with('success', 'Campus gallery updated successfully.');
    }

    public function campusGalleryDestroy($id)
    {
        $gallery = CampusGallery::findOrFail($id);
        $gallery->delete();

        Log::info('Campus gallery deleted', [
            'admin_id' => 1, // Default admin ID since auth is removed
            'gallery_id' => $gallery->id
        ]);

        return redirect()->route('superadmin.campus-gallery.index')
            ->with('success', 'Campus gallery deleted successfully.');
    }


}
