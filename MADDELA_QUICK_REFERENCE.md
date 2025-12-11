# Maddela Superadmin Panel - Quick Reference Guide

## 🚀 Getting Started

### Access Points
- **Admin Dashboard:** `/superadmin/maddela/dashboard`
- **Public User Dashboard:** `/maddela/dashboard`
- **Navigation:** Use sidebar menu under "Maddela Campus"

---

## 📋 Module Quick Links

| Module | URL | Controller Method | Route Name |
|--------|-----|------------------|-----------|
| **Dashboard** | `/superadmin/maddela/dashboard` | MaddelaSuperAdminController@dashboard | `superadmin.maddela.dashboard` |
| **Navigate Tour** | `/superadmin/maddela/homepage-virtual-tours` | MaddelaHomepageVirtualTourController@index | `superadmin.maddela.homepage-virtual-tours.index` |
| **Virtual Tours** | `/superadmin/maddela/virtual-tours` | MaddelaVirtualTourController@index | `superadmin.maddela.virtual-tours.index` |
| **Map Tours** | `/superadmin/maddela/maptour` | MaddelaSuperAdminController@mapTour | `superadmin.maddela.maptour.index` |
| **Contacts** | `/superadmin/maddela/contacts` | MaddelaSuperAdminController@contacts | `superadmin.maddela.contacts.index` |
| **Feedbacks** | `/superadmin/maddela/feedbacks` | MaddelaSuperAdminController@feedbacks | `superadmin.maddela.feedbacks.index` |
| **Campus Gallery** | `/superadmin/maddela/campus-gallery` | MaddelaSuperAdminController@campusGalleryIndex | `superadmin.maddela.campus-gallery.index` |
| **Activity Logs** | `/superadmin/maddela/logs` | MaddelaSuperAdminController@logs | `superadmin.maddela.logs` |
| **Manage Admins** | `/superadmin/maddela/manage-admins` | MaddelaSuperAdminController@manageAdmins | `superadmin.maddela.manageAdmins` |

---

## 🎯 Module Operations

### Navigate Tour (Featured Virtual Tours)
```
✅ List Featured Tours:        GET /superadmin/maddela/homepage-virtual-tours
✅ Create New Tour:            GET /superadmin/maddela/homepage-virtual-tours/create
✅ Store Tour:                 POST /superadmin/maddela/homepage-virtual-tours
✅ Edit Tour:                  GET /superadmin/maddela/homepage-virtual-tours/{id}/edit
✅ Update Tour:                PUT /superadmin/maddela/homepage-virtual-tours/{id}
✅ Delete Tour:                DELETE /superadmin/maddela/homepage-virtual-tours/{id}
✅ Show Tour Details:          GET /superadmin/maddela/homepage-virtual-tours/{id}

Fields Required:
- Title (string, max 255)
- Kuula Link (URL)
- Description (string)
- Is Active (boolean)

User Display:
- Featured Tours section on MaddelaDashboard
- Responsive grid layout
- Iframe preview integration
```

### Virtual Tours
```
✅ List Tours:                 GET /superadmin/maddela/virtual-tours
✅ Create Tour:                GET /superadmin/maddela/virtual-tours/create
✅ Store Tour:                 POST /superadmin/maddela/virtual-tours
✅ Edit Tour:                  GET /superadmin/maddela/virtual-tours/{id}/edit
✅ Update Tour:                PUT /superadmin/maddela/virtual-tours/{id}
✅ Delete Tour:                DELETE /superadmin/maddela/virtual-tours/{id}
✅ Toggle Status:              PATCH /superadmin/maddela/virtual-tours/{id}/toggle-status

Features:
- Tour categories
- Status toggle (active/inactive)
- Sort order management
- Real-time statistics
```

### Map Tours
```
✅ List Tours:                 GET /superadmin/maddela/maptour
✅ Create Tour:                GET /superadmin/maddela/maptour/create
✅ Store Tour:                 POST /superadmin/maddela/maptour
✅ Edit Tour:                  GET /superadmin/maddela/maptour/{id}/edit
✅ Update Tour:                PUT /superadmin/maddela/maptour/{id}
✅ Delete Tour:                DELETE /superadmin/maddela/maptour/{id}
✅ Toggle Status:              PATCH /superadmin/maddela/maptour/{id}/toggle-status

Image Upload:
- Drag-drop support
- Max size: 2MB
- Formats: JPEG, PNG, JPG, GIF
- Stored in: public/images/campus-gallery/
```

### Contacts
```
✅ List Contacts:              GET /superadmin/maddela/contacts
✅ Create Contact (Modal):     POST /superadmin/maddela/contacts
✅ Update Contact (Modal):     PUT /superadmin/maddela/contacts/{id}
✅ Delete Contact:             DELETE /superadmin/maddela/contacts/{id}

Fields:
- Name (string, required)
- Position (string, optional)
- Phone (string, required)
- Email (string, required)
- Facebook Page (URL, optional)
```

### Feedbacks
```
✅ List Feedbacks:             GET /superadmin/maddela/feedbacks
✅ Delete Feedback:            DELETE /superadmin/maddela/feedbacks/{id}
✅ Mark as Read:               POST /superadmin/maddela/feedbacks/{id}/mark-read

Fields Displayed:
- Name
- Email
- Rating (1-5 stars)
- Subject
- Message
- Department/Office
- Status (Read/Unread)
- Created Date
```

### Campus Gallery
```
✅ List Gallery:               GET /superadmin/maddela/campus-gallery
✅ Create Image:               GET /superadmin/maddela/campus-gallery/create
✅ Store Image:                POST /superadmin/maddela/campus-gallery
✅ Edit Image:                 GET /superadmin/maddela/campus-gallery/{id}/edit
✅ Update Image:               PUT /superadmin/maddela/campus-gallery/{id}
✅ Delete Image:               DELETE /superadmin/maddela/campus-gallery/{id}

Image Storage:
- Upload location: public/images/campus-gallery/
- Supported formats: JPEG, PNG, JPG, GIF
- Max size: 2MB
```

### Activity Logs
```
✅ View Logs:                  GET /superadmin/maddela/logs
✅ Get Log Data (API):         GET /superadmin/maddela/logs/api
✅ Delete Log:                 DELETE /superadmin/maddela/logs/{id}

Logged Actions:
- Login/Logout
- Create/Update/Delete operations
- Status changes
- File uploads
```

### Admin Management
```
✅ List Admins:                GET /superadmin/maddela/manage-admins
✅ Add Admin:                  POST /superadmin/maddela/add-admin
✅ Delete Admin:               DELETE /superadmin/maddela/delete-admin/{id}

Roles Supported:
- maddela_admin
- maddela_superadmin
```

---

## 📁 File Locations

### Controllers
```
app/Http/Controllers/Maddela/
├── MaddelaSuperAdminController.php (923 lines)
├── MaddelaHomepageVirtualTourController.php (118 lines)
└── MaddelaController.php (user dashboard)
```

### Models
```
app/Models/Maddela/
├── MaddelaHomepageVirtualTour.php
├── Feedback.php
├── Contact.php
├── CampusGallery.php
├── AdminLog.php
└── User.php
```

### Views
```
resources/views/
├── superadmin/maddela/ (Admin views)
│   ├── dashboard.blade.php
│   ├── contacts.blade.php
│   ├── feedbacks.blade.php
│   ├── MaddelaLogs.blade.php
│   ├── Maddela_manage-admins.blade.php
│   ├── homepage-virtual-tours/ (Navigate Tour)
│   ├── virtual-tours/ (Virtual Tours)
│   ├── maptour/ (Map Tours)
│   └── campus-gallery/ (Gallery)
└── user/Maddela/ (User views)
    ├── MaddelaDashboard.blade.php (Featured Tours)
    └── [other user views]
```

### Assets
```
public/
├── css/Maddela/
│   ├── superadmin_maddela.css
│   ├── SuperAdminMaddelaNavigateTour.css
│   ├── MaddelaDashboard.css
│   └── [other CSS files]
├── js/Maddela/
│   ├── superadmin_maddela.js
│   ├── MaddelaLogs.js
│   ├── MaddelaDashboard.js
│   └── [other JS files]
└── images/
    └── campus-gallery/ (Uploaded images)
```

### Database
```
database/migrations/
├── *create_maddela_map_tours_table
├── *create_maddela_virtual_tours_table
├── *create_maddela_feedbacks_table
├── *create_maddela_admin_logs_table
├── *create_maddela_campus_gallery_table
└── *create_maddela_homepage_virtual_tours_table

Tables Created:
- maddela_admin_logs
- maddela_campus_gallery
- maddela_feedbacks
- maddela_homepage_virtual_tours
- maddela_map_tours
- maddela_virtual_tours
```

---

## 🔑 Key Database Tables

### maddela_homepage_virtual_tours
```
Columns:
- id (Primary Key)
- kuula_link (URL to Kuula tour)
- title (Featured tour name)
- description (Tour details)
- is_active (Boolean status)
- deleted_at (Soft delete)
- created_at, updated_at (Timestamps)
```

### maddela_map_tours
```
Columns:
- id (Primary Key)
- title
- description
- map_link
- preview_image (file path)
- sort_order
- is_active
- created_at, updated_at
```

### maddela_virtual_tours
```
Columns:
- id (Primary Key)
- title
- kuula_link
- category
- description
- preview_image
- is_active
- sort_order
- created_at, updated_at
```

### maddela_feedbacks
```
Columns:
- id (Primary Key)
- name
- email
- rating (1-5)
- subject
- message
- department_or_office
- is_read (Boolean)
- created_at, updated_at
```

### maddela_contacts
```
Columns:
- id (Primary Key)
- name
- position
- phone
- gmail (email)
- fb_page (Facebook URL)
- campus ('Maddela')
- created_at, updated_at
```

### maddela_admin_logs
```
Columns:
- id (Primary Key)
- user_id
- action
- details
- ip_address
- user_agent
- created_at
```

---

## 🧪 Testing Commands

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suite
```bash
php artisan test --filter MaddelaTest
```

### Database
```bash
# Reset database and run migrations
php artisan migrate:fresh

# Run specific migration
php artisan migrate:refresh --path=database/migrations/2025_12_10_000100_create_maddela_homepage_virtual_tours_table.php

# Check migration status
php artisan migrate:status
```

### Cache
```bash
# Clear all caches
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🐛 Common Issues & Solutions

### Issue: Routes returning 404
**Solution:** 
```bash
php artisan route:cache
php artisan cache:clear
```

### Issue: CSRF token mismatch
**Solution:** Verify `@csrf` is included in all POST/PUT/DELETE forms

### Issue: Images not uploading
**Solution:**
```bash
chmod -R 755 public/images/
# Create directory if missing
mkdir -p public/images/campus-gallery
```

### Issue: Database migrations fail
**Solution:**
```bash
php artisan migrate:reset
php artisan migrate
```

### Issue: CSS/JS not loading
**Solution:**
```bash
php artisan cache:clear
# Hard refresh browser: Ctrl+Shift+R (Windows) or Cmd+Shift+R (Mac)
```

---

## 📊 Real-Time Features

### Dashboard Statistics (Auto-Updating)
- Total Users
- Total Feedbacks
- Pending Issues
- Feedback Breakdown (Good/Average/Poor)
- Recent Activity Logs

### API Endpoints for Statistics
```
GET /superadmin/maddela/dashboard/stats
GET /superadmin/maddela/dashboard/feedback-stats
GET /superadmin/maddela/logs/api
```

---

## 🔐 Security Features

### Authentication
- Login required for all admin routes
- Role-based access control (maddela_admin, maddela_superadmin)
- Session management with timeouts

### Data Protection
- CSRF token validation on all forms
- Input validation and sanitization
- Soft deletes for data preservation
- Activity logging for audit trails

### File Security
- File type validation
- File size limits
- Secure file storage paths
- Automatic file cleanup on delete

---

## 📱 Responsive Design

### Breakpoints
- **Mobile:** < 640px
- **Tablet:** 640px - 1024px
- **Desktop:** > 1024px

### Features
- Flexbox layouts
- Mobile-first CSS
- Touch-friendly buttons (min 48px)
- Responsive navigation
- Optimized for all screen sizes

---

## 💡 Tips & Best Practices

1. **Always verify migrations** before deploying to production
2. **Test CRUD operations** for each module after updates
3. **Check activity logs** for suspicious actions
4. **Backup database** regularly
5. **Monitor error logs** in `storage/logs/laravel.log`
6. **Use meaningful titles** for tours and galleries for SEO
7. **Test on mobile devices** to ensure responsive design
8. **Keep images optimized** for web performance

---

## 📞 Support Resources

1. **Error Logs:** `storage/logs/laravel.log`
2. **Database:** Check `maddela_*` tables for data integrity
3. **Views:** Check console for JavaScript errors
4. **Routes:** Run `php artisan route:list | grep maddela`
5. **Migrations:** Run `php artisan migrate:status`

---

**Last Updated:** December 11, 2025  
**Version:** 1.0  
**Status:** Production Ready ✅
