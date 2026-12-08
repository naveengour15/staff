<?php

namespace App\Exports;

use App\Models\WhatsAppTemplateSetting;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WhatsAppTemplateExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return WhatsAppTemplateSetting::where('tenant_id', 1)->get();
    }

    public function headings(): array
    {
        return [
            'Template Name',
            'Template Code',
            'Language Code',
            'Phone No',
            'Data',
            'Description',
            'Status',
            'Type',
            'Average Cost',
        ];
    }

    public function map($row): array
    {
        return [
            $row->template_name,
            $row->template_code,
            $row->language_code,
            $row->phone_no,
            is_array($row->data) ? json_encode($row->data) : $row->data,
            $row->description,
            $row->status,
            $row->type,
            $row->average_cost,
        ];
    }
}
