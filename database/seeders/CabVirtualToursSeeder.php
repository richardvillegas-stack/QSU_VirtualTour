<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CabHomepageVirtualTour;
use App\Models\VirtualTour;
use Illuminate\Support\Facades\DB;

class CabVirtualToursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Don't truncate if tables might have data
        // Instead, check if they're empty first
        
        // Note: Homepage virtual tours should be created by superadmin through the admin panel
        // No default tours are seeded to ensure full admin control

        // Create sample virtual tours if none exist
        if (DB::table('virtual_tours')->count() == 0) {
            $virtualTours = [
                [
                    'title' => 'Administration Building',
                    'description' => 'The main administrative office of QSU Cabarroguis Campus.',
                    'category' => 'administrative',
                    'kuula_link' => 'https://kuula.co/share/collection/7FQvN?logo=1&info=1&fs=1&vr=0',
                    'sort_order' => 1,
                    'status' => 'active'
                ],
                [
                    'title' => 'College of Engineering',
                    'description' => 'State-of-the-art engineering laboratories and classrooms.',
                    'category' => 'academic',
                    'kuula_link' => 'https://kuula.co/share/collection/7FQvN?logo=1&info=1&fs=1&vr=0',
                    'sort_order' => 2,
                    'status' => 'active'
                ],
                [
                    'title' => 'Library',
                    'description' => 'Modern library with extensive digital and physical resources.',
                    'category' => 'facilities',
                    'kuula_link' => 'https://kuula.co/share/collection/7FQvN?logo=1&info=1&fs=1&vr=0',
                    'sort_order' => 3,
                    'status' => 'active'
                ],
            ];

            foreach ($virtualTours as $tour) {
                VirtualTour::create($tour);
            }
        }

        $this->command->info('Cab Virtual Tours seeded successfully!');
    }
}
