INSERT INTO staff.compliances (
    employee_id,
    nda_signed,
    nda_signed_at,
    tnc_signed,
    tnc_signed_at,
    rule_book_signed,
    rule_book_signed_at,
    travel_policy_signed,
    travel_policy_signed_at,
    posh_completed,
    posh_completed_at,
    police_verification,
    police_verification_at,
    bg_check_status,
    bg_check_notes,
    risk_level,
    created_at,
    updated_at
)
SELECT
    e.id AS employee_id,
    0 AS nda_signed,
    NULL AS nda_signed_at,
    0 AS tnc_signed,
    NULL AS tnc_signed_at,
    0 AS rule_book_signed,
    NULL AS rule_book_signed_at,
    0 AS travel_policy_signed,
    NULL AS travel_policy_signed_at,
    0 AS posh_completed,
    NULL AS posh_completed_at,
    0 AS police_verification,
    NULL AS police_verification_at,
    'pending' AS bg_check_status,
    NULL AS bg_check_notes,
    'high' AS risk_level,
    NOW() AS created_at,
    NOW() AS updated_at
FROM staff.employees AS e
LEFT JOIN staff.compliances AS c
    ON c.employee_id = e.id
WHERE c.id IS NULL;