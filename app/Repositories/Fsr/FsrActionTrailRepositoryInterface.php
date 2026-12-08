<?php
namespace App\Repositories\Fsr;

interface FsrActionTrailRepositoryInterface
{
    public function storeActionTrail(array $data);
}