<?php
namespace App\Repositories\Admin;

interface ActionTrailRepositoryInterface
{
    public function storeActionTrail(array $data);
}