@component('mail::message')
# Reminder: Complete Your Onboarding

Hello **{{ $employee->full_name }}**,

This is a friendly reminder that you haven't completed your onboarding process yet.

## Pending Items

Please complete the following at your earliest convenience:

1. ✅ Personal information form
2. 📄 Document uploads (Aadhaar, PAN, etc.)
3. 🏦 Bank account details
4. 🆘 Emergency contact information
5. ✍️ Digital signature

## Need Help?

{{-- If you're experiencing any issues or have questions, please reach out to our HR team at **support@chaloonline.in** or call **+91 78801 34001**. --}}

If you're experiencing any issues or have questions, please reach out to our HR team at **{{ getTenantDetails()?->email ?? '-' }}** or call **+91 {{ getTenantDetails()?->phone ?? '-' }}**.
@component('mail::button', ['url' => $onboardingUrl])
Complete Onboarding Now
@endcomponent

> ⏰ **Note:** Please complete your onboarding as soon as possible to ensure smooth integration into the organization.

Regards,
**{{ getTenantName() }} HR Team**
@endcomponent
