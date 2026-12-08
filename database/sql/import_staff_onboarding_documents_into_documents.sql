INSERT INTO staff.documents (
    employee_id,
    type,
    file_path,
    original_name,
    mime_type,
    file_size,
    status,
    verified_at,
    verified_by,
    notes,
    created_at,
    updated_at
)
SELECT
    src.employee_id,
    src.type,
    src.file_path,
    src.original_name,
    src.mime_type,
    src.file_size,
    src.status,
    src.verified_at,
    src.verified_by,
    src.notes,
    src.created_at,
    src.updated_at
FROM (
    SELECT
        sod.staff_onboarding_id AS employee_id,
        CASE
            WHEN LOWER(TRIM(sod.document_type)) IN ('aadhar', 'aadhaar', 'id_proof', 'id proof') THEN 'id_proof'
            WHEN LOWER(TRIM(sod.document_type)) IN ('pan', 'pan_card', 'pan card') THEN 'pan_card'
            WHEN LOWER(TRIM(sod.document_type)) IN ('address_proof', 'address proof') THEN 'address_proof'
            WHEN LOWER(TRIM(sod.document_type)) IN ('bank_document', 'bank document', 'cancelled_cheque', 'cancelled cheque', 'passbook') THEN 'bank_document'
            WHEN LOWER(TRIM(sod.document_type)) IN ('passport', 'passport_photo', 'passport photo', 'profile_image', 'profile image') THEN 'passport_photo'
            WHEN LOWER(TRIM(sod.document_type)) IN ('offer_letter', 'offer letter') THEN 'offer_letter'
            WHEN LOWER(TRIM(sod.document_type)) IN ('employer_proof', 'employer proof', 'experience_letter', 'experience letter') THEN 'employer_proof'
            WHEN LOWER(TRIM(sod.document_type)) IN ('degree_certificate', 'degree certificate', 'academic_certificates', 'academic certificates', 'education') THEN 'academic_certificates'
            WHEN LOWER(TRIM(sod.document_type)) IN ('police_verification', 'police verification') THEN 'police_verification'
            WHEN LOWER(TRIM(sod.document_type)) IN ('nda_signed', 'nda signed') THEN 'nda_signed'
            WHEN LOWER(TRIM(sod.document_type)) IN ('rule_book_ack', 'rule book ack', 'rulebook_ack') THEN 'rule_book_ack'
            WHEN LOWER(TRIM(sod.document_type)) IN ('travel_policy_ack', 'travel policy ack') THEN 'travel_policy_ack'
            WHEN LOWER(TRIM(sod.document_type)) IN ('tnc_signed', 'tnc signed') THEN 'tnc_signed'
            ELSE NULL
        END AS type,
        sod.file_path,
        sod.file_name AS original_name,
        sod.mime_type,
        sod.file_size,
        CASE
            WHEN LOWER(TRIM(sod.status)) IN ('uploaded', 'verified', 'rejected') THEN LOWER(TRIM(sod.status))
            ELSE 'uploaded'
        END AS status,
        sod.verified_at,
        CASE
            WHEN sod.verified_by REGEXP '^[0-9]+$' THEN CAST(sod.verified_by AS UNSIGNED)
            ELSE NULL
        END AS verified_by,
        sod.verification_notes AS notes,
        sod.created_at,
        sod.updated_at
    FROM invoicedbnew.staff_onboarding_documents AS sod
) AS src
INNER JOIN staff.employees AS e
    ON e.id = src.employee_id
LEFT JOIN staff.admin_users AS au
    ON au.id = src.verified_by
LEFT JOIN staff.documents AS d
    ON d.employee_id = src.employee_id
   AND d.type = src.type
   AND d.file_path = src.file_path
WHERE src.type IS NOT NULL
  AND d.id IS NULL
  AND (src.verified_by IS NULL OR au.id IS NOT NULL);