# Maddela Implementation - Route Configuration Reference

## Route Structure Overview

```
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::prefix('cabarroguis')->name('cabarroguis.')->group(function () {
        // Cabarroguis routes: superadmin.cabarroguis.*
    });
    
    Route::prefix('maddela')->name('maddela.')->group(function () {
        // Maddela routes: superadmin.maddela.*
    });
});
```

---

## Maddela Route Names (Complete List)

### **Dashboard Routes**
- `superadmin.maddela.dashboard` - GET /superadmin/maddela/dashboard
- `superadmin.maddela.dashboard.stats` - GET /superadmin/maddela/dashboard/stats (API)
- `superadmin.maddela.dashboard.feedback-stats` - GET /superadmin/maddela/dashboard/feedback-stats (API)

### **Admin Management Routes**
- `superadmin.maddela.manageAdmins` - GET /superadmin/maddela/manage-admins
- `superadmin.maddela.addAdmin` - POST /superadmin/maddela/add-admin
- `superadmin.maddela.deleteAdmin` - DELETE /superadmin/maddela/delete-admin/{id}

### **Logs Management Routes**
- `superadmin.maddela.logs` - GET /superadmin/maddela/logs
- `superadmin.maddela.logs.api` - GET /superadmin/maddela/logs/api (API)
- `superadmin.maddela.deleteLog` - DELETE /superadmin/maddela/logs/{id}

### **Feedbacks Management Routes**
- `superadmin.maddela.feedbacks.index` - GET /superadmin/maddela/feedbacks
- `superadmin.maddela.feedbacks.destroy` - DELETE /superadmin/maddela/feedbacks/{id}
- `superadmin.maddela.feedbacks.markAsRead` - POST /superadmin/maddela/feedbacks/{id}/mark-read

### **Contacts Management Routes**
- `superadmin.maddela.contacts.index` - GET /superadmin/maddela/contacts
- `superadmin.maddela.contacts.store` - POST /superadmin/maddela/contacts
- `superadmin.maddela.contacts.update` - PUT /superadmin/maddela/contacts/{id}
- `superadmin.maddela.contacts.destroy` - DELETE /superadmin/maddela/contacts/{id}

### **Campus Gallery Routes**
- `superadmin.maddela.campus-gallery.index` - GET /superadmin/maddela/campus-gallery
- `superadmin.maddela.campus-gallery.create` - GET /superadmin/maddela/campus-gallery/create
- `superadmin.maddela.campus-gallery.store` - POST /superadmin/maddela/campus-gallery
- `superadmin.maddela.campus-gallery.edit` - GET /superadmin/maddela/campus-gallery/{id}/edit
- `superadmin.maddela.campus-gallery.update` - PUT /superadmin/maddela/campus-gallery/{id}
- `superadmin.maddela.campus-gallery.destroy` - DELETE /superadmin/maddela/campus-gallery/{id}

### **Virtual Tours Routes**
- `superadmin.maddela.virtual-tours.index` - GET /superadmin/maddela/virtual-tours
- `superadmin.maddela.virtual-tours.create` - GET /superadmin/maddela/virtual-tours/create
- `superadmin.maddela.virtual-tours.store` - POST /superadmin/maddela/virtual-tours
- `superadmin.maddela.virtual-tours.show` - GET /superadmin/maddela/virtual-tours/{id}
- `superadmin.maddela.virtual-tours.edit` - GET /superadmin/maddela/virtual-tours/{id}/edit
- `superadmin.maddela.virtual-tours.update` - PUT /superadmin/maddela/virtual-tours/{id}
- `superadmin.maddela.virtual-tours.destroy` - DELETE /superadmin/maddela/virtual-tours/{id}
- `superadmin.maddela.virtual-tours.toggle-status` - PATCH /superadmin/maddela/virtual-tours/{id}/toggle-status
- `superadmin.maddela.virtual-tours.update-sort-order` - POST /superadmin/maddela/virtual-tours/update-sort-order

### **Map Tour Routes**
- `superadmin.maddela.maptour.index` - GET /superadmin/maddela/maptour
- `superadmin.maddela.maptour.create` - GET /superadmin/maddela/maptour/create
- `superadmin.maddela.maptour.store` - POST /superadmin/maddela/maptour
- `superadmin.maddela.maptour.edit` - GET /superadmin/maddela/maptour/{id}/edit
- `superadmin.maddela.maptour.update` - PUT /superadmin/maddela/maptour/{id}
- `superadmin.maddela.maptour.destroy` - DELETE /superadmin/maddela/maptour/{id}
- `superadmin.maddela.maptour.toggle-status` - PATCH /superadmin/maddela/maptour/{id}/toggle-status

### **Homepage Virtual Tours (Navigate Tour) Routes**
- `superadmin.maddela.homepage-virtual-tours.index` - GET /superadmin/maddela/homepage-virtual-tours
- `superadmin.maddela.homepage-virtual-tours.create` - GET /superadmin/maddela/homepage-virtual-tours/create
- `superadmin.maddela.homepage-virtual-tours.store` - POST /superadmin/maddela/homepage-virtual-tours
- `superadmin.maddela.homepage-virtual-tours.show` - GET /superadmin/maddela/homepage-virtual-tours/{id}
- `superadmin.maddela.homepage-virtual-tours.edit` - GET /superadmin/maddela/homepage-virtual-tours/{id}/edit
- `superadmin.maddela.homepage-virtual-tours.update` - PUT /superadmin/maddela/homepage-virtual-tours/{id}
- `superadmin.maddela.homepage-virtual-tours.destroy` - DELETE /superadmin/maddela/homepage-virtual-tours/{id}

---

## Blade Template Usage Examples

### **Simple Route**
```blade
<a href="{{ route('superadmin.maddela.dashboard') }}">Dashboard</a>
```

### **Route with Parameters**
```blade
<a href="{{ route('superadmin.maddela.maptour.edit', $tour->id) }}">Edit</a>
```

### **Multiple Parameters**
```blade
<!-- If route requires multiple parameters -->
{{ route('some.route', [$id1, $id2]) }}
```

### **POST Request Form**
```blade
<form action="{{ route('superadmin.maddela.contacts.store') }}" method="POST">
    @csrf
    <!-- form fields -->
</form>
```

### **PUT/DELETE Request Form**
```blade
<form action="{{ route('superadmin.maddela.maptour.destroy', $tour->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
```

---

## Route Naming Convention Rules

1. **Base Prefix**: `superadmin`
2. **Campus Name**: `maddela` (or `cabarroguis`)
3. **Resource**: `contacts`, `virtual-tours`, `maptour`, etc.
4. **Action**: `index`, `store`, `update`, `destroy`, `toggle-status`, etc.

**Format**: `superadmin.{campus}.{resource}.{action}`

**Example**: `superadmin.maddela.maptour.destroy`

---

## Breaking Convention - What NOT to Do

❌ **WRONG**: `route('maddela.superadmin.contacts.index')`
- Inverted campus and superadmin order

❌ **WRONG**: `route('superadmin.contacts.index')`
- Missing campus identifier

❌ **WRONG**: `route('maddela.contacts.index')`
- Incomplete hierarchy

✅ **CORRECT**: `route('superadmin.maddela.contacts.index')`

---

## Verifying Routes in Code

### **In Views** (all verified ✅)
- superadmin/maddela/contacts.blade.php
- superadmin/maddela/maptour/index.blade.php
- superadmin/maddela/maptour/create.blade.php
- superadmin/maddela/homepage-virtual-tours/*
- All other maddela views

### **In Controllers** (all verified ✅)
- MaddelaSuperAdminController.php (verified - all redirects use correct routes)
- MaddelaHomepageVirtualTourController.php (verified - all redirects use correct routes)

### **In Layout** (verified ✅)
- resources/views/layouts/superadmin.blade.php
- All sidebar navigation uses correct route names
- All menu items properly linked

---

## Testing Route Resolution

To verify routes work correctly in your application:

```bash
# List all routes
php artisan route:list | grep maddela

# Show specific route
php artisan route:show superadmin.maddela.dashboard

# Test route generation
php artisan tinker
> route('superadmin.maddela.contacts.index')
=> "http://localhost:8000/superadmin/maddela/contacts"
```

---

## Database Consistency Notes

- All Maddela database tables use `maddela_` prefix
- Soft deletes implemented on all data tables
- No data conflicts with Cabarroguis implementation
- Admin logs track all actions with complete audit trail

---

## Performance Considerations

1. Route caching enabled in production:
   ```bash
   php artisan route:cache
   ```

2. Lazy loading of routes (nested groups)
3. No N+1 query problems with proper eager loading
4. Indexed foreign keys on all relations

---

## Troubleshooting Guide

### **Route Not Found Error**
1. Check spelling of route name
2. Verify campus name: `maddela` (not `madela` or `maddella`)
3. Ensure `superadmin.` prefix is included
4. Verify action name matches route definition

### **Parameter Mismatch Error**
1. Route expects parameter? Check route definition
2. Passing correct ID/parameter type?
3. Route requires multiple parameters? Check order

### **Method Not Allowed Error**
1. Wrong HTTP method? Check route verb (GET, POST, PUT, DELETE, PATCH)
2. Missing @method() in form for PUT/DELETE?
3. Missing @csrf token?

---

## Route Files Reference

**Location**: `routes/web.php`

**Sections**:
- Lines 1-20: Imports and setup
- Lines 21-68: Public routes
- Lines 70-150: Superadmin Cabarroguis routes
- Lines 150-225: **Superadmin Maddela routes** ✅

---

## Last Verification Date

✅ **Route Configuration Verified**: 2025-01-01
✅ **All Views Using Correct Routes**: 2025-01-01
✅ **All Controllers Redirecting Correctly**: 2025-01-01
✅ **No Conflicts with Cabarroguis**: 2025-01-01

