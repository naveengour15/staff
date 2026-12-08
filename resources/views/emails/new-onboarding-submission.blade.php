@component('mail::message')
# New Onboarding Submission

Hello HR Team,

A new employee has completed their onboarding process.

## Employee Details

**Name:** {{ $employee->full_name }}
**Employee Code:** {{ $employee->employee_code ?? 'N/A' }}
**Email:** {{ $employee->email }}
**Phone:** {{ $employee->phone }}
**Position:** {{ $employee->position }}
**Department:** {{ $employee->department }}
**Reference Number:** {{ $referenceNumber }}

## Onboarding Status

- **Date of Joining:** {{ $employee->date_of_joining?->format('d M Y') ?? 'Not Set' }}
- **Employment Type:** {{ ucfirst($employee->employment_type ?? 'N/A') }}
- **Onboarding Completed:** {{ $employee->onboarding_completed_at?->format('d M Y, h:i A') ?? 'Just Now' }}

## Next Steps

1. Review the employee's submitted documents
2. Verify all compliance requirements are met
3. Assign necessary resources and access
4. Schedule orientation if needed

@component('mail::button', ['url' => route('admin.employees.show', $employee->id)])
View Employee Profile
@endcomponent

Regards,
**Chalo Online HR System**
@endcomponent
