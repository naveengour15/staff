<?php

namespace App\Repositories\Admin;

interface CustomerRepositoryInterface
{
   // public function all();

    public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc');

   
    // public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc');

   
    // public function find($id);

  
    // public function create(array $data);

   
    // public function update($id, array $data);

    // public function delete($id);
}
