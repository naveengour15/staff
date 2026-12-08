<?php

namespace App\Repositories\Admin;


interface WhatsAppReporitoryInterface
{
    public function sendWhatsAppMessage(string $mobileNumber, string $templateName, array $bodyParameters = [], array $buttonParameters = [], $tenant = null);

    public function sendWhatsAppMessageFSR($customer);
}