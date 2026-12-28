<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->query();

        $sort = $query['sort'] ?? 'name';
        $direction = $query['direction'] ?? 'asc';

        $search = $query['q'] ?? '';
        $search = is_string($search) ? trim($search) : '';

        $companyId = filter_var(
            $query['company'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (! in_array($sort, ['name', 'email'], true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $contactsQuery = Contact::with('company');

        if ($companyId) {
            $contactsQuery->where('company_id', $companyId);
        }

        if ($search !== '') {
            $pattern = "%{$search}%";

            $contactsQuery->where(function ($query) use ($pattern) {
                $query->where('name', 'like', $pattern)
                    ->orWhere('email', 'like', $pattern)
                    ->orWhere('phone', 'like', $pattern);
            });
        }

        $contacts = $contactsQuery
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate(10)
            ->appends([
                'company' => $companyId ?: null,
                'q' => $search !== '' ? $search : null,
                'sort' => $sort,
                'direction' => $direction,
            ]);

        return view('contacts.index', [
            'contacts' => $contacts,
            'companies' => $this->companyOptions(),
            'companyId' => $companyId,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create(): View
    {
        return view('contacts.create', [
            'contact' => new Contact(),
            'companies' => $this->companyOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $contact = Contact::create($this->validatedData($request));

        return to_route('contacts.show', $contact)
            ->with('success', 'Contact created.');
    }

    public function show(Contact $contact): View
    {
        $contact->load('company');

        return view('contacts.show', [
            'contact' => $contact
        ]);
    }

    public function edit(Contact $contact): View
    {
        return view('contacts.create', [
            'contact' => $contact,
            'companies' => $this->companyOptions(),
        ]);
    }

    public function update(
        Request $request,
        Contact $contact
    ): RedirectResponse {
        $contact->update($this->validatedData($request));

        return to_route('contacts.show', $contact)
            ->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('contacts.index')
            ->with('success', 'Contact deleted.');
    }

    private function companyOptions(): Collection
    {
        return Company::orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name']);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'company_id' => [
                'nullable',
                'integer',
                'exists:companies,id'
            ],
        ]);
    }
}
