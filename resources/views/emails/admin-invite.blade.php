@component('mail::message')
# Welcome to Chalo Online HR HR Portal

Hello **{{ $user->name }}**,

You have been granted admin access to the Chalo Online HR HR Management System.

## Your Login Credentials

**Email:** {{ $user->email }}  
**Role:** {{ ucfirst($user->role) }}  
**Temporary Password:** `{{ $tempPassword }}`

> ⚠️ **Important:** Please change your password immediately after first login for security purposes.

## Next Steps

1. Click the button below to access the admin panel
2. Login using the credentials above
3. Navigate to your profile to change your password

@component('mail::button', ['url' => url('/login')])
Login to Admin Panel
@endcomponent

If you did not expect this invitation, please ignore this email or contact the system administrator.

Regards,  
**Chalo Online HR Team**
@endcomponent
