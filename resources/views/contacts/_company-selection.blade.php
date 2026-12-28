<select
    aria-label="Filter by company"
    id="contact-company-filter"
    name="company"
    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

    <option value="">All Companies</option>

    @foreach ($companies as $company)
        <option
            value="{{ $company->id }}"
            @selected((string) $companyId === (string) $company->id)>
            {{ $company->name }}
        </option>
    @endforeach

</select>