<?php

namespace App\Repositories\Admin;

use App\Repositories\Admin\EmployeeRepositoryInterface;
use App\Models\Employee;
use App\Models\Appraisal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function getAllEmployees()
    {
        return Employee::latest()->paginate(20);
    }

    public function createEmployee(Request $request)
    {
        try {

            $employee = Employee::create($request->all());

            Log::info('Employee Created Successfully', [
                'employee_id' => $employee->id,
                'created_by' => auth()->id(),
            ]);

            return [
                'success' => true,
                'message' => 'Employee created successfully.',
                'data' => $employee
            ];

        } catch (\Throwable $e) {

            Log::error('Employee Create Failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function updateEmployee(Request $request, Employee $employee)
    {
        try {

            $employee->update($request->all());

            Log::info('Employee Updated Successfully', [
                'employee_id' => $employee->id,
                'updated_by' => auth()->id(),
            ]);

            return [
                'success' => true,
                'message' => 'Employee updated successfully.'
            ];

        } catch (\Throwable $e) {

            Log::error('Employee Update Failed', [
                'employee_id' => $employee->id,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function deleteEmployee(Employee $employee)
    {
        try {

            $employee->delete();

            Log::info('Employee Deleted Successfully', [
                'employee_id' => $employee->id,
                'deleted_by' => auth()->id(),
            ]);

            return [
                'success' => true,
                'message' => 'Employee deleted successfully.'
            ];

        } catch (\Throwable $e) {

            Log::error('Employee Delete Failed', [
                'employee_id' => $employee->id,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function saveAppraisal(Request $request)
    {
        try {

            $validated = $request->validate([

                'employee_id' => 'required|exists:employees,id',
                'current_salary' => 'required|numeric',
                'new_salary' => 'required|numeric',
                'effective_month' => 'required',
                'status' => 'required|in:Pending,Approved,Rejected'

            ]);

            $validated['effective_date'] =
                $validated['effective_month'] . '-01';

            unset($validated['effective_month']);

            $appraisal = Appraisal::create($validated);

            Log::info('Appraisal Saved Successfully', [
                'appraisal_id' => $appraisal->id,
            ]);

            return [
                'success' => true,
                'message' => 'Appraisal saved successfully!'
            ];

        } catch (ValidationException $e) {

            Log::warning('Validation Failed', [
                'errors' => $e->errors(),
            ]);

            return [
                'success' => false,
                'errors' => $e->errors()
            ];

        } catch (\Throwable $e) {

            Log::error('Appraisal Save Failed', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function destroyAppraisal($id)
    {
        try {

            $appraisal = Appraisal::findOrFail($id);

            $appraisal->delete();

            Log::info('Appraisal Deleted Successfully', [
                'appraisal_id' => $id,
            ]);

            return [
                'success' => true,
                'message' => 'Appraisal deleted successfully.'
            ];

        } catch (ModelNotFoundException $e) {

            Log::warning('Appraisal Not Found', [
                'appraisal_id' => $id,
            ]);

            return [
                'success' => false,
                'message' => 'Appraisal not found.'
            ];

        } catch (\Throwable $e) {

            Log::error('Appraisal Delete Failed', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function updateOfferDeadline(Request $request, $id)
    {
        try {

            $employee = Employee::findOrFail($id);

            $validated = $request->validate([
                'offer_deadline' => 'required|date'
            ]);

            $employee->offer_deadline =
                $validated['offer_deadline'];

            $employee->save();

            Log::info('Offer Deadline Updated', [
                'employee_id' => $employee->id,
            ]);

            return [
                'success' => true,
                'message' => 'Offer deadline updated successfully.',
                'date' => $employee->offer_deadline
            ];

        } catch (ValidationException $e) {

            return [
                'success' => false,
                'errors' => $e->errors()
            ];

        } catch (\Throwable $e) {

            Log::error('Offer Deadline Update Failed', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}