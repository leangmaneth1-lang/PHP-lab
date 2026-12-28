<form method="GET" action="{{ route('contacts.index') }}">

    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="direction" value="{{ $direction }}">

    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-12">

        <div class="md:col-span-6">
            @include('contacts._company-selection')
        </div>

        <div class="md:col-span-6">
            <div class="flex items-stretch gap-2">

                <input
                    type="search"
                    id="contact-search-query"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search name, email, or phone..."
                    aria-label="Search contacts"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                >

                <a href="{{ route('contacts.index', [
                    'sort' => $sort,
                    'direction' => $direction
                ]) }}"
                    class="rounded-md border border-gray-500 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">
                    Reset
                </a>

                <button type="submit"
                    class="rounded-md border border-blue-600 bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                    Search
                </button>

            </div>
        </div>

    </div>

</form>