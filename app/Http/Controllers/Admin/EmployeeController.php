<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', '');
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        // ✅ Whitelist sorting (security)
        $allowedSorts = ['first_name', 'last_name', 'email', 'phone', 'company', 'created_at'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
            $dir = 'desc';
        }

        // Base query
        $query = Employee::query()->with('company');

        // Search
        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })->orWhereHas('company', function ($c) use ($q) {
                $c->where('name', 'like', "%{$q}%");
            });
        }

        // Sorting
        if ($sort === 'company') {
            // Order by company name safely (left join)
            $query->leftJoin('companies', 'employees.company_id', '=', 'companies.id')
                ->select('employees.*')
                ->orderBy('companies.name', $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        $employees = $query
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'q', 'sort', 'dir'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('admin.employees.create', compact('companies'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = $request->validated();
        Employee::create($data);

        return redirect()->route('admin.employees.index')
            ->with('success', __('admin.saved_successfully'));
    }

    public function show(Employee $employee)
    {
        $employee->load('company');
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::orderBy('name')->get();
        return view('admin.employees.edit', compact('employee', 'companies'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $data = $request->validated();
        $employee->update($data);

        return redirect()->route('admin.employees.index')
            ->with('success', __('admin.updated_successfully'));
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', __('admin.deleted_successfully'));
    }
}
