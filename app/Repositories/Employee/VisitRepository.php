<?php

namespace App\Repositories\Employee;

use App\Models\TodayVisit;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class VisitRepository implements VisitRepositoryInterface
{
    // ─────────────────────────────────────────
    // 🔹 API 1: Get Visits List (With Optional Date Filter)
    // ─────────────────────────────────────────
    public function getVisitsByEmployee(int $employeeId, ?string $fromDate = null, ?string $toDate = null): array
    {
        try {
            $query = TodayVisit::where('staff_id', $employeeId);

            if ($fromDate && $toDate) {
                $query->whereBetween('created_at', [
                    Carbon::parse($fromDate)->startOfDay(),
                    Carbon::parse($toDate)->endOfDay(),
                ]);
            }

            $visits = $query->latest()->get();

            $transformedVisits = $visits->map(fn($visit) => [
                'id' => (int) $visit->id,
                'staff_id' => (int) $visit->staff_id,
                'shopname' => $visit->shopname,
                'mobile_number' => $visit->mobile_number,
                'short_note' => $visit->short_note,
                'photo_path' => $visit->photo_path,
                'photo_url' => $this->getPhotoUrl($visit->photo_path),
                'latitude' => $visit->latitude,
                'longitude' => $visit->longitude,
                'address' => $visit->address,
                'created_at' => $visit->created_at->format('Y-m-d H:i:s'),
                'created_at_formatted' => $visit->created_at->format('d M Y, h:i A'),
                'updated_at' => $visit->updated_at?->format('Y-m-d H:i:s'),
            ])->values()->all();

            return [
                'visits' => $transformedVisits,
                'total_count' => count($transformedVisits),
                'filter' => ['from_date' => $fromDate, 'to_date' => $toDate]
            ];

        } catch (\Exception $e) {
            Log::error('VisitRepository::getVisitsByEmployee Error', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage()
            ]);
            return ['visits' => [], 'total_count' => 0, 'filter' => ['from_date' => $fromDate, 'to_date' => $toDate], 'error' => 'Server error'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Add Today Visit (With Image Upload)
    // ─────────────────────────────────────────
    public function addTodayVisit(int $employeeId, array $data): array
    {
        try {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId = $employee->tenant_id;

            // 🔹 Handle Image Upload
            $photoPath = null;
            if (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
                $photoPath = $this->uploadVisitPhoto($data['photo'], $employee->id);
                if (!$photoPath && !empty($data['require_photo'])) {
                    return ['success' => false, 'error' => 'Failed to upload photo', 'code' => 'PHOTO_UPLOAD_FAILED'];
                }
            }

            // 🔹 Create Visit Record
            $visit = TodayVisit::create([
                'tenant_id' => $employee->tenant_id ?? null,
                'staff_id' => $employeeId,
                'shopname' => $data['shopname'],
                'mobile_number' => $data['mobile_number'],
                'short_note' => $data['short_note'] ?? null,
                'photo_path' => $photoPath,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            return [
                'success' => true,
                'visit' => [
                    'id' => (int) $visit->id,
                    'tenant_id' => (int) $visit->tenant_id,
                    'shopname' => $visit->shopname,
                    'mobile_number' => $visit->mobile_number,
                    'short_note' => $visit->short_note,
                    'photo_path' => $visit->photo_path,
                    'photo_url' => $this->getPhotoUrl($visit->photo_path),
                    'address' => $visit->address,
                    'latitude' => $visit->latitude,
                    'longitude' => $visit->longitude,
                    'created_at' => $visit->created_at->format('Y-m-d H:i:s'),
                    'created_at_formatted' => $visit->created_at->format('d M Y, h:i A'),
                ]
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('VisitRepository::addTodayVisit DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('VisitRepository::addTodayVisit Error', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to submit visit', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Private Helper: Upload Visit Photo (S3 or Local)
    // ─────────────────────────────────────────
    private function uploadVisitPhoto(\Illuminate\Http\UploadedFile $file, int $employeeId): ?string
    {
        try {
            // Validate extension
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                return null;
            }

            // Validate size (max 10MB)
            if ($file->getSize() > 10 * 1024 * 1024) {
                return null;
            }

            // Generate filename (same pattern as web)
            $filename = 'visit-photos/' . uniqid() . '_emp_' . $employeeId . '.' . $ext;

            // Upload
            if (config('filesystems.disks.s3.bucket')) {
                Storage::disk('s3')->put($filename, file_get_contents($file->getRealPath()), ['visibility' => 'public']);
            } else {
                Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            }

            return $filename;

        } catch (\Exception $e) {
            Log::error('Visit Photo Upload Failed', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Private Helper: Get Photo URL (S3 or Local)
    // ─────────────────────────────────────────
    private function getPhotoUrl(?string $photoPath): ?string
    {
        if (!$photoPath) return null;
        
        try {
            return config('filesystems.disks.s3.bucket')
                ? Storage::disk('s3')->url($photoPath)
                : Storage::url($photoPath);
        } catch (\Exception $e) {
            Log::error('Photo URL Generation Error', ['path' => $photoPath, 'error' => $e->getMessage()]);
            return null;
        }
    }
}