<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;
use App\Models\AdminUser;

interface AccessRepositoryInterface
{
    public function getAll(Request $request);

    public function getCreateData();

    public function store(Request $request);

    public function show(AdminUser $user);

    public function update(Request $request, AdminUser $user);

    public function bulkUpdate(Request $request);

    public function delete(AdminUser $user);
}