# StaffAdmin Folder Structure

This directory contains the StaffAdmin section of the HR Management System.

## Folder Structure

```
app/
├── Http/Controllers/
│   └── StaffAdmin/
│       └── DashboardController.php
│
├── Models/
│   └── StaffAdmin/
│       └── (Models will be added here)
│
resources/
└── views/
    └── staffadmin/
        └── dashboard.blade.php
│
routes/
└── staffadmin.php
```

## How to Add New Features

### 1. Create a Controller
```bash
php artisan make:controller StaffAdmin/EmployeeController
```

This will create: `app/Http/Controllers/StaffAdmin/EmployeeController.php`

### 2. Create a Model (if needed)
```bash
php artisan make:model StaffAdmin/Employee
```

This will create: `app/Models/StaffAdmin/Employee.php`

### 3. Create Views
Create your blade views in: `resources/views/staffadmin/your-view.blade.php`

### 4. Add Routes
Add your routes in: `routes/staffadmin.php`

Example:
```php
Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::resource('employees', EmployeeController::class);
```

## Access URLs

- StaffAdmin Dashboard: `http://localhost:8000/staffadmin`
- All staffadmin routes are prefixed with `/staffadmin`
- Route names are prefixed with `staffadmin.`

## Namespace

All StaffAdmin controllers use the namespace:
```php
namespace App\Http\Controllers\StaffAdmin;
```

All StaffAdmin models use the namespace:
```php
namespace App\Models\StaffAdmin;
```

## Example Controller

```php
<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use App\Models\StaffAdmin\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('staffadmin.employees.index', compact('employees'));
    }
}
```

## Example View

```blade
@extends('layouts.admin')

@section('title', 'Employees')
@section('page-title', 'Employee Management')

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Your content here -->
    </div>
</div>
@endsection
```
