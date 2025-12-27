# Admin Roles & Permissions System

## Overview
This application uses a separate `admin_users` table with a role-based permission system for managing admin dashboard access.

## Database Structure

### Tables
- **admin_users** - Admin user accounts
- **roles** - User roles (Super Admin, Admin, Moderator, Viewer)
- **permissions** - Individual permissions
- **role_permission** - Pivot table linking roles to permissions
- **admin_user_role** - Pivot table linking admin users to roles

## Models

### Admin Model (`App\Models\Admin`)
- Extends `Authenticatable`
- Table: `admin_users`
- Relationships:
  - `roles()` - BelongsToMany with Role model

**Methods:**
- `hasRole(string $role)` - Check if admin has a specific role
- `hasAnyRole(array $roles)` - Check if admin has any of the given roles
- `hasPermission(string $permission)` - Check if admin has a specific permission
- `hasAnyPermission(array $permissions)` - Check if admin has any of the given permissions
- `assignRole(string|Role $role)` - Assign a role to admin
- `removeRole(string|Role $role)` - Remove a role from admin
- `syncRoles(array $roles)` - Sync roles for admin
- `getAllPermissions()` - Get all permissions for admin
- `getPermissionSlugs()` - Get all permission slugs as array

### Role Model (`App\Models\Role`)
- Relationships:
  - `permissions()` - BelongsToMany with Permission model
  - `adminUsers()` - BelongsToMany with Admin model

**Methods:**
- `hasPermission(string $permission)` - Check if role has permission
- `assignPermission(string|Permission $permission)` - Assign permission to role
- `removePermission(string|Permission $permission)` - Remove permission from role
- `syncPermissions(array $permissions)` - Sync permissions for role

### Permission Model (`App\Models\Permission`)
- Relationships:
  - `roles()` - BelongsToMany with Role model

## Default Roles

### 1. Super Admin
- **Slug:** `super-admin`
- **Description:** Has full access to all features and settings
- **Permissions:** All permissions

### 2. Admin
- **Slug:** `admin`
- **Description:** Can manage users, ads, and categories
- **Permissions:**
  - Dashboard view
  - Users: view, create, edit, delete
  - Ads: view, create, edit, delete, approve, reject
  - Categories: view, create, edit, delete
  - Settings: view

### 3. Moderator
- **Slug:** `moderator`
- **Description:** Can approve/reject ads and manage content
- **Permissions:**
  - Dashboard view
  - Ads: view, approve, reject
  - Categories: view
  - Users: view

### 4. Viewer
- **Slug:** `viewer`
- **Description:** Can only view dashboard and reports
- **Permissions:**
  - Dashboard view
  - Ads: view
  - Categories: view
  - Users: view

## Permission Groups

Permissions are organized by groups:
- **dashboard** - Dashboard access
- **users** - User management
- **ads** - Ad management
- **categories** - Category management
- **admin-users** - Admin user management
- **roles** - Role and permission management
- **settings** - System settings

## Usage Examples

### In Controllers
```php
// Check if admin has role
if ($admin->hasRole('admin')) {
    // Do something
}

// Check if admin has permission
if ($admin->hasPermission('ads.approve')) {
    // Approve ad
}

// Check multiple permissions
if ($admin->hasAnyPermission(['ads.approve', 'ads.reject'])) {
    // Handle ad moderation
}
```

### In Routes (Middleware)
```php
// Protect route with role
Route::middleware(['auth:admin', 'role:admin,moderator'])->group(function () {
    Route::get('/ads', [AdController::class, 'index']);
});

// Protect route with permission
Route::middleware(['auth:admin', 'permission:ads.approve'])->group(function () {
    Route::post('/ads/{ad}/approve', [AdController::class, 'approve']);
});
```

### Assigning Roles
```php
$admin = Admin::find(1);
$admin->assignRole('admin');
$admin->syncRoles(['admin', 'moderator']); // Replace all roles
```

### Assigning Permissions to Roles
```php
$role = Role::where('slug', 'admin')->first();
$role->assignPermission('ads.approve');
$role->syncPermissions(['ads.view', 'ads.approve', 'ads.reject']);
```

## Default Admin Users

After running seeders, these admin users are created:

1. **Super Admin**
   - Email: `admin@bylaa.com`
   - Password: `password`
   - Role: Super Admin

2. **Admin**
   - Email: `admin2@bylaa.com`
   - Password: `password`
   - Role: Admin

3. **Moderator**
   - Email: `moderator@bylaa.com`
   - Password: `password`
   - Role: Moderator

## Running Migrations & Seeders

```bash
# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=AdminSeeder

# Or run all seeders
php artisan db:seed
```

## Authentication

Admin authentication uses the `admin` guard:
- Guard: `admin`
- Provider: `admins` (uses Admin model)
- Password Reset Table: `admin_password_reset_tokens`

## Middleware

Two middleware are available:
- `role:admin,moderator` - Check if user has any of the specified roles
- `permission:ads.approve,ads.reject` - Check if user has any of the specified permissions

Both middleware require `auth:admin` middleware to be applied first.

