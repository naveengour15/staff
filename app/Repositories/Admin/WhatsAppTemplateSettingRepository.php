<?php

namespace App\Repositories\Admin;

use Illuminate\Support\Facades\Log;
use App\Models\WhatsAppTemplateSetting;
use App\Models\electronic\ElectronicWhatsAppTemplateSetting;
use App\Models\restaurant\RestaurantWhatsAppTemplateSetting;
use App\Models\appointments\AppointmentWhatsAppTemplateSetting;
use App\Repositories\Admin\WhatsAppTemplateSettingInterface;

class WhatsAppTemplateSettingRepository implements WhatsAppTemplateSettingInterface
{
    private function getModelByType($type)
    {
 
        switch ($type) {

            case 'electronic':
                return new ElectronicWhatsAppTemplateSetting();

            case 'resturant':
                return new RestaurantWhatsAppTemplateSetting();

            case 'appointment':
                return new AppointmentWhatsAppTemplateSetting();

            default:
                return new WhatsAppTemplateSetting();
        }
    }

    public function getAll($filters = [], $limit = 10)
    {
        $query = WhatsAppTemplateSetting::query();

        if (!empty($filters['template_id'])) {
            $query->where('id', $filters['template_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($limit);
    }
    public function findById(int $id)
    {
        return WhatsAppTemplateSetting::findOrFail($id);
    }

    public function store(array $requestData)
    {
       
        try {

            $model = $this->getModelByType($requestData['type'] ?? 'staff');

            $data = [];

            if (
                isset($requestData['parameter_name']) &&
                isset($requestData['parameter_value'])
            ) {
                foreach ($requestData['parameter_name'] as $index => $name) {

                    $data[] = [
                        'name' => $name,
                        'value' => $requestData['parameter_value'][$index] ?? ''
                    ];
                }
            }

            $templateCode = 'CHALO_' . strtoupper(
                trim(str_replace(' ', '_', $requestData['template_name']))
            );

            return $model->create([
                'template_code' => $templateCode,
                'template_name' => $requestData['template_name'],
                'language_code' => $requestData['language_code'],
                'phone_no' => $requestData['phone_no'],
                'data' => json_encode($data),
                'description' => $requestData['description'] ?? null,
                'type' => $requestData['type_template'],
                'average_cost' => $requestData['average_cost'] ?? null,
            ]);

        } catch (\Throwable $e) {

            Log::error($e->getMessage());

            return false;
        }
    }

    public function update(int $id, array $requestData)
    {
        try {

            $model = $this->getModelByType($requestData['type'] ?? 'staff');

            $template = $model->findOrFail($id);

            $data = [];

            foreach ($requestData['parameter_name'] as $index => $name) {

                $data[] = [
                    'name' => $name,
                    'value' => $requestData['parameter_value'][$index] ?? ''
                ];
            }

            $template->update([
                'template_name' => $requestData['template_name'],
                'language_code' => $requestData['language_code'],
                'phone_no' => $requestData['phone_no'],
                'data' => json_encode($data),
                'description' => $requestData['description'] ?? null,
                'type' => $requestData['type_template'],
               'average_cost' => $requestData['average_cost'] ?? null,
            ]);

            return $template;

        } catch (\Throwable $e) {

            Log::error($e->getMessage());

            return false;
        }
    }


    public function statusUpdate(int $id, string $status)
    {
        try {

            $template = WhatsAppTemplateSetting::findOrFail($id);

            $updated = $template->update([
                'status' => $status
            ]);

            return $updated;

        } catch (\Throwable $e) {

            Log::error('Failed to Update WhatsApp Template Status', [
                'template_id' => $id,
                'status' => $status,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return false;
        }
    }

    public function updateStatus(int $id, string $status, string $type)
    {
        $model = $this->getModelByType($type);

        $template = $model->findOrFail($id);

        return $template->update([
            'status' => $status
        ]);
    }

    public function delete(int $id, string $type)
    {
        $model = $this->getModelByType($type);

        $template = $model->findOrFail($id);

        return $template->delete();
    }


}