# Maddela Superadmin Panel - Testing Guide

## Prerequisites
1. Ensure you're logged in as a Maddela superadmin or admin user
2. Navigate to the Maddela Campus section in the superadmin sidebar

---

## 🧪 TESTING CHECKLIST

### 1. **Dashboard**
- [ ] Navigate to Dashboard → Maddela Campus → Dashboard
- [ ] Verify statistics display (users, tours, feedbacks, issues)
- [ ] Check that real-time date/time updates
- [ ] Verify feedback breakdown chart displays
- [ ] Check recent activity logs table loads

### 2. **Navigate Tour (Featured Virtual Tours)**
- [ ] Go to Dashboard → Maddela Campus → Navigate Tour
- [ ] **List View**
  - [ ] Verify all featured tours display in table
  - [ ] Check status badges (Active/Inactive)
  - [ ] Verify tour information displays correctly
- [ ] **Create New Tour**
  - [ ] Click "Add New Tour" button
  - [ ] Fill in: Title, Kuula Link, Description, Is Active checkbox
  - [ ] Click "Create"
  - [ ] Verify success message appears
  - [ ] Verify new tour appears in list
- [ ] **Edit Tour**
  - [ ] Click edit icon on any tour
  - [ ] Modify fields (title, description, etc.)
  - [ ] Click "Update"
  - [ ] Verify changes saved in list
- [ ] **Delete Tour**
  - [ ] Click delete icon
  - [ ] Confirm deletion
  - [ ] Verify tour removed from list
- [ ] **User Dashboard Display**
  - [ ] Login as regular user
  - [ ] Go to Maddela Dashboard
  - [ ] Scroll to "Featured Tours" section
  - [ ] Verify featured tours display with:
    - [ ] Tour preview iframe
    - [ ] Tour title and description
    - [ ] "View Full Tour" link is clickable

### 3. **Map Tours**
- [ ] Go to Dashboard → Maddela Campus → Map Tours
- [ ] **List View**
  - [ ] Verify all map tours display
  - [ ] Check status indicators
- [ ] **Create Map Tour**
  - [ ] Click "Add Map Tour" button
  - [ ] Fill form:
    - [ ] Title (required)
    - [ ] Description (required)
    - [ ] Map Link (required URL)
    - [ ] Upload preview image (with drag-drop)
    - [ ] Set sort order
    - [ ] Toggle Active status
  - [ ] Click "Save"
  - [ ] Verify success message
  - [ ] Verify tour appears in list
- [ ] **Edit Map Tour**
  - [ ] Click edit icon
  - [ ] Modify details
  - [ ] Click "Update"
  - [ ] Verify changes saved
- [ ] **Toggle Status**
  - [ ] Click status toggle for a tour
  - [ ] Verify status changes (Active ↔ Inactive)
  - [ ] Verify log entry created
- [ ] **Delete Map Tour**
  - [ ] Click delete icon
  - [ ] Confirm deletion
  - [ ] Verify tour removed from list
  - [ ] Verify image file deleted from server

### 4. **Contacts Management**
- [ ] Go to Dashboard → Maddela Campus → Contacts
- [ ] **View Contacts**
  - [ ] Verify all contacts display in table
  - [ ] Check columns: Name, Position, Phone, Email, Facebook
- [ ] **Add Contact**
  - [ ] Click "Add Contact" button
  - [ ] Modal dialog should appear
  - [ ] Fill in:
    - [ ] Phone Number (required)
    - [ ] Email (required)
    - [ ] Facebook Page URL (optional)
  - [ ] Click "Save Contact"
  - [ ] Verify modal closes
  - [ ] Verify new contact appears in table
- [ ] **Edit Contact**
  - [ ] Click edit icon on contact
  - [ ] Modal appears with current data
  - [ ] Modify fields
  - [ ] Click "Save Contact"
  - [ ] Verify changes reflected in table
- [ ] **Delete Contact**
  - [ ] Click delete icon
  - [ ] Confirm deletion
  - [ ] Verify contact removed from table

### 5. **Feedbacks**
- [ ] Go to Dashboard → Maddela Campus → Feedbacks
- [ ] **View Feedbacks**
  - [ ] Verify all feedback items display
  - [ ] Check columns: Name, Rating, Message, Date, Actions
- [ ] **Mark as Read**
  - [ ] Click "Mark as Read" on unread feedback
  - [ ] Verify status changes
- [ ] **Delete Feedback**
  - [ ] Click delete icon
  - [ ] Confirm deletion
  - [ ] Verify feedback removed

### 6. **Campus Gallery**
- [ ] Go to Dashboard → Maddela Campus → Campus Gallery
- [ ] **View Gallery**
  - [ ] Verify all gallery items display with thumbnails
- [ ] **Add Image**
  - [ ] Click "Add Image" button
  - [ ] Fill in:
    - [ ] Title
    - [ ] Description
    - [ ] Upload image file
  - [ ] Click "Save"
  - [ ] Verify image appears in gallery
- [ ] **Edit Image**
  - [ ] Click edit button on image
  - [ ] Modify title/description
  - [ ] Optionally upload new image
  - [ ] Click "Update"
  - [ ] Verify changes saved
- [ ] **Delete Image**
  - [ ] Click delete button
  - [ ] Confirm deletion
  - [ ] Verify image removed from gallery

### 7. **Virtual Tours**
- [ ] Go to Dashboard → Maddela Campus → Virtual Tours
- [ ] **View Tours**
  - [ ] Verify all virtual tours display
  - [ ] Check categories (Academic, Administrative, Facilities)
  - [ ] Verify tour images display
- [ ] **Create Tour**
  - [ ] Click "Create Virtual Tour"
  - [ ] Fill form with:
    - [ ] Title
    - [ ] Description
    - [ ] Category
    - [ ] Upload tour image
    - [ ] Kuula Link (must be valid Kuula URL)
    - [ ] Sort Order
  - [ ] Click "Create"
  - [ ] Verify tour added to list
- [ ] **Edit Tour**
  - [ ] Click edit icon
  - [ ] Modify details
  - [ ] Click "Update"
  - [ ] Verify changes saved
- [ ] **Toggle Status**
  - [ ] Click status toggle
  - [ ] Verify status changes
- [ ] **Delete Tour**
  - [ ] Click delete
  - [ ] Confirm
  - [ ] Verify removed from list

### 8. **Admin Logs**
- [ ] Go to Dashboard → Maddela Campus → Logs
- [ ] **View Logs**
  - [ ] Verify all admin activities logged
  - [ ] Check columns: Admin Name, Action, Timestamp, Type
  - [ ] Verify recent actions from other tests appear here
- [ ] **Delete Log**
  - [ ] Click delete button on log entry
  - [ ] Verify entry removed

### 9. **Admin Management**
- [ ] Go to Dashboard → Maddela Campus → Manage Admins
- [ ] **View Admins**
  - [ ] Verify all Maddela admins display
  - [ ] Check roles (Maddela Admin, Maddela Superadmin)
- [ ] **Add Admin**
  - [ ] Click "Add Admin"
  - [ ] Fill in:
    - [ ] Name
    - [ ] Email (must be unique)
    - [ ] Password (must be 6+ characters)
    - [ ] Confirm Password
    - [ ] Role (Maddela Admin or Maddela Superadmin)
  - [ ] Click "Add"
  - [ ] Verify admin added to list
  - [ ] Verify log entry created
- [ ] **Delete Admin**
  - [ ] Click delete icon on admin (not your own!)
  - [ ] Confirm deletion
  - [ ] Verify admin removed from list
  - [ ] Verify log entry created

### 10. **Navigation & Sidebar**
- [ ] **Sidebar Functionality**
  - [ ] Toggle sidebar with hamburger menu
  - [ ] Verify all menu items visible when expanded
  - [ ] Click each menu item to verify routing works
  - [ ] Verify page loads correctly for each section
- [ ] **Dark Mode** (if implemented)
  - [ ] Click dark mode toggle
  - [ ] Verify styles change appropriately
  - [ ] Verify readability maintained

### 11. **Form Validations**
- [ ] **Required Fields**
  - [ ] Try submitting forms without required fields
  - [ ] Verify error messages appear
- [ ] **Email Validation**
  - [ ] Try entering invalid email
  - [ ] Verify validation error
- [ ] **URL Validation**
  - [ ] For Kuula/Map links, try invalid URLs
  - [ ] Verify validation works
- [ ] **Image Upload**
  - [ ] Try uploading non-image file
  - [ ] Verify error message
  - [ ] Try uploading very large file
  - [ ] Verify size validation works

### 12. **Responsive Design**
- [ ] **Desktop View**
  - [ ] Verify layouts display correctly on full screen
  - [ ] Check tables render properly
- [ ] **Tablet View**
  - [ ] Resize to tablet size (768px)
  - [ ] Verify sidebar collapses/toggles
  - [ ] Verify tables remain readable (horizontal scroll if needed)
- [ ] **Mobile View**
  - [ ] Resize to mobile size (375px)
  - [ ] Verify sidebar toggle works
  - [ ] Verify buttons are touch-friendly
  - [ ] Verify forms stack vertically

### 13. **Integration Tests**
- [ ] **Navigate Tour on User Dashboard**
  - [ ] Create Featured Virtual Tours via superadmin
  - [ ] Login as regular user
  - [ ] Navigate to Maddela Dashboard
  - [ ] Verify featured tours display in grid layout
  - [ ] Click tour link - verifies external link works
  - [ ] Test responsive grid on different screen sizes
- [ ] **Admin Activity Logging**
  - [ ] Perform actions (create/update/delete)
  - [ ] Check Logs page
  - [ ] Verify all actions logged with timestamps
  - [ ] Verify user information captured correctly

### 14. **Error Handling**
- [ ] **Database Errors**
  - [ ] Verify graceful error messages if DB unavailable
- [ ] **Permission Errors**
  - [ ] Try accessing as non-superadmin (if restricted)
  - [ ] Verify proper access denial messages
- [ ] **Not Found Errors**
  - [ ] Try accessing non-existent resource IDs
  - [ ] Verify proper 404 handling

---

## 🔍 VERIFICATION CHECKLIST

After completing all tests, verify:

- [ ] All CRUD operations work correctly
- [ ] No 404 errors on navigation
- [ ] All forms submit successfully
- [ ] Database records created/updated/deleted properly
- [ ] Admin logs capture all activities
- [ ] Responsive design works on all screen sizes
- [ ] No JavaScript console errors
- [ ] No styling conflicts visible
- [ ] No conflicts with Cabarroguis implementation
- [ ] All success/error messages display appropriately

---

## 📊 Issues Found During Testing

Use this section to document any issues encountered:

```
Issue #1: [Description]
- Where: [Page/Feature]
- Steps to Reproduce: [Steps]
- Expected: [Expected behavior]
- Actual: [What happened]
- Status: [Open/Fixed]

Issue #2: ...
```

---

## ✨ Sign-Off

- **Tester Name**: _________________
- **Testing Date**: _________________
- **All Tests Passed**: YES / NO
- **Issues Found**: [Number]
- **Ready for Production**: YES / NO

---

## 📝 NOTES

- Some tests require sample data to be created first
- Admin logs will show activity from previous tests
- Image uploads will be stored in `public/images/` directories
- Database soft deletes mean deleted records are not permanently removed (unless using forceDelete)

