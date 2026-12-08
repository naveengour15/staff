# RBAC (Role-Based Access Control) System - Setup Guide

## 📋 Overview

This RBAC system provides comprehensive role and permission management with the following features:

### ✅ Features Implemented

1. **Role Management** - Create, edit, delete roles with custom permissions
2. **Permission System** - Granular permissions (view, create, edit, delete, export, approve) per module
3. **Mobile/Email Login** - Users can login with either email or mobile number
4. **Active Employee Check** - Only active employees can login
5. **Dynamic Permission Checks** - Frontend and backend validation
6. **User Dashboard** - Shows pending tasks based on permissions
7. **Role Hierarchy** - Higher-level roles can manage lower-level roles
8. **Audit Logging** - Track unauthorized access attempts
9. **System Roles** - Pre-defined roles that cannot be deleted

---

## 🚀 Installation & Setup

### Step 1: Run Migrations

Run the migrations to create RBAC tables:

```bash
php artisan migrate
```

This will create:
- `permissions` - All available permissions
- `roles` - User roles
- `role_permissions` - Role-permission mapping
- `user_permissions` - Direct user permissions (optional overrides)
- Updates to `admin_users` table (mobile, role_id, employee_code)

### Step 2: Seed Default Roles & Permissions

```bash
php artisan db:seed --class=RolePermissionSeeder
```

This will create:

**Default Roles:**
1. **Super Admin** (Level 100) - Full system access
2. **HR Manager** (Level 80) - Full HR access
3. **Manager** (Level 60) - View & approve access
4. **HR Executive** (Level 40) - Day-to-day operations
5. **Read Only** (Level 10) - View-only access

**Permission Groups:**
- employees, leaves, payroll, attendance, travel
- performance, compliance, disputes, reports
- users, roles, offboarding, communication

### Step 3: Assign Roles to Existing Users

Update existing admin users with roles:

```php
// In tinker or seeder
$user = App\Models\AdminUser::find(1);
$user->role_id = 1; // Super Admin role ID
$user->save();
```

Or via SQL:
```sql
UPDATE admin_users SET role_id = 1 WHERE email = 'admin@company.com';
```

---

## 📖 Usage Guide

### 1. Creating a New Role

1. Navigate to **Admin → Roles Management**
2. Click **"+ Create Role"**
3. Fill in:
   - Role Name (e.g., "Payroll Manager")
   - Slug (auto-generated, e.g., "payroll-manager")
   - Hierarchy Level (higher = more powerful)
   - Description
4. Select permissions by group
5. Click **"Create Role"**

### 2. Assigning Role to User

```php
// In code
$user = AdminUser::find($userId);
$user->role_id = $roleId;
$user->save();

// Or using helper
$user->assignRole($roleId);
```

### 3. Checking Permissions in Code

**Backend (Controller):**
```php
// Check if user can perform action
if (auth()->user()->can('edit', 'employees')) {
    // User can edit employees
}

// Check if user cannot perform action
if (auth()->user()->cannot('delete', 'payroll')) {
    abort(403, 'Unauthorized');
}

// Check specific permission
if (auth()->user()->hasPermission('approve-leaves')) {
    // User can approve leaves
}
```

**Frontend (Blade):**
```blade
@can('edit', 'employees')
    <a href="/admin/employees/{{ $emp->id }}/edit">Edit</a>
@endcan

@cannot('delete', 'employees')
    {{-- Delete button won't show --}}
@endcan

@hasrole('superadmin', 'hr')
    <span>HR Only Content</span>
@endhasrole
```

### 4. Using Permission Middleware

Protect routes with permission middleware:

```php
// In routes/web.php
Route::get('admin/employees/create', [EmployeeController::class, 'create'])
    ->middleware('permission:create-employees');

Route::delete('admin/employees/{id}', [EmployeeController::class, 'destroy'])
    ->middleware('permission:delete-employees');
```

### 5. Login with Mobile or Email

Users can now login using:
- **Email**: `admin@company.com`
- **Mobile**: `+919876543210` or `9876543210`

The system automatically detects the input type.

---

## 🔐 Permission Structure

### Permission Actions
- `view` - Can view/list records
- `create` - Can create new records
- `edit` - Can edit existing records
- `delete` - Can delete records
- `export` - Can export data
- `approve` - Can approve/verify

### Permission Modules
- `employees` - Employee management
- `leaves` - Leave management
- `payroll` - Payroll processing
- `attendance` - Attendance tracking
- `travel` - Travel claims
- `performance` - Performance reviews
- `compliance` - Compliance & legal
- `disputes` - Dispute management
- `reports` - Reports & analytics
- `users` - User management
- `roles` - Role management
- `offboarding` - Offboarding & F&F
- `communication` - Internal communication

### Permission Slug Format
```
{action}-{module}
Example: create-employees, view-payroll, approve-leaves
```

---

## 👥 Default Role Permissions

### Super Admin (Level 100)
- ✅ All permissions
- Cannot be deleted
- Can manage all other roles

### HR Manager (Level 80)
- ✅ Full access to: employees, leaves, payroll, attendance, travel, performance, compliance, disputes, reports, offboarding, communication
- ❌ Cannot manage users/roles

### Manager (Level 60)
- ✅ View access to most modules
- ✅ Approve leaves, travel, offboarding
- ❌ Cannot create/edit/delete

### HR Executive (Level 40)
- ✅ View, create, edit: employees, leaves, attendance, communication
- ❌ Cannot delete or approve

### Read Only (Level 10)
- ✅ View-only access to all modules
- ❌ No create, edit, delete, or approve permissions

---

## 📊 User Dashboard

After login, users see a personalized dashboard showing:

1. **Pending Tasks** (based on permissions):
   - Pending leaves (if can view leaves)
   - Pending payroll (if can view payroll)
   - Travel claims (if can view travel)
   - Compliance gaps (if can view compliance)
   - Pending onboarding (if can view employees)

2. **Quick Actions** (based on permissions):
   - Only shows modules user has access to
   - Direct links to frequently used features

---

## 🔧 Advanced Features

### 1. Direct User Permissions (Override Role)

Grant additional permissions to specific users:

```php
// Grant extra permission
$user->grantPermission($permissionId);

// Revoke direct permission
$user->revokePermission($permissionId);

// User keeps role permissions + direct permissions
```

### 2. Role Hierarchy

Higher-level roles can manage lower-level roles:

```php
$adminRole = Role::find(1); // Level 100
$managerRole = Role::find(3); // Level 60

if ($adminRole->canManage($managerRole)) {
    // true - 100 > 60
}
```

### 3. Bulk Permission Assignment

```php
$role = Role::find($roleId);

// Assign multiple permissions
$role->syncPermissions([1, 2, 3, 4]);

// Add single permission
$role->assignPermission($permissionId);

// Remove permission
$role->removePermission($permissionId);
```

### 4. Check Role Permissions

```php
$role = Role::find($roleId);

// Check specific permission
if ($role->hasPermission('view-employees')) {
    // Role can view employees
}

// Check permission in group
if ($role->hasPermissionInGroup('employees')) {
    // Role has some employee permissions
}
```

---

## 🛡️ Security Features

### 1. Active User Check
- Inactive users cannot login
- Automatic logout if account deactivated
- Clear error messages

### 2. CSRF Protection
- All forms include CSRF tokens
- Session regeneration on login

### 3. Password Hashing
- Bcrypt password hashing
- Secure password storage

### 4. Audit Logging
- Failed permission checks logged
- User ID, IP address, URL tracked
- View logs in `storage/logs/laravel.log`

### 5. System Role Protection
- Default roles marked as `is_system = true`
- Cannot be deleted or modified
- Prevents accidental lockout

---

## 📝 Examples

### Example 1: Create Custom Role

```php
// In tinker or seeder
use App\Models\Role;
use App\Models\Permission;

$role = Role::create([
    'name' => 'Payroll Executive',
    'slug' => 'payroll-executive',
    'description' => 'Can manage payroll entries',
    'hierarchy_level' => 50,
]);

// Get payroll permissions
$payrollPerms = Permission::where('module', 'payroll')
    ->whereIn('action', ['view', 'create', 'edit'])
    ->pluck('id')
    ->toArray();

$role->syncPermissions($payrollPerms);
```

### Example 2: Protect Controller Method

```php
class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view-employees')->only(['index', 'show']);
        $this->middleware('permission:create-employees')->only(['create', 'store']);
        $this->middleware('permission:edit-employees')->only(['edit', 'update']);
        $this->middleware('permission:delete-employees')->only(['destroy']);
    }
}
```

### Example 3: Conditional UI Rendering

```blade
@foreach($employees as $employee)
    <tr>
        <td>{{ $employee->name }}</td>
        <td>
            @can('view', 'employees')
                <a href="/employees/{{ $employee->id }}">View</a>
            @endcan
            
            @can('edit', 'employees')
                <a href="/employees/{{ $employee->id }}/edit">Edit</a>
            @endcan
            
            @can('delete', 'employees')
                <form action="/employees/{{ $employee->id }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            @endcan
        </td>
    </tr>
@endforeach
```

---

## 🐛 Troubleshooting

### Issue: "Permission denied" error
**Solution:** 
- Check if user has role assigned
- Verify role has the required permission
- Check logs: `storage/logs/laravel.log`

### Issue: User cannot see any modules
**Solution:**
- Assign a role to the user
- Ensure role has at least view permissions
- Check `is_active` status of user

### Issue: Role cannot be deleted
**Solution:**
- System roles cannot be deleted
- Roles with assigned users cannot be deleted
- Reassign users first, then delete role

### Issue: Mobile login not working
**Solution:**
- Ensure mobile number is stored in `admin_users.mobile`
- Check mobile format (with/without country code)
- Verify password is correct

---

## 📊 Database Schema

### `permissions` Table
```
id, name, slug (unique), group, description, module, action, is_active
```

### `roles` Table
```
id, name (unique), slug (unique), description, hierarchy_level, is_active, is_system
```

### `role_permissions` Table
```
id, role_id (FK), permission_id (FK)
Unique: [role_id, permission_id]
```

### `user_permissions` Table
```
id, admin_user_id (FK), permission_id (FK), is_granted
Unique: [admin_user_id, permission_id]
```

---

## 🎯 Next Steps

1. ✅ Run migrations
2. ✅ Run seeder
3. ✅ Assign roles to existing users
4. ✅ Test login with email/mobile
5. ✅ Create custom roles
6. ✅ Test permission checks
7. ✅ Add permission middleware to routes
8. ✅ Update UI with @can/@cannot directives

---

## 📞 Support

For issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Enable query log in `.env`: `DB_DEBUG=true`
- Use Tinker to debug: `php artisan tinker`

---

**Last Updated:** April 11, 2026
**Version:** 1.0.0
