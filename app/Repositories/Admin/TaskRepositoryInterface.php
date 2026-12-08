<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface TaskRepositoryInterface
{
    public function getTasks(Request $request);
    public function getEmployees();
    public function createTasks(Request $request);
    public function createPerformanceTask(Request $request);
    public function updateTask($id, Request $request);
    public function updateAssignment($id, Request $request);
    public function reassignTask($id, Request $request);
    public function deleteTask($taskId);
    public function approveTask($id, $approveStatus);
}

