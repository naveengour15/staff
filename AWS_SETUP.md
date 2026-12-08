# AWS S3 Setup Guide for Document Upload

## 🔑 AWS Credentials Configuration

All AWS credentials are managed through the `.env` file. The application uses these credentials for S3 document storage.

### Required Environment Variables

Add the following to your `.env` file:

```env
# AWS S3 Configuration
AWS_ACCESS_KEY_ID=your_access_key_here
AWS_SECRET_ACCESS_KEY=your_secret_key_here
AWS_DEFAULT_REGION=ap-south-1  # Change to your AWS region
AWS_BUCKET=your-bucket-name
AWS_USE_PATH_STYLE_ENDPOINT=false

# Optional (for custom S3-compatible services)
# AWS_URL=https://your-custom-endpoint.com
# AWS_ENDPOINT=https://your-custom-endpoint.com
```

### 📦 Required AWS S3 Permissions

Your AWS IAM user should have the following S3 permissions:

```json
{
    "Version": "2012-10-17",
    "Statement": [
        {
            "Effect": "Allow",
            "Action": [
                "s3:GetObject",
                "s3:PutObject",
                "s3:DeleteObject",
                "s3:ListBucket"
            ],
            "Resource": [
                "arn:aws:s3:::your-bucket-name",
                "arn:aws:s3:::your-bucket-name/*"
            ]
        }
    ]
}
```

### 📁 File Storage Location

All documents are stored in AWS S3 under:
- **Path:** `staff-onboarding/documents/`
- **Visibility:** Public
- **Format:** `{unique_id}_{original_filename}`

### ✅ Supported Document Types (14 types)

1. ID Proof
2. PAN Card
3. Address Proof
4. Bank Document
5. Passport Photo
6. Offer Letter
7. Employer Proof
8. Academic Certificates
9. Police Verification
10. NDA Signed
11. Rule Book Acknowledgment
12. Travel Policy Acknowledgment
13. Terms & Conditions Signed
14. Signature

### 🔧 Configuration Files

- **Credentials:** `.env` file
- **Filesystem Config:** `config/filesystems.php` (disk: `s3`)
- **Controllers:**
  - `app/Http/Controllers/Onboarding/StaffOnboardingController.php`
  - `app/Http/Controllers/EmployeeDocumentController.php`

### 🚀 Quick Setup

1. Copy `.env.example` to `.env`
2. Add your AWS credentials
3. Run `php artisan config:clear`
4. Test document upload

### ⚠️ Important Notes

- Never commit `.env` file to version control
- Use IAM roles instead of access keys in production (recommended)
- Enable S3 bucket versioning for backup
- Set up lifecycle policies to manage storage costs
