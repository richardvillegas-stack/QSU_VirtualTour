4<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Cabarroguis\CabController;
use App\Http\Controllers\VirtualTourController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Cabarroguis\CabMapTourController;
use App\Http\Controllers\Maddela\MaddelaController;
use App\Http\Controllers\Maddela\MaddelaSuperAdminController;
use App\Http\Controllers\Maddela\MaddelaHomepageVirtualTourController;
use App\Http\Controllers\Maddela\MaddelaVirtualTourController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\Cabarroguis\CabHomepageVirtualTourController;
use App\Http\Controllers\SuperAdmin\FeedbackController as SuperAdminFeedbackController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::view('/', 'UserLandingPage')->name('landing.page');
Route::view('/landing', 'UserLandingPage')->name('landing');

/*
|--------------------------------------------------------------------------
| Direct Access Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/superadmin/login/cabarroguis', [LoginController::class, 'directLoginCabarroguis'])->name('direct.login.cabarroguis');
Route::get('/superadmin/login/maddela', [LoginController::class, 'directLoginMaddela'])->name('direct.login.maddela');

/*
|--------------------------------------------------------------------------
| Public Cabarroguis Routes
|--------------------------------------------------------------------------
*/
Route::prefix('cab')->name('cab.')->group(function () {
    Route::get('/homepage', [CabController::class, 'userDashboard'])->name('homepage');
    Route::get('/dashboard', [CabController::class, 'userDashboard'])->name('dashboard');
    Route::get('/map-tour', [CabMapTourController::class, 'userIndex'])->name('mapTour');
    Route::get('/virtualtour', [CabController::class, 'virtualTour'])->name('virtualtour');
    Route::get('/virtualtour/stream', [CabController::class, 'virtualTourStream'])->name('virtualtour.stream');
    Route::get('/contact', [ContactController::class, 'userIndex'])->name('contact');

    Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

/*
|--------------------------------------------------------------------------
| Public Maddela Routes
|--------------------------------------------------------------------------
*/
Route::prefix('maddela')->name('maddela.')->group(function () {
    Route::get('/landing', [MaddelaController::class, 'landing'])->name('landing');
    Route::get('/dashboard', [MaddelaController::class, 'userDashboard'])->name('dashboard');
    Route::get('/homepage', [MaddelaController::class, 'userDashboard'])->name('homepage');
    Route::get('/virtualtour', [MaddelaController::class, 'virtualTour'])->name('virtualtour');
    Route::get('/map-tour', [MaddelaController::class, 'mapTour'])->name('mapTour');
    Route::get('/contact', [MaddelaController::class, 'contact'])->name('contact');
    Route::get('/about', [MaddelaController::class, 'about'])->name('about');
    Route::get('/feedback', [MaddelaController::class, 'feedback'])->name('feedback');
    Route::post('/feedback/store', [MaddelaController::class, 'store'])->name('feedback.store');
});

/*
|--------------------------------------------------------------------------
| SuperAdmin Routes (Protected)
|--------------------------------------------------------------------------
*/
// We'll protect routes at controller level instead of route level
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard - protected by controller middleware
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // Dashboard Stats API
    Route::get('/dashboard/stats', [SuperAdminController::class, 'getDashboardStats'])->name('dashboard.stats');
    Route::get('/dashboard/feedback-stats', [SuperAdminController::class, 'getFeedbackStats'])->name('dashboard.feedback-stats');

    // Admin Management
    Route::get('/manage-admins', [SuperAdminController::class, 'manageAdmins'])->name('manageAdmins');
    Route::post('/add-admin', [SuperAdminController::class, 'addAdmin'])->name('addAdmin');
    Route::delete('/delete-admin/{id}', [SuperAdminController::class, 'deleteAdmin'])->name('deleteAdmin');

    // Logs Management
    Route::get('/logs', [SuperAdminController::class, 'logs'])->name('logs');
    Route::get('/logs/data', [SuperAdminController::class, 'logsData'])->name('logs.data');
    Route::get('/logs/api', [SuperAdminController::class, 'getAdminLogs'])->name('logs.api');
    Route::delete('/logs/{id}', [SuperAdminController::class, 'deleteLog'])->name('deleteLog');

    // Feedbacks Management
    Route::get('/feedbacks', [SuperAdminFeedbackController::class, 'index'])->name('feedbacks.index');
    Route::delete('/feedbacks/{id}', [SuperAdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');
    Route::post('/feedbacks/{id}/mark-read', [SuperAdminFeedbackController::class, 'markAsRead'])->name('feedbacks.markAsRead');

    // Contacts Management
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('contacts.show');
    Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
    Route::put('/contacts/{id}', [ContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Campus Gallery Management
    Route::get('/campus-gallery', [SuperAdminController::class, 'campusGalleryIndex'])->name('campus-gallery.index');
    Route::get('/campus-gallery/create', [SuperAdminController::class, 'campusGalleryCreate'])->name('campus-gallery.create');
    Route::post('/campus-gallery', [SuperAdminController::class, 'campusGalleryStore'])->name('campus-gallery.store');
    Route::get('/campus-gallery/{id}/edit', [SuperAdminController::class, 'campusGalleryEdit'])->name('campus-gallery.edit');
    Route::put('/campus-gallery/{id}', [SuperAdminController::class, 'campusGalleryUpdate'])->name('campus-gallery.update');
    Route::delete('/campus-gallery/{id}', [SuperAdminController::class, 'campusGalleryDestroy'])->name('campus-gallery.destroy');

    // Cabarroguis Management
    Route::prefix('cab')->name('cab.')->group(function () {
        // Virtual Tours Management
        Route::get('/virtual-tours', [VirtualTourController::class, 'index'])->name('virtual-tours.index');
        Route::get('/virtual-tours/create', [VirtualTourController::class, 'create'])->name('virtual-tours.create');
        Route::post('/virtual-tours', [VirtualTourController::class, 'store'])->name('virtual-tours.store');
        Route::get('/virtual-tours/{id}/edit', [VirtualTourController::class, 'edit'])->name('virtual-tours.edit');
        Route::put('/virtual-tours/{id}', [VirtualTourController::class, 'update'])->name('virtual-tours.update');
        Route::delete('/virtual-tours/{id}', [VirtualTourController::class, 'destroy'])->name('virtual-tours.destroy');
        Route::get('/virtual-tours/{id}', [VirtualTourController::class, 'show'])->name('virtual-tours.show');
        Route::patch('/virtual-tours/{id}/toggle-status', [VirtualTourController::class, 'toggleStatus'])->name('virtual-tours.toggle-status');
        Route::post('/virtual-tours/update-sort-order', [VirtualTourController::class, 'updateSortOrder'])->name('virtual-tours.update-sort-order');

        // Map Tour Management
        Route::get('/cabmaptour', [CabMapTourController::class, 'index'])->name('cabmaptour.index');
        Route::get('/cabmaptour/create', [CabMapTourController::class, 'create'])->name('cabmaptour.create');
        Route::post('/cabmaptour', [CabMapTourController::class, 'store'])->name('cabmaptour.store');
        Route::get('/cabmaptour/{id}/edit', [CabMapTourController::class, 'edit'])->name('cabmaptour.edit');
        Route::put('/cabmaptour/{id}', [CabMapTourController::class, 'update'])->name('cabmaptour.update');
        Route::delete('/cabmaptour/{id}', [CabMapTourController::class, 'destroy'])->name('cabmaptour.destroy');
        Route::get('/cabmaptour/{id}', [CabMapTourController::class, 'show'])->name('cabmaptour.show');

        // Homepage Virtual Tour Management
        Route::get('/homepage-virtual-tours', [CabHomepageVirtualTourController::class, 'index'])->name('homepage-virtual-tours.index');
        Route::get('/homepage-virtual-tours/create', [CabHomepageVirtualTourController::class, 'create'])->name('homepage-virtual-tours.create');
        Route::post('/homepage-virtual-tours', [CabHomepageVirtualTourController::class, 'store'])->name('homepage-virtual-tours.store');
        Route::get('/homepage-virtual-tours/{id}', [CabHomepageVirtualTourController::class, 'show'])->name('homepage-virtual-tours.show');
        Route::get('/homepage-virtual-tours/{id}/edit', [CabHomepageVirtualTourController::class, 'edit'])->name('homepage-virtual-tours.edit');
        Route::put('/homepage-virtual-tours/{id}', [CabHomepageVirtualTourController::class, 'update'])->name('homepage-virtual-tours.update');
        Route::delete('/homepage-virtual-tours/{id}', [CabHomepageVirtualTourController::class, 'destroy'])->name('homepage-virtual-tours.destroy');
    });

    // Maddela Campus Management (No authentication required)
    Route::prefix('maddela')->name('maddela.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [MaddelaSuperAdminController::class, 'dashboard'])->name('dashboard');

        // Dashboard Stats API
        Route::get('/dashboard/stats', [MaddelaSuperAdminController::class, 'getDashboardStats'])->name('dashboard.stats');
        Route::get('/dashboard/feedback-stats', [MaddelaSuperAdminController::class, 'getFeedbackStats'])->name('dashboard.feedback-stats');

        // Admin Management
        Route::get('/manage-admins', [MaddelaSuperAdminController::class, 'manageAdmins'])->name('manageAdmins');
        Route::post('/add-admin', [MaddelaSuperAdminController::class, 'addAdmin'])->name('addAdmin');
        Route::delete('/delete-admin/{id}', [MaddelaSuperAdminController::class, 'deleteAdmin'])->name('deleteAdmin');

        // Logs Management
        Route::get('/logs', [MaddelaSuperAdminController::class, 'logs'])->name('logs');
        Route::get('/logs/api', [MaddelaSuperAdminController::class, 'getAdminLogs'])->name('logs.api');
        Route::delete('/logs/{id}', [MaddelaSuperAdminController::class, 'deleteLog'])->name('deleteLog');

        // Feedbacks Management
        Route::get('/feedbacks', [MaddelaSuperAdminController::class, 'feedbacks'])->name('feedbacks.index');
        Route::delete('/feedbacks/{id}', [MaddelaSuperAdminController::class, 'deleteFeedback'])->name('feedbacks.destroy');
        Route::post('/feedbacks/{id}/mark-read', [MaddelaSuperAdminController::class, 'markFeedbackAsRead'])->name('feedbacks.markAsRead');

        // Contacts Management
        Route::get('/contacts', [MaddelaSuperAdminController::class, 'contacts'])->name('contacts.index');
        Route::post('/contacts', [MaddelaSuperAdminController::class, 'createContact'])->name('contacts.store');
        Route::put('/contacts/{id}', [MaddelaSuperAdminController::class, 'updateContact'])->name('contacts.update');
        Route::delete('/contacts/{id}', [MaddelaSuperAdminController::class, 'deleteContact'])->name('contacts.destroy');

        // Campus Gallery Management
        Route::get('/campus-gallery', [MaddelaSuperAdminController::class, 'campusGalleryIndex'])->name('campus-gallery.index');
        Route::get('/campus-gallery/create', [MaddelaSuperAdminController::class, 'campusGalleryCreate'])->name('campus-gallery.create');
        Route::post('/campus-gallery', [MaddelaSuperAdminController::class, 'campusGalleryStore'])->name('campus-gallery.store');
        Route::get('/campus-gallery/{id}/edit', [MaddelaSuperAdminController::class, 'campusGalleryEdit'])->name('campus-gallery.edit');
        Route::put('/campus-gallery/{id}', [MaddelaSuperAdminController::class, 'campusGalleryUpdate'])->name('campus-gallery.update');
        Route::delete('/campus-gallery/{id}', [MaddelaSuperAdminController::class, 'campusGalleryDestroy'])->name('campus-gallery.destroy');

        // Virtual Tours Management
        Route::get('/virtual-tours', [MaddelaVirtualTourController::class, 'index'])->name('virtual-tours.index');
        Route::get('/virtual-tours/create', [MaddelaVirtualTourController::class, 'create'])->name('virtual-tours.create');
        Route::post('/virtual-tours', [MaddelaVirtualTourController::class, 'store'])->name('virtual-tours.store');
        Route::get('/virtual-tours/{id}', [MaddelaVirtualTourController::class, 'show'])->name('virtual-tours.show');
        Route::get('/virtual-tours/{id}/edit', [MaddelaVirtualTourController::class, 'edit'])->name('virtual-tours.edit');
        Route::put('/virtual-tours/{id}', [MaddelaVirtualTourController::class, 'update'])->name('virtual-tours.update');
        Route::delete('/virtual-tours/{id}', [MaddelaVirtualTourController::class, 'destroy'])->name('virtual-tours.destroy');
        Route::patch('/virtual-tours/{id}/toggle-status', [MaddelaVirtualTourController::class, 'toggleStatus'])->name('virtual-tours.toggle-status');
        Route::post('/virtual-tours/update-sort-order', [MaddelaVirtualTourController::class, 'updateSortOrder'])->name('virtual-tours.update-sort-order');

        // Map Tour Management
        Route::get('/maptour', [MaddelaSuperAdminController::class, 'mapTour'])->name('maptour.index');
        Route::get('/maptour/create', [MaddelaSuperAdminController::class, 'mapTourCreate'])->name('maptour.create');
        Route::post('/maptour', [MaddelaSuperAdminController::class, 'mapTourStore'])->name('maptour.store');
        Route::get('/maptour/{id}/edit', [MaddelaSuperAdminController::class, 'mapTourEdit'])->name('maptour.edit');
        Route::put('/maptour/{id}', [MaddelaSuperAdminController::class, 'mapTourUpdate'])->name('maptour.update');
        Route::delete('/maptour/{id}', [MaddelaSuperAdminController::class, 'mapTourDestroy'])->name('maptour.destroy');
        Route::patch('/maptour/{id}/toggle-status', [MaddelaSuperAdminController::class, 'mapTourToggleStatus'])->name('maptour.toggle-status');

        // Homepage Virtual Tour (Navigate Tour) Management
        Route::get('/homepage-virtual-tours', [MaddelaHomepageVirtualTourController::class, 'index'])->name('homepage-virtual-tours.index');
        Route::get('/homepage-virtual-tours/create', [MaddelaHomepageVirtualTourController::class, 'create'])->name('homepage-virtual-tours.create');
        Route::post('/homepage-virtual-tours', [MaddelaHomepageVirtualTourController::class, 'store'])->name('homepage-virtual-tours.store');
        Route::get('/homepage-virtual-tours/{id}', [MaddelaHomepageVirtualTourController::class, 'show'])->name('homepage-virtual-tours.show');
        Route::get('/homepage-virtual-tours/{id}/edit', [MaddelaHomepageVirtualTourController::class, 'edit'])->name('homepage-virtual-tours.edit');
        Route::put('/homepage-virtual-tours/{id}', [MaddelaHomepageVirtualTourController::class, 'update'])->name('homepage-virtual-tours.update');
        Route::delete('/homepage-virtual-tours/{id}', [MaddelaHomepageVirtualTourController::class, 'destroy'])->name('homepage-virtual-tours.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes for Virtual Tours (Public Access)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/virtual-tours', [VirtualTourController::class, 'apiIndex'])->name('virtual-tours.index');
    Route::get('/virtual-tours/stream', [VirtualTourController::class, 'virtualToursStream'])->name('virtual-tours.stream');
    Route::get('/virtual-tours/category/{category}', [VirtualTourController::class, 'getByCategory'])->name('virtual-tours.by-category');
    Route::get('/virtual-tours/search', [VirtualTourController::class, 'search'])->name('virtual-tours.search');
    Route::get('/feedback-stats', [SuperAdminController::class, 'getFeedbackStats'])->name('feedback-stats');
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('landing.page');
});