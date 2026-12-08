@component('mail::message')
# Welcome to Chalo Online HR

Hello **{{ $employee->full_name }}**,

Welcome to the team! We're excited to have you join Chalo Online HR.

To complete your joining process, please fill out your onboarding form using the link below.

## What You'll Need

- Personal identification documents (Aadhaar, PAN)
- Bank account details
- Emergency contact information
- Digital signature

## Getting Started

Click the button below to access your onboarding portal. You'll need to provide some personal information and upload required documents.

@component('mail::button', ['url' => $onboardingUrl])
Complete Onboarding
@endcomponent

> ⚠️ **Important:** This link is unique to you. Please do not share it with anyone.

If you have any questions or need assistance, please don't hesitate to contact our HR team.

We look forward to having you on board!

Regards,
**Chalo Online HR Team**
@endcomponent
