# Developer Guide: Module-Specific Development

## Quick Reference Guide for Adding Features

### Adding a New Cabarroguis Feature

#### Step 1: Create the Controller
```php
// File: app/Http/Controllers/Cabarroguis/YourNewController.php
namespace App\Http\Controllers\Cabarroguis;

use App\Http\Controllers\Controller;
use App\Models\Cabarroguis\YourModel;

class YourNewController extends Controller
{
    // Your methods
}
```

#### Step 2: Create the Model (if needed)
```php
// File: app/Models/Cabarroguis/YourModel.php
namespace App\Models\Cabarroguis;

use Illuminate\Database\Eloquent\Model;

class YourModel extends Model
{
    // Your model definition
}
```

#### Step 3: Create Migration (if needed)
```bash
# Place this file in database/migrations/cabarroguis/
php artisan make:migration create_your_table --table=your_table
# Then move to database/migrations/cabarroguis/ folder
```

#### Step 4: Add Route
```php
// In routes/web.php - Cabarroguis section
Route::prefix('cab')->name('cab.')->group(function () {
    Route::get('/your-route', [YourNewController::class, 'index'])->name('your-route');
});
```

#### Step 5: Update Import if Needed
```php
// Add to routes/web.php if not already imported
use App\Http\Controllers\Cabarroguis\YourNewController;
```

---

### Adding a New Maddela Feature

#### Step 1: Create the Controller
```php
// File: app/Http/Controllers/Maddela/YourNewController.php
namespace App\Http\Controllers\Maddela;

use App\Http\Controllers\Controller;
use App\Models\Maddela\YourModel;

class YourNewController extends Controller
{
    // Your methods
}
```

#### Step 2: Create the Model (if needed)
```php
// File: app/Models/Maddela/YourModel.php
namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Model;

class YourModel extends Model
{
    // Your model definition
}
```

#### Step 3: Create Migration (if needed)
```bash
# Place this file in database/migrations/maddela/
php artisan make:migration create_your_table --table=maddela_your_table
# Then move to database/migrations/maddela/ folder
```

#### Step 4: Add Route
```php
// In routes/web.php - Maddela section
Route::prefix('maddela')->name('maddela.')->group(function () {
    Route::get('/your-route', [YourNewController::class, 'index'])->name('your-route');
});
```

#### Step 5: Update Import if Needed
```php
// Add to routes/web.php if not already imported
use App\Http\Controllers\Maddela\YourNewController;
```

---

### Adding a Shared Feature (Both Modules)

If a feature is needed by both modules, create generic versions:

#### Controllers
```php
// File: app/Http/Controllers/YourSharedController.php
namespace App\Http\Controllers;

class YourSharedController extends Controller
{
    // Shared logic
}
```

#### Models
```php
// File: app/Models/YourSharedModel.php
namespace App\Models;

class YourSharedModel extends Model
{
    // Shared definition
}
```

#### Routes
```php
// Both modules can use the same controller
Route::prefix('cab')->name('cab.')->group(function () {
    Route::get('/shared-route', [YourSharedController::class, 'method'])->name('shared');
});

Route::prefix('maddela')->name('maddela.')->group(function () {
    Route::get('/shared-route', [YourSharedController::class, 'method'])->name('shared');
});
```

---

## Common Patterns

### Pattern 1: Module-Specific Model with Shared Controller
```php
// Controller handles both module versions
public function index($module = 'cab')
{
    if ($module === 'maddela') {
        $items = \App\Models\Maddela\Item::all();
    } else {
        $items = \App\Models\Cabarroguis\Item::all();
    }
    return view('shared.index', compact('items'));
}
```

### Pattern 2: Module-Specific Controller with Shared Model
```php
// Cabarroguis version
namespace App\Http\Controllers\Cabarroguis;

class ItemController extends Controller
{
    public function index()
    {
        $items = \App\Models\SharedItem::where('module', 'cabarroguis')->get();
        return view('cab.items.index', compact('items'));
    }
}

// Maddela version
namespace App\Http\Controllers\Maddela;

class ItemController extends Controller
{
    public function index()
    {
        $items = \App\Models\SharedItem::where('module', 'maddela')->get();
        return view('maddela.items.index', compact('items'));
    }
}
```

---

## Troubleshooting

### Issue: Model not found
**Solution:** Check the namespace in your controller import
```php
// ✓ Correct for Cabarroguis
use App\Models\Cabarroguis\YourModel;

// ✗ Incorrect - won't find model in new location
use App\Models\YourModel; // Only works for root models
```

### Issue: Class not found for controller
**Solution:** Verify the import in routes/web.php
```php
// ✓ Correct
use App\Http\Controllers\Cabarroguis\YourController;

// ✗ Incorrect
use App\Http\Controllers\YourController; // Legacy location
```

### Issue: Route not working
**Solution:** Check route prefix and controller method
```php
// Route: /cab/your-route should point to Cabarroguis controller
// Route: /maddela/your-route should point to Maddela controller
```

### Issue: Migration not running
**Solution:** Check file location and naming
```
✓ database/migrations/cabarroguis/2025_12_11_xxx_create_cab_table.php
✓ database/migrations/maddela/2025_12_11_xxx_create_maddela_table.php
✗ database/migrations/2025_12_11_xxx_create_cab_table.php (wrong for module-specific)
```

---

## File Structure Reference

```
app/
├── Http/
│   └── Controllers/
│       ├── Cabarroguis/          ← NEW: Cabarroguis controllers
│       │   ├── CabController.php
│       │   ├── CabMapTourController.php
│       │   ├── CabFeedbackController.php
│       │   └── CabHomepageVirtualTourController.php
│       ├── Maddela/              ← Maddela controllers (existing)
│       │   ├── MaddelaController.php
│       │   ├── MaddelaVirtualTourController.php (updated)
│       │   ├── MaddelaSuperAdminController.php
│       │   └── MaddelaHomepageVirtualTourController.php
│       ├── SuperAdmin/           ← Global admin controllers
│       ├── Auth/                 ← Authentication controllers
│       ├── VirtualTourController.php (Cabarroguis CRUD)
│       ├── ContactController.php (Shared)
│       └── FeedbackController.php (Shared)
│
└── Models/
    ├── Cabarroguis/             ← NEW: Cabarroguis models
    │   ├── CabVirtualTour.php
    │   ├── CabMapTour.php
    │   └── CabHomepageVirtualTour.php
    ├── Maddela/                 ← Maddela models (existing)
    │   ├── VirtualTour.php (moved)
    │   ├── AdminLog.php
    │   ├── Contact.php
    │   ├── Feedback.php
    │   └── MaddelaHomepageVirtualTour.php
    ├── Feedback.php (Shared)
    ├── Contact.php (Shared)
    └── ... other shared models

database/
└── migrations/
    ├── cabarroguis/             ← NEW: Cabarroguis migrations
    │   ├── 2025_07_01_xxx_create_cab_feedback_table.php
    │   ├── 2025_08_20_xxx_create_cab_map_tours_table.php
    │   └── ... (more cab migrations)
    ├── maddela/                 ← NEW: Maddela migrations
    │   ├── 2025_11_30_xxx_create_maddela_map_tours_table.php
    │   ├── 2025_11_30_xxx_create_maddela_virtual_tours_table.php
    │   └── ... (more maddela migrations)
    └── (root migrations for shared functionality)
```

---

## Code Examples

### Example 1: Create a New Cabarroguis Tour Type

**Controller:**
```php
// app/Http/Controllers/Cabarroguis/TourTypeController.php
namespace App\Http\Controllers\Cabarroguis;

use App\Http\Controllers\Controller;
use App\Models\Cabarroguis\TourType;

class TourTypeController extends Controller
{
    public function store(Request $request)
    {
        TourType::create($request->validated());
        return redirect()->back()->with('success', 'Tour type created');
    }
}
```

**Model:**
```php
// app/Models/Cabarroguis/TourType.php
namespace App\Models\Cabarroguis;

use Illuminate\Database\Eloquent\Model;

class TourType extends Model
{
    protected $fillable = ['name', 'description'];
}
```

**Migration:**
```php
// database/migrations/cabarroguis/2025_12_11_xxx_create_cab_tour_types_table.php
public function up()
{
    Schema::create('cab_tour_types', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description');
        $table->timestamps();
    });
}
```

**Route:**
```php
// routes/web.php - Add to Cabarroguis SuperAdmin section
Route::post('/tour-types', [TourTypeController::class, 'store'])
    ->name('cab.tour-types.store');
```

---

## Testing Your Module Feature

```php
// Test that controller is loadable
php artisan tinker
> new App\Http\Controllers\Cabarroguis\YourController()

// Test that model is loadable
php artisan tinker
> new App\Models\Cabarroguis\YourModel()

// Test that migration exists
php artisan migrate:status

// Run migrations
php artisan migrate
```

---

## Best Practices

1. **Always use proper namespaces** - Don't mix modules
2. **Keep migrations organized** - Module-specific migrations go in module folders
3. **Use consistent naming** - Prefix tables with module identifier (cab_, maddela_)
4. **Document changes** - Update REFACTORING_SUMMARY.md when adding modules
5. **Test thoroughly** - Verify routes load controllers correctly
6. **Use routes** - Never hardcode controller paths in code
7. **Follow PSR-4** - Use proper namespace to folder mapping

---

**Last Updated:** December 11, 2025
**Version:** 1.0
**Status:** Complete and Ready for Development
