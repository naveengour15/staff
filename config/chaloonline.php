<?php
// config/chaloonline.php

return [
    'company_name'    => 'Chalo Online',
    'address'         => '83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010, Madhya Pradesh',
    'hr_email'        => env('CHALOONLINE_HR_EMAIL', 'support@chaloonline.in'),
    'hr_phone'        => env('CHALOONLINE_HR_PHONE', '+91 78801 34001'),
    'admin_pin'       => env('CHALOONLINE_ADMIN_PIN', 'CHALO2025'),
    'salary_cutoff_day'   => 20,    // Employees joining after this day → next cycle
    'fnf_min_days'        => 14,    // Minimum working days for FNF eligibility
    'probation_days'      => 90,    // Default probation period in days
    'onboarding_deadline' => 48,    // Hours to return signed undertaking
    'otp_expiry_minutes'  => 10,
    'max_ta_per_month'    => 5000,  // ₹ max TA per employee per month
    'increment_range'     => [8, 15], // % range for annual increment
];
