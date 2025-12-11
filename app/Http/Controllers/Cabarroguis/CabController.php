<?php
namespace App\Http\Controllers\Cabarroguis;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\CampusGallery;
use App\Models\Cabarroguis\CabHomepageVirtualTour;
use App\Models\VirtualTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CabController extends Controller
{
    public function landing()
    {
        return view('user.CabLandingPage');
    }

    public function mapTour()
    {
        return view('user.CabMapTour');
    }

    public function userDashboard()
    {
        try {
            // Check if the feedback table exists
            $goodCount = 0;
            $averageCount = 0;
            $poorCount = 0;
            
            if (Schema::hasTable('cab_feedbacks')) {
                $goodCount = Feedback::where('rating', '>=', 4)->count();
                $averageCount = Feedback::where('rating', '=', 3)->count();
                $poorCount = Feedback::where('rating', '<=', 2)->count();
            }

            $contact = (object) [
                'phone' => '0912 345 6789',
                'gmail' => 'qsu.cabarroguis@gmail.com',
                'fb_page' => 'https://facebook.com/QSUPage'
            ];

            $abouts = collect();
            if (Schema::hasTable('campus_gallery')) {
                $abouts = CampusGallery::all();
            }

            // Get homepage virtual tour
            $homepageTour = null;
            if (Schema::hasTable('cab_homepage_virtual_tours')) {
                $homepageTour = CabHomepageVirtualTour::active()
                    ->whereNull('deleted_at')
                    ->first();
            }

            return view('user.CabHomepage', compact('goodCount', 'averageCount', 'poorCount', 'contact', 'abouts', 'homepageTour'));
        } catch (\Exception $e) {
            // Fallback values in case of any error
            $goodCount = 0;
            $averageCount = 0;
            $poorCount = 0;
            
            $abouts = collect();
            if (Schema::hasTable('campus_gallery')) {
                $abouts = CampusGallery::all();
            }

            $homepageTour = null;
            if (Schema::hasTable('cab_homepage_virtual_tours')) {
                $homepageTour = CabHomepageVirtualTour::active()
                    ->whereNull('deleted_at')
                    ->first();
            }

            return view('user.CabHomepage', compact('goodCount', 'averageCount', 'poorCount', 'contact', 'abouts', 'homepageTour'));
        }
    }

    public function virtualTour()
    {
        try {
            $tours = collect();
            if (Schema::hasTable('virtual_tours')) {
                $tours = VirtualTour::active()
                    ->whereNull('deleted_at')
                    ->orderBy('sort_order')
                    ->get()
                    ->map(function ($tour) {
                        // Map category values to display names
                        $tour->category_name = match($tour->category) {
                            'academic' => 'Academic Building',
                            'administrative' => 'Administrative Office',
                            'facilities' => 'Campus Facility',
                            default => ucfirst($tour->category)
                        };
                        return $tour;
                    });
            }
            
            return view('user.CabVirtualTour', compact('tours'));
        } catch (\Exception $e) {
            // Return empty tours collection on error
            $tours = collect();
            return view('user.CabVirtualTour', compact('tours'));
        }
    }

    /**
     * Server-Sent Events stream for virtual tours updates
     */
    public function virtualTourStream()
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
                        echo "data: update\n\n";
                        // flush buffers
                        @ob_flush();
                        @flush();
                    }
                } catch (\Throwable $e) {
                    // ignore and continue
                }

                // sleep for a short interval
                usleep(500000); // 0.5s
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);
    }
}
