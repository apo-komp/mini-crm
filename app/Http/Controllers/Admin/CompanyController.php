<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Mail\NewCompanyCreated;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', '');
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['name', 'email', 'website', 'created_at'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
            $dir = 'desc';
        }

        $companies = Company::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('website', 'like', "%{$q}%");
                });
            })
            // ✅ Deterministic sorting: breaks ties (important for SQLite tests where created_at can be identical)
            ->orderBy($sort, $dir)
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.companies.index', compact('companies', 'q', 'sort', 'dir'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company = Company::create($data);

        // Email notification (SAFE: will NEVER break CRUD if mail is not configured)
        try {
            $to = config('mail.from.address');
            $mailer = config('mail.default');

            if (!empty($to) && !empty($mailer)) {
                Mail::to($to)->send(new NewCompanyCreated($company));
            }
        } catch (\Throwable $e) {
            // intentionally ignore (no breaking changes)
        }

        return redirect()->route('admin.companies.index')
            ->with('success', __('admin.saved_successfully'));
    }

    public function show(Company $company)
    {
        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company->update($data);

        return redirect()->route('admin.companies.index')
            ->with('success', __('admin.updated_successfully'));
    }

    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()->route('admin.companies.index')
            ->with('success', __('admin.deleted_successfully'));
    }
}
