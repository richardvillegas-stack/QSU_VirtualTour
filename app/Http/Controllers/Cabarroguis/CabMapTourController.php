<?php

namespace App\Http\Controllers\Cabarroguis;

use App\Http\Controllers\Controller;
use App\Models\Cabarroguis\CabMapTour;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CabMapTourController extends Controller
{
    /**
     * Detect whether current route is under superadmin.* or admin.*
     */
    private function routePrefix(): string
    {
        return request()->routeIs('superadmin.*') ? 'superadmin.cab.' : 'admin.';
    }

    /**
     * PUBLIC: Display map tour for users
     */
    public function userIndex()
    {
        $tours = CabMapTour::orderBy('title', 'asc')->get();
        return view('user.CabMapTour', compact('tours'));
    }

    /**
     * ADMIN/SUPERADMIN: List of map tours
     */
    public function index()
    {
        $tours = CabMapTour::orderBy('title', 'asc')->get();
        $feedbackCount = Feedback::count();
        return view('superadmin.cabmaptour.index', compact('tours', 'feedbackCount'));
    }

    /**
     * Show form to create a new map tour
     */
    public function create()
    {
        return view('superadmin.cabmaptour.create');
    }

    /**
     * Store a new map tour
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'kuula_link' => 'required|url|starts_with:https://kuula.co',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ], [
            'title.required' => 'The map tour title is required.',
            'kuula_link.required' => 'The Kuula link is required.',
            'kuula_link.url' => 'Please enter a valid URL.',
            'kuula_link.starts_with' => 'The Kuula link must start with https://kuula.co',
            'image_path.required' => 'The drone shot image is required.',
            'image_path.image' => 'The file must be an image.',
            'image_path.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image_path.max' => 'The image may not be greater than 5MB.',
        ]);

        try {
            $data = [
                'title' => $validated['title'],
                'kuula_link' => $validated['kuula_link'],
            ];

            // Handle image upload
            if ($request->hasFile('image_path')) {
                $image = $request->file('image_path');
                $imageName = 'drone_shot_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // Store in storage/app/public/cab_maptour
                $imagePath = $image->storeAs('cab_maptour', $imageName, 'public');
                $data['image_path'] = $imagePath;
            }

            CabMapTour::create($data);

            return redirect()->route($this->routePrefix().'cabmaptour.index')
                            ->with('success', 'Map tour added successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create map tour: ' . $e->getMessage());

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to add map tour. Please try again.');
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $tour = CabMapTour::findOrFail($id);
        return view('superadmin.cabmaptour.edit', compact('tour'));
    }

    /**
     * Update map tour
     */
    public function update(Request $request, $id)
    {
        $tour = CabMapTour::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'kuula_link' => 'required|url|starts_with:https://kuula.co',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ], [
            'title.required' => 'The map tour title is required.',
            'kuula_link.required' => 'The Kuula link is required.',
            'kuula_link.url' => 'Please enter a valid URL.',
            'kuula_link.starts_with' => 'The Kuula link must start with https://kuula.co',
            'image_path.image' => 'The file must be an image.',
            'image_path.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image_path.max' => 'The image may not be greater than 5MB.',
        ]);

        try {
            $data = [
                'title' => $validated['title'],
                'kuula_link' => $validated['kuula_link'],
            ];

            // Handle image upload if new image is provided
            if ($request->hasFile('image_path')) {
                // Delete old image if exists
                if ($tour->image_path && Storage::disk('public')->exists($tour->image_path)) {
                    Storage::disk('public')->delete($tour->image_path);
                }

                // Store new image
                $image = $request->file('image_path');
                $imageName = 'drone_shot_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('cab_maptour', $imageName, 'public');
                $data['image_path'] = $imagePath;
            }

            $tour->update($data);

            return redirect()->route($this->routePrefix().'cabmaptour.index')
                            ->with('success', 'Map tour updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update map tour: ' . $e->getMessage());
            
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update map tour. Please try again.');
        }
    }

    /**
     * Delete map tour
     */
    public function destroy($id)
    {
        try {
            $tour = CabMapTour::findOrFail($id);

            // Delete associated image if exists
            if ($tour->image_path && Storage::disk('public')->exists($tour->image_path)) {
                Storage::disk('public')->delete($tour->image_path);
            }

            $tour->delete();

            return redirect()->route($this->routePrefix().'cabmaptour.index')
                            ->with('success', 'Map tour deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to delete map tour: ' . $e->getMessage());

            return redirect()->route($this->routePrefix().'cabmaptour.index')
                            ->with('error', 'Failed to delete map tour. Please try again.');
        }
    }

    /**
     * Show individual map tour details
     */
    public function show($id)
    {
        $tour = CabMapTour::findOrFail($id);
        return view('superadmin.cabmaptour.show', compact('tour'));
    }
}
