<?php

namespace App\Repositories\Admin;

interface WhatsAppTemplateSettingInterface
{

    public function statusUpdate(int $id, string $status);
   
    public function getAll();

    public function store(array $data);

    public function update(int $id, array $data);

    public function delete(int $id, string $type);

    public function findById(int $id);

    public function updateStatus(int $id, string $status, string $type);
}