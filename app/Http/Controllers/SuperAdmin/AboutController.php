<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    // Display all About entries
    public function index()
    {
        $abouts = About::where('campus', 'cabarroguis')->latest()->get();
        return view('superadmin.about.index', compact('abouts'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.about.create');
    }

    // Store new About entry
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            $path = $request->file('image')->store('abouts', 'public');

            About::create([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $path,
                'campus' => 'cabarroguis'
            ]);

            return redirect()->route('superadmin.cab.about.index')
                ->with('success', 'About entry created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating about entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Show edit form
    public function edit($id)
    {
        $about = About::where('campus', 'cabarroguis')->findOrFail($id);
        return view('superadmin.about.edit', compact('about'));
    }

    // Update About entry
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            $about = About::where('campus', 'cabarroguis')->findOrFail($id);

            if ($request->hasFile('image')) {
                // Delete old image
                if ($about->image && Storage::disk('public')->exists($about->image)) {
                    Storage::disk('public')->delete($about->image);
                }
                $about->image = $request->file('image')->store('abouts', 'public');
            }

            $about->title = $request->title;
            $about->description = $request->description;
            $about->save();

            return redirect()->route('superadmin.cab.about.index')
                ->with('success', 'About entry updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating about entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Delete About entry
    public function destroy($id)
    {
        try {
            $about = About::where('campus', 'cabarroguis')->findOrFail($id);

            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
            }

            $about->delete();

            return redirect()->route('superadmin.cab.about.index')
                ->with('success', 'About entry deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting about entry: ' . $e->getMessage());
        }
    }
}