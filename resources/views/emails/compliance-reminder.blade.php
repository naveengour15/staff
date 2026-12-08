@component('mail::message')
# Compliance Documents Reminder

Hello **{{ $employee->full_name }}**,

This is a reminder that you need to review and acknowledge the following compliance documents.

## Compliance Status

@foreach(['NDA' => $compliance->nda_signed, 'Terms & Conditions' => $compliance->tnc_signed, 'Rule Book' => $compliance->rule_book_signed, 'Travel Policy' => $compliance->travel_policy_signed] as $doc => $signed)
- **{{ $doc }}:** {{ $signed ? '✅ Signed' : '❌ Pending' }}
@endforeach

## Why This Matters

Compliance documents are essential for:
- Protecting company and employee rights
- Ensuring legal compliance
- Maintaining workplace standards
- Clarifying policies and procedures

## Action Required

Please log in to your onboarding portal to review and sign any pending documents.

@component('mail::button', ['url' => $employee->onboarding_token ? route('onboarding.show', $employee->onboarding_token) : route('staff.login')])
Access Portal
@endcomponent

If you have already completed these, please disregard this reminder.

Regards,
**Chalo Online HR Compliance Team**
@endcomponent
