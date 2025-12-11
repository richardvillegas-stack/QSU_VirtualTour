<?php

namespace App\Http\Controllers\Maddela;

use App\Models\Maddela\MaddelaHomepageVirtualTour;
use App\Models\Maddela\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class MaddelaHomepageVirtualTourController extends Controller
{
    // REMOVED: $this->middleware('auth') from constructor - Allow access for superadmin panel
    
    public function index()
    {
        $tours = MaddelaHomepageVirtualTour::whereNull('deleted_at')->get();
        $feedbackCount = Feedback::maddela()->count();
        return view('superadmin.maddela.homepage-virtual-tours.index', compact('tours', 'feedbackCount'));
    }

    public function create()
    {
        return view('superadmin.maddela.homepage-virtual-tours.create');
    }

    public function store(Request $request)
    {
        // Check if user is admin or superadmin
        if (!Auth::check() || !in_array(Auth::user()->role, ['maddela_admin', 'maddela_superadmin'])) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'kuula_link' => 'required|url',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        MaddelaHomepageVirtualTour::create($request->all());

        Log::info('Maddela homepage virtual tour created', [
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

        Log::info('Maddela homepage virtual tour updated', [
            'admin_id' => Auth::id(),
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

            Log::info('Maddela homepage virtual tour deletion attempted', [
                'admin_id' => Auth::id(),
                'tour_id' => $tour->id,
                'title' => $tour->title
            ]);

            $tour->delete();

            Log::info('Maddela homepage virtual tour deleted successfully', [
                'admin_id' => Auth::id(),
                'tour_id' => $id
            ]);

            return redirect()->route('superadmin.maddela.homepage-virtual-tours.index')
                ->with('success', 'Homepage virtual tour deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Maddela Homepage Virtual Tour Deletion Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error deleting homepage virtual tour.');
        }
    }
}
