<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class VisitsExport implements FromCollection, WithHeadings
{
    protected $visits;

    public function __construct($visits)
    {
        $this->visits = $visits;
    }


    public function collection()
    {
        return $this->visits->map(function ($visit) {

            return [
                'Visit BY ' => $visit->staff->full_name ?? '',
                'Date & Time' => Carbon::parse($visit->created_at)
                    ->format('d M Y, h:i A'),

                'Shop / Client Name' => $visit->shopname ?? '-',

                 'Mobile Number' => $visit->mobile_number ?? '-',

                'Short Note' => $visit->short_note ?? '-',

                'Location' => $visit->address ?? '-',
            ];

        });
    }


    public function headings(): array
    {
        return [
            'Visit By', 
            'Date & Time',
            'Shop / Client Name',
            'Mobile Number',
            'Short Note',
            'Location'
        ];
    }
}