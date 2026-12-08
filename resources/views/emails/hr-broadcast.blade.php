@component('mail::message')
# {{ $subject }}

Hello,

{!! nl2br(e($message)) !!}

@if($senderName)
---
**From:** {{ $senderName }}
@endif

@component('mail::button', ['url' => url('/login')])
Login to Portal 
{{-- Login to {{ getTenantName() }} --}}
@endcomponent

               
{{-- If you have any questions, please contact HR at **support@chaloonline.in**. --}}
If you have any questions, please contact HR at **{{ getTenantDetails()?->email ?? '-' }}**.

Regards,
{{-- **Chalo Online HR Team** --}}
**{{ getTenantName() }} HR Team**

@endcomponent
