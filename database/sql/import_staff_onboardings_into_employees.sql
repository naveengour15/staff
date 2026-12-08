INSERT INTO staff.employees (
    id,
    employee_code,
    full_name,
    date_of_birth,
    gender,
    category,
    blood_group,
    phone,
    email,
    current_address,
    current_city,
    current_state,
    current_zip,
    current_country,
    permanent_address,
    permanent_city,
    permanent_state,
    permanent_zip,
    permanent_country,
    aadhaar_number,
    pan_number,
    bank_name,
    account_holder,
    account_number,
    ifsc_code,
    nominee_name,
    nominee_relation,
    emergency_name,
    emergency_phone,
    emergency_relation,
    position,
    department,
    employment_type,
    date_of_joining,
    reporting_manager,
    gross_salary,
    status,
    is_fresher,
    last_employer,
    last_job_title,
    emp_start_date,
    emp_end_date,
    responsibilities,
    reason_for_leaving,
    onboarding_token,
    onboarding_completed_at,
    probation_end_date,
    confirmed_at,
    deleted_at,
    created_at,
    updated_at
)
SELECT
    src.id,
    src.employee_code,
    src.full_name,
    src.date_of_birth,
    src.gender,
    src.category,
    src.blood_group,
    src.phone,
    src.email,
    src.current_address,
    src.current_city,
    src.current_state,
    src.current_zip,
    src.current_country,
    src.permanent_address,
    src.permanent_city,
    src.permanent_state,
    src.permanent_zip,
    src.permanent_country,
    src.aadhaar_number,
    src.pan_number,
    src.bank_name,
    src.account_holder,
    src.account_number,
    src.ifsc_code,
    src.nominee_name,
    src.nominee_relation,
    src.emergency_name,
    src.emergency_phone,
    src.emergency_relation,
    src.position,
    src.department,
    src.employment_type,
    src.date_of_joining,
    src.reporting_manager,
    0.00,
    src.status,
    COALESCE(src.is_fresher, 0),
    src.last_employer,
    src.last_job_title,
    src.emp_start_date,
    src.emp_end_date,
    src.responsibilities,
    src.reason_for_leaving,
    NULL,
    src.onboarding_completed_at,
    CASE
        WHEN src.date_of_joining IS NOT NULL THEN DATE_ADD(src.date_of_joining, INTERVAL 90 DAY)
        ELSE NULL
    END,
    CASE
        WHEN src.status = 'active' THEN src.onboarding_completed_at
        ELSE NULL
    END,
    src.deleted_at,
    src.created_at,
    src.updated_at
FROM (
    SELECT
        s.id,
        NULLIF(TRIM(s.employment_id), '') AS employee_code,
        COALESCE(
            NULLIF(TRIM(s.full_name), ''),
            NULLIF(TRIM(CONCAT(COALESCE(s.first_name, ''), ' ', COALESCE(s.last_name, ''))), '')
        ) AS full_name,
        s.dob AS date_of_birth,
        CASE
            WHEN LOWER(TRIM(s.gender)) = 'male' THEN 'Male'
            WHEN LOWER(TRIM(s.gender)) = 'female' THEN 'Female'
            WHEN LOWER(TRIM(s.gender)) IN ('non-binary', 'non binary', 'nonbinary') THEN 'Non-Binary'
            ELSE 'Prefer not to say'
        END AS gender,
        s.category,
        s.blood_group,
        s.phone,
        s.email,
        s.address AS current_address,
        s.city AS current_city,
        s.state AS current_state,
        s.postal_code AS current_zip,
        COALESCE(NULLIF(TRIM(s.country), ''), 'India') AS current_country,
        s.permanent_address,
        s.permanent_city,
        s.permanent_state,
        s.permanent_postal_code AS permanent_zip,
        COALESCE(NULLIF(TRIM(s.permanent_country), ''), 'India') AS permanent_country,
        s.aadhar_number AS aadhaar_number,
        s.pan_number,
        s.bank_name,
        s.account_holder_name AS account_holder,
        s.account_number,
        s.ifsc_code,
        s.nominee_name,
        s.nominee_relationship AS nominee_relation,
        s.emergency_contact_name AS emergency_name,
        s.emergency_contact_phone AS emergency_phone,
        s.emergency_contact_relationship AS emergency_relation,
        s.position,
        s.department,
        CASE
            WHEN LOWER(TRIM(s.employment_type)) IN ('full-time', 'full time', 'fulltime') THEN 'Full-Time'
            WHEN LOWER(TRIM(s.employment_type)) IN ('part-time', 'part time', 'parttime') THEN 'Part-Time'
            WHEN LOWER(TRIM(s.employment_type)) IN ('contractual', 'contract', 'consultant') THEN 'Contractual'
            WHEN LOWER(TRIM(s.employment_type)) IN ('intern', 'internship') THEN 'Intern'
            WHEN LOWER(TRIM(s.employment_type)) = 'probation' THEN 'Probation'
            ELSE 'Full-Time'
        END AS employment_type,
        s.date_of_joining,
        s.reporting_manager,
        CASE
            WHEN LOWER(TRIM(s.status)) IN ('active', 'confirmed', 'approved', 'completed') THEN 'active'
            WHEN LOWER(TRIM(s.status)) IN ('notice_period', 'notice period') THEN 'notice_period'
            WHEN LOWER(TRIM(s.status)) IN ('exited', 'inactive', 'rejected', 'cancelled', 'canceled') THEN 'exited'
            ELSE 'probation'
        END AS status,
        s.is_fresher,
        s.last_employer,
        s.previous_job_title AS last_job_title,
        s.previous_employment_start_date AS emp_start_date,
        s.previous_employment_end_date AS emp_end_date,
        s.previous_responsibilities AS responsibilities,
        s.reason_for_leaving,
        s.completed_at AS onboarding_completed_at,
        s.deleted_at,
        s.created_at,
        s.updated_at
    FROM invoicedbnew.staff_onboardings AS s
) AS src
LEFT JOIN staff.employees AS e
    ON e.email = src.email
WHERE e.id IS NULL;