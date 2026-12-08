# Login & Access Control System Guide

## 🔐 Login System

### Super Admin Login
- **Login with**: Email or Mobile + **Password**
- **URL**: `/login`
- Super Admin always uses password authentication

### Employee Login
- **Login with**: Mobile Number + **OTP**
- **URL**: `/login` (same page, switches to OTP mode)
- OTP is sent to registered mobile number
- OTP expires in 10 minutes

---

## 👤 Access Management

### For Super Admin Only
Navigate to: **Admin → Access & Roles**

### Features:

#### 1. **Control Login Access**
- `Allow Login` - Enable/disable login for user
- `Account Active` - Activate/deactivate account
- `Enable OTP Login` - Toggle OTP authentication

#### 2. **Assign Role**
- Select from dropdown of active roles
- Role determines user's permissions

#### 3. **Manual Module Access**
- Grant/revoke access to specific modules
- Checkboxes for each module:
  - ✅ Employee Management
  - ✅ Leave Management
  - ✅ Payroll
  - ✅ Attendance
  - ✅ Travel Claims
  - ✅ Performance
  - ✅ Compliance
  - ✅ Disputes
  - ✅ Reports
  - ✅ Offboarding
  - ✅ Communication

---

## 🚀 Setup Steps

### Step 1: Run Migrations
```bash
php artisan migrate
```

### Step 2: Seed Roles & Permissions
```bash
php artisan db:seed --class=RolePermissionSeeder
```

### Step 3: Setup Super Admin
```bash
php artisan tinker

>>> $admin = App\Models\AdminUser::first();
>>> $admin->update([
      'is_active' => true,
      'can_login' => true,
      'otp_enabled' => false,  // Super admin uses password
      'login_method' => 'password',
      'role_id' => 1,  // Super Admin role
  ]);
>>> exit
```

### Step 4: Setup Employee for OTP Login
```bash
php artisan tinker

>>> $employee = App\Models\AdminUser::where('email', 'employee@company.com')->first();
>>> $employee->update([
      'mobile' => '+919876543210',  // User's mobile
      'is_active' => true,
      'can_login' => true,
      'otp_enabled' => true,
      'login_method' => 'otp',
      'role_id' => 3,  // Manager role (or any role)
      'manual_module_access' => ['employees', 'leaves', 'attendance'],  // Modules they can access
  ]);
>>> exit
```

---

## 📱 OTP Login Flow

1. User goes to `/login`
2. Enters mobile number
3. Clicks "Send OTP"
4. Receives 6-digit OTP (valid for 10 mins)
5. Enters OTP
6. Clicks "Verify & Login"
7. Redirected to dashboard

**Note:** For testing, OTP is shown in browser console and alert. In production, integrate SMS gateway.

---

## 🔧 Access Management UI

### Bulk Actions
- Select multiple users
- Enable/disable login
- Activate/deactivate accounts

### Individual User Management
1. Click "Manage Access" button
2. Update:
   - Mobile number
   - Role assignment
   - Account active status
   - Login allowed
   - OTP enabled/disabled
   - Module checkboxes

---

## 🛡️ Security

### Only Active Employees Can Login
- `is_active = true` AND `can_login = true`
- If either is false, login is blocked

### Super Admin Protection
- Cannot modify Super Admin access via UI
- Super Admin always uses password
- Cannot be assigned OTP login

### OTP Security
- OTP expires in 10 minutes
- One-time use only
- Previous OTPs invalidated when new one generated

---

## 📊 User Types

| User Type | Login Method | Access Control |
|-----------|--------------|----------------|
| **Super Admin** | Email/Mobile + Password | Full access |
| **HR Manager** | Mobile + OTP | Role-based + Manual modules |
| **Manager** | Mobile + OTP | Role-based + Manual modules |
| **Employee** | Mobile + OTP | Role-based + Manual modules |

---

## 🎯 Quick Actions

### Enable Employee Login
1. Go to **Access & Roles**
2. Find the employee
3. Click "Manage Access"
4. Check "Account Active"
5. Check "Allow Login"
6. Check "Enable OTP Login"
7. Enter mobile number
8. Assign role
9. Select modules
10. Click "Update Access"

### Disable Employee Login
1. Go to **Access & Roles**
2. Select user(s)
3. Click "Disable Login" or "Deactivate"

### Grant Module Access
1. Go to **Access & Roles**
2. Click "Manage Access" for user
3. Check desired modules
4. Save

---

## 📝 SMS Integration (Production)

Replace this code in `LoginController@sendOtp`:

```php
// TODO: Send OTP via SMS
// For now, we'll log it (remove this in production)
\Log::info("OTP for {$user->mobile}: {$otp}");
```

With your SMS gateway API:

```php
// Example: Twilio
$twilio->messages->create($user->mobile, [
    'from' => '+1234567890',
    'body' => "Your OTP is: {$otp}. Valid for 10 minutes."
]);

// Example: MSG91 (India)
$response = Http::post('https://api.msg91.com/api/v5/otp', [
    'authkey' => config('services.msg91.key'),
    'mobile' => $user->mobile,
    'message' => "Your OTP is: {$otp}",
]);
```

---

**Last Updated:** April 11, 2026
