<?php

namespace App\Repositories\Admin;

/**
 * Interface ClientRepositoryInterface
 * @package App\Repositories\Admin
 */
interface ClientRepositoryInterface
{
    /**
     * Get all clients.
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all();

    /**
     * Get paginated clients with filters and sorting.
     */
    public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc');

    /**
     * Get filtered clients for export.
     */
    public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc');

    /**
     * Find a client by ID.
     * @param int|string $id
     * @return \App\Models\Client
     */
    public function find($id);

    /**
     * Create a new client.
     * @param array $data
     * @return \App\Models\Client
     */
    public function create(array $data);

    /**
     * Update an existing client.
     * @param int|string $id
     * @param array $data
     * @return \App\Models\Client
     */
    public function update($id, array $data);

    /**
     * Delete a client.
     * @param int|string $id
     * @return bool
     */
    public function delete($id);
}
