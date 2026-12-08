{{-- @component('mail::message')

Dear **{{ $employee->full_name }}**,

Greetings from **{{ getTenantName() }}**!

We are pleased to offer you the position of **{{ $employee->position }}** with our organization.

Please find your Offer Letter attached with this email.

Kindly review the document carefully and confirm your acceptance by replying to this email on or before **{{ $employee->offer_deadline 
? \Carbon\Carbon::parse($employee->offer_deadline)->format('d F Y')
: '-' }}**.

If you have any questions or require any clarification, please feel free to contact us.

We look forward to welcoming you to our team and wish you a successful journey with **{{ getTenantName() }}**.

Best Regards,

**{{ $employee->full_name }}**

**{{ $employee->position }}**

**{{ getTenantName() }}**

Mobile: {{ $tenant->phone ?? '-' }}

Email: {{ $tenant->email ?? '-' }}

@endcomponent --}}


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Offer Letter</title>
</head>

<body style="font-family: Arial, sans-serif;">

<p>
Dear <b>{{ $employee->full_name }}</b>,
</p>

<p>
Greetings from <b>{{ getTenantName() }}</b>!
</p>

<p>
We are pleased to offer you the position of 
<b>{{ $employee->position }}</b> with our organization.
</p>

<p>
Please find your Offer Letter attached with this email.Kindly review the document carefully and confirm your acceptance by replying to this email on or before 
<b>
{{ $employee->offer_deadline 
? \Carbon\Carbon::parse($employee->offer_deadline)->format('d F Y')
: '-' }}
</b>
</p>


<p>
If you have any questions or require any clarification, please feel free to contact us.
</p>


<p>
We look forward to welcoming you to our team and wish you a successful journey with {{ getTenantName() }}.
</p>


<br>

Best Regards,<br>

<strong>{{ getTenantName() }}<br>
Mobile: +91 {{ $tenant->phone ?? '-' }}<br>

Email: {{ $tenant->email ?? '-' }}</strong>
</body>
</html>