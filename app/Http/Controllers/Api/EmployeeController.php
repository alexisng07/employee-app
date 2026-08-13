<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    /**
     * GET /api/employees
     * Supports: search, department, status, sort_by, sort_dir, per_page, page
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $perPage = $perPage > 0 && $perPage <= 100 ? $perPage : 10;

        $sortBy = in_array($request->input('sort_by'), ['name', 'department', 'position', 'hire_date', 'salary'])
            ? $request->input('sort_by')
            : 'name';
        $sortDir = $request->input('sort_dir') === 'desc' ? 'desc' : 'asc';

        $employees = Employee::filter($request->only(['search', 'department', 'status']))
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $employee = Employee::create($data);

        return response()->json($employee, 201);
    }

    public function show(Employee $employee)
    {
        return response()->json($employee);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee->id);
        $employee->update($data);

        return response()->json($employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json(['message' => 'Employee deleted successfully']);
    }

    /**
     * GET /api/employees/export/csv
     * Streams a CSV honoring the same search/filter params as index().
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $employees = Employee::filter($request->only(['search', 'department', 'status']))
            ->orderBy('name')
            ->get();

        $filename = 'employees_' . now()->format('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($employees) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Employee Code', 'Name', 'Email', 'Phone',
                'Department', 'Position', 'Salary', 'Hire Date', 'Status',
            ]);

            foreach ($employees as $employee) {
                fputcsv($handle, [
                    $employee->employee_code,
                    $employee->name,
                    $employee->email,
                    $employee->phone,
                    $employee->department,
                    $employee->position,
                    $employee->salary,
                    $employee->hire_date->format('Y-m-d'),
                    $employee->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code,' . $ignoreId],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employees,email,' . $ignoreId],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['required', 'string', 'max:100'],
            'position' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'numeric', 'min:0'],
            'hire_date' => ['required', 'date'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
