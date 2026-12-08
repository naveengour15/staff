<?php

namespace App\Imports;

use App\Models\WhatsAppTemplateSetting;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WhatsAppTemplateImport implements ToCollection, WithHeadingRow
{
    protected $tenantId;

    public function __construct($tenantId)
    {
        $this->tenantId = $tenantId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Check if essential fields are present to skip empty rows
            if (!isset($row['template_name']) || !isset($row['template_code'])) {
                continue;
            }
            
            $data = $row['data'] ?? null;
            if ($data && is_string($data)) {
                $decoded = json_decode($data, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data = $decoded;
                }
            }

            WhatsAppTemplateSetting::updateOrCreate(
                [
                    'tenant_id' => $this->tenantId,
                    'template_code' => $row['template_code'],
                ],
                [
                    'template_name' => $row['template_name'],
                    'language_code' => $row['language_code'] ?? null,
                    'phone_no' => $row['phone_no'] ?? null,
                    'data' => $data,
                    'description' => $row['description'] ?? null,
                    'status' => $row['status'] ?? 'active',
                    'type' => $row['type'] ?? null,
                    'average_cost' => $row['average_cost'] ?? 0,
                ]
            );
        }
    }
}
