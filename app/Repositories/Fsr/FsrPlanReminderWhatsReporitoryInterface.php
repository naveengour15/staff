<?php

namespace App\Repositories\Fsr;


interface FsrPlanReminderWhatsReporitoryInterface
{
    public function sendWhatsAppMessage(string $mobileNumber, string $templateName, array $bodyParameters = [], array $buttonParameters = [], $tenant = null);

    public function sendWhatsAppMessageFSR($customer);
}