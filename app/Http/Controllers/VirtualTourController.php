<?php

namespace App\Http\Controllers;

use App\Models\Cabarroguis\CabVirtualTour as VirtualTour;
use App\Events\VirtualTourUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

class VirtualTourController extends Controller
{
    /**
     * Detect whether current route is under superadmin.* or admin.*
     */
    private function routePrefix(): string
    {
        return request()->routeIs('superadmin.*') ? 'superadmin.cab.' : 'admin.';
    }

    /**
     * PUBLIC: Display virtual tour for users (Cab Virtual Tour page)
     */
    public function userIndex()
    {
        $tours = VirtualTour::active()
                           ->orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        return view('user.CabVirtualTour', compact('tours'));
    }

    /**
     * PUBLIC: Display virtual tour for Maddela users
     */
    public function maddelaUserIndex()
    {
        $tours = \App\Models\VirtualTourMaddela::maddela()->active()
                           ->orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        return view('user.Maddela.MaddelaVirtualTour', compact('tours'));
    }

    /**
     * ADMIN/SUPERADMIN: List of virtual tours
     */
    public function index()
    {
        $tours = VirtualTour::orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        $categoryCounts = [
            'academic' => $tours->where('category', 'academic')->count(),
            'administrative' => $tours->where('category', 'administrative')->count(),
            'facilities' => $tours->where('category', 'facilities')->count(),
            'total' => $tours->count(),
        ];

        return view('virtualtour.index', compact('tours', 'categoryCounts'));
    }

    /**
     * Show form to create a new tour
     */
    public function create()
    {
        $categories = [
            'academic' => 'Academic Departments',
            'administrative' => 'Administrative Offices',
            'facilities' => 'Campus Facilities'
        ];

        return view('virtualtour.create', compact('categories'));
    }

    /**
     * Store a new tour
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'category' => 'required|in:academic,administrative,facilities',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'kuula_link' => 'required|url|regex:/^https?:\/\/(www\.)?kuula\.co/i',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            // Handle image upload
            $imageName = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/virtual-tours'), $imageName);
            }

            VirtualTour::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'image' => $imageName,
                'kuula_link' => $request->kuula_link,
                'sort_order' => $request->sort_order ?? 0,
                'is_active' => (bool)$request->is_active,
            ]);

            // Broadcast update event
            try {
                $tour = VirtualTour::latest('id')->first();
                VirtualTourUpdated::dispatch($tour, 'created');
            } catch (\Exception $e) {
                Log::warning('Failed to broadcast VirtualTourUpdated event: ' . $e->getMessage());
            }

            // bump version to notify listeners
            try {
                Storage::disk('local')->put('virtual_tours_version', now()->timestamp);
            } catch (\Exception $e) {
                Log::warning('Failed to bump virtual_tours_version: ' . $e->getMessage());
            }

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('success', 'Virtual tour added successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create virtual tour: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add virtual tour. Please try again.');
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $tour = VirtualTour::findOrFail($id);
        $categories = [
            'academic' => 'Academic Departments',
            'administrative' => 'Administrative Offices',
            'facilities' => 'Campus Facilities'
        ];

        return view('virtualtour.edit', compact('tour', 'categories'));
    }

    /**
     * Update tour
     */
    public function update(Request $request, $id)
    {
        $tour = VirtualTour::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'category' => 'required|in:academic,administrative,facilities',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'kuula_link' => 'required|url|regex:/^https?:\/\/(www\.)?kuula\.co/i',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($tour->image && file_exists(public_path('images/virtual-tours/' . $tour->image))) {
                    unlink(public_path('images/virtual-tours/' . $tour->image));
                }

                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/virtual-tours'), $imageName);
                $tour->image = $imageName;
            }

            $tour->update([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'kuula_link' => $request->kuula_link,
                'sort_order' => $request->sort_order ?? $tour->sort_order,
                'is_active' => (bool)$request->is_active,
            ]);

            // Broadcast update event
            try {
                VirtualTourUpdated::dispatch($tour, 'updated');
            } catch (\Exception $e) {
                Log::warning('Failed to broadcast VirtualTourUpdated event: ' . $e->getMessage());
            }

            // bump version to notify listeners
            try {
                Storage::disk('local')->put('virtual_tours_version', now()->timestamp);
            } catch (\Exception $e) {
                Log::warning('Failed to bump virtual_tours_version: ' . $e->getMessage());
            }

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('success', 'Virtual tour updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update virtual tour: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update virtual tour. Please try again.');
        }
    }

    /**
     * Delete tour
     */
    public function destroy($id)
    {
        try {
            $tour = VirtualTour::findOrFail($id);

            // Delete image if exists
            if ($tour->image && file_exists(public_path('images/virtual-tours/' . $tour->image))) {
                unlink(public_path('images/virtual-tours/' . $tour->image));
            }

            $tour->delete();

            // Broadcast delete event
            try {
                VirtualTourUpdated::dispatch($tour, 'deleted');
            } catch (\Exception $e) {
                Log::warning('Failed to broadcast VirtualTourUpdated event: ' . $e->getMessage());
            }

            // bump version to notify listeners
            try {
                Storage::disk('local')->put('virtual_tours_version', now()->timestamp);
            } catch (\Exception $e) {
                Log::warning('Failed to bump virtual_tours_version: ' . $e->getMessage());
            }

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('success', 'Virtual tour deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to delete virtual tour: ' . $e->getMessage());

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('error', 'Failed to delete virtual tour. Please try again.');
        }
    }

    /**
     * Toggle tour status (active/inactive)
     */
    public function toggleStatus($id)
    {
        try {
            $tour = VirtualTour::findOrFail($id);
            $newState = $tour->is_active ? false : true;
            $tour->update(['is_active' => $newState]);

            $status = $newState ? 'activated' : 'deactivated';

            // Broadcast toggle event
            try {
                VirtualTourUpdated::dispatch($tour, 'toggled');
            } catch (\Exception $e) {
                Log::warning('Failed to broadcast VirtualTourUpdated event: ' . $e->getMessage());
            }

            // bump version to notify listeners
            try {
                Storage::disk('local')->put('virtual_tours_version', now()->timestamp);
            } catch (\Exception $e) {
                Log::warning('Failed to bump virtual_tours_version: ' . $e->getMessage());
            }

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('success', "Virtual tour {$status} successfully!");

        } catch (\Exception $e) {
            Log::error('Failed to toggle virtual tour status: ' . $e->getMessage());

            return redirect()->route($this->routePrefix().'virtual-tours.index')
                ->with('error', 'Failed to toggle virtual tour status. Please try again.');
        }
    }

    /**
     * Update sort order
     */
    public function updateSortOrder(Request $request)
    {
        try {
            $orderData = $request->input('order', []);

            foreach ($orderData as $index => $id) {
                VirtualTour::where('id', $id)->update(['sort_order' => $index]);
            }

            return response()->json(['success' => true, 'message' => 'Sort order updated successfully!']);

        } catch (\Exception $e) {
            Log::error('Failed to update sort order: ' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Failed to update sort order.'], 500);
        }
    }

    /**
     * Get tours by category (API)
     */
    public function getByCategory($category)
    {
        $tours = VirtualTour::where('category', $category)
                           ->active()
                           ->orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        return response()->json($tours);
    }

    /**
     * Search tours (API)
     */
    public function search(Request $request)
    {
        $query = $request->input('q', '');

        $tours = VirtualTour::active()
                           ->where(function($q) use ($query) {
                               $q->where('title', 'like', "%{$query}%")
                                 ->orWhere('description', 'like', "%{$query}%");
                           })
                           ->orderBy('sort_order', 'asc')
                           ->orderBy('title', 'asc')
                           ->get();

        return response()->json($tours);
    }

    /**
     * API: Return active virtual tours as JSON for public consumption
     */
    public function apiIndex()
    {
        $tours = collect();
        try {
            if (Schema::hasTable('virtual_tours')) {
                $tours = VirtualTour::active()
                    ->whereNull('deleted_at')
                    ->orderBy('sort_order')
                    ->orderBy('title')
                    ->get()
                    ->map(function ($tour) {
                        $tour->category_name = match($tour->category) {
                            'academic' => 'Academic Building',
                            'administrative' => 'Administrative Office',
                            'facilities' => 'Campus Facility',
                            default => ucfirst($tour->category)
                        };
                        return $tour;
                    });
            }
        } catch (\Exception $e) {
            Log::warning('Failed to fetch API virtual tours: ' . $e->getMessage());
        }

        return response()->json($tours);
    }

    /**
     * API: Server-Sent Events stream for virtual tours updates (broadcasts)
     */
    public function virtualToursStream()
    {
        $lastModified = 0;

        return response()->stream(function () use (&$lastModified) {
            // Keep the connection open and poll the version file
            while (true) {
                try {
                    $path = storage_path('app/virtual_tours_version');
                    $mtime = file_exists($path) ? filemtime($path) : 0;
                    if ($mtime > $lastModified) {
                        $lastModified = $mtime;
                        // Fetch latest tours and send as JSON broadcast
                        $tours = VirtualTour::active()
                            ->whereNull('deleted_at')
                            ->orderBy('sort_order')
                            ->orderBy('title')
                            ->get();
                        
                        $broadcastData = [
                            'event' => 'virtual-tour.updated',
                            'data' => [
                                'timestamp' => now()->timestamp,
                                'tours' => $tours,
                            ]
                        ];
                        
                        echo "data: " . json_encode($broadcastData) . "\n\n";
                        // flush buffers
                        @ob_flush();
                        @flush();
                    }
                } catch (\Throwable $e) {
                    Log::warning('Error in virtualToursStream: ' . $e->getMessage());
                }

                // sleep for a short interval
                usleep(500000); // 0.5s
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}