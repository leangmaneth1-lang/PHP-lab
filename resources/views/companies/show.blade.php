@extends('layouts.main')

@section('content')

<main class="py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">
                <h1 class="text-xl font-semibold">Company Details</h1>
            </div>

            <div class="p-5">

                @if (session('success'))
                    <p role="status" class="mb-4 rounded bg-green-50 p-3 text-green-800">
                        {{ session('success') }}
                    </p>
                @endif

                <dl>
                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Name</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $company->name }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Email</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $company->email }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Address</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $company->address ?? '—' }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Website</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $company->website ?? '—' }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Linked contacts</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            <a class="text-blue-700 hover:underline"
                                href="{{ route('contacts.index', ['company' => $company->id]) }}">
                                {{ $company->contacts_count }}
                            </a>
                        </dd>
                    </div>
                </dl>

                <hr class="my-5 border-gray-200">

                <p class="mb-4 text-sm text-red-700">
                    Deleting this company also deletes its linked contacts.
                </p>

                <div class="flex flex-wrap gap-2">

                    <a class="rounded-md border border-cyan-700 px-3 py-2 text-sm text-cyan-800 hover:bg-cyan-50"
                        href="{{ route('companies.edit', $company) }}">
                        Edit
                    </a>

                    <form method="POST"
                        action="{{ route('companies.destroy', $company) }}"
                        onsubmit="return confirm('Delete this company and all its linked contacts?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-md border border-red-600 px-3 py-2 text-sm text-red-600 hover:bg-red-600 hover:text-white">
                            Delete
                        </button>
                    </form>

                    <a class="rounded-md border border-gray-500 px-3 py-2 text-sm text-gray-600 hover:bg-gray-600 hover:text-white"
                        href="{{ route('companies.index') }}">
                        Back to companies
                    </a>

                </div>

            </div>
        </div>
    </div>
</main>

@endsection