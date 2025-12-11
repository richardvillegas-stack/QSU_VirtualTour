<?php

namespace App\Http\Controllers;

use App\Models\MaddelaHomepageVirtualTour;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class MaddelaHomepageVirtualTourController extends Controller
{
    // REMOVED: $this->middleware('auth') from constructor

    public function index()
    {
        $tours = MaddelaHomepageVirtualTour::whereNull('deleted_at')->get();
        $feedbackCount = Feedback::count();
        return view('superadmin.maddela.homepage-virtual-tours.index', compact('tours', 'feedbackCount'));
    }

    public function create()
    {
        return view('superadmin.maddela.homepage-virtual-tours.create');
    }

    public function store(Request $request)
    {
        // Check if user is admin or superadmin
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin', 'maddela_superadmin'])) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'kuula_link' => 'required|url',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        MaddelaHomepageVirtualTour::create($request->all());

        Log::info('Homepage virtual tour created', [
            'admin_id' => auth()->id(),
            'title' => $request->title
        ]);

        return redirect()->route('superadmin.maddela.homepage-virtual-tours.index')
            ->with('success', 'Homepage virtual tour created successfully.');
    }

    public function show($id)
    {
        $tour = MaddelaHomepageVirtualTour::findOrFail($id);
        return view('superadmin.maddela.homepage-virtual-tours.show', compact('tour'));
    }

    public function edit($id)
    {
        $tour = MaddelaHomepageVirtualTour::findOrFail($id);
        return view('superadmin.maddela.homepage-virtual-tours.edit', compact('tour'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'kuula_link' => 'required|url',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        $tour = MaddelaHomepageVirtualTour::findOrFail($id);
        $tour->update($request->all());

        Log::info('Homepage virtual tour updated', [
            'admin_id' => 1, // System admin ID
            'tour_id' => $tour->id,
            'title' => $request->title
        ]);

        return redirect()->route('superadmin.maddela.homepage-virtual-tours.index')
            ->with('success', 'Homepage virtual tour updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $tour = MaddelaHomepageVirtualTour::findOrFail($id);

            Log::info('Homepage virtual tour deletion attempted', [
                'admin_id' => 1, // System admin ID
                'tour_id' => $tour->id,
                'title' => $tour->title
            ]);

            $tour->delete();

            Log::info('Homepage virtual tour deleted successfully', [
                'admin_id' => 1, // System admin ID
                'tour_id' => $tour->id
            ]);

            return redirect()->route('superadmin.maddela.homepage-virtual-tours.index')
                ->with('success', 'Homepage virtual tour deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete homepage virtual tour', [
                'admin_id' => 1, // System admin ID
                'tour_id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('superadmin.maddela.homepage-virtual-tours.index')
                ->with('error', 'Failed to delete the tour. Please try again.');
        }
    }
}
