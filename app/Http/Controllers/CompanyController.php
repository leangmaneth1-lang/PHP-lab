<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->query();
        $sort = $query['sort'] ?? 'name';
        $direction = $query['direction'] ?? 'asc';

        if (! in_array($sort, ['name', 'email'], true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $companies = Company::query()
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate(5)
            ->appends([
                'sort' => $sort,
                'direction' => $direction,
            ]);

        return view('companies.index', [
            'companies' => $companies,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create(): View
    {
        return view('companies.form', [
            'company' => new Company()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $company = Company::create($this->validatedData($request));

        return to_route('companies.show', $company)
            ->with('success', 'Company created.');
    }

    public function show(Company $company): View
    {
        $company->loadCount('contacts');

        return view('companies.show', [
            'company' => $company
        ]);
    }

    public function edit(Company $company): View
    {
        return view('companies.form', [
            'company' => $company
        ]);
    }

    public function update(
        Request $request,
        Company $company
    ): RedirectResponse {
        $company->update($this->validatedData($request, $company));

        return to_route('companies.show', $company)
            ->with('success', 'Company updated.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return to_route('companies.index')
            ->with('success', 'Company deleted.');
    }

    private function validatedData(
        Request $request,
        ?Company $company = null
    ): array {
        $uniqueEmail = Rule::unique('companies', 'email');

        if ($company !== null) {
            $uniqueEmail->ignore($company);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                $uniqueEmail
            ],
        ]);
    }
}
