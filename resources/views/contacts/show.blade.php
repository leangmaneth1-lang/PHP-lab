
@extends('layouts.main')

@section('content')

<main class="py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">
                <h1 class="text-xl font-semibold">Contact Details</h1>
            </div>

            <div class="p-5">

                @if (session('success'))
                    <p role="status" class="mb-4 rounded bg-green-50 p-3 text-green-800">
                        {{ session('success') }}
                    </p>
                @endif

                <dl>
                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Full Name</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $contact->name }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Gender</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $contact->gender ?? '—' }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Email</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $contact->email ?? '—' }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Phone</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            {{ $contact->phone ?? '—' }}
                        </dd>
                    </div>

                    <div class="mb-2 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <dt class="md:col-span-3 py-2 font-medium">Company</dt>
                        <dd class="min-w-0 py-2 text-gray-600 md:col-span-9">
                            @if ($contact->company)
                                <a class="text-blue-700 hover:underline"
                                    href="{{ route('companies.show', $contact->company) }}">
                                    {{ $contact->company->name }}
                                </a>
                            @else
                                No company
                            @endif
                        </dd>
                    </div>
                </dl>

                <hr class="my-5 border-gray-200">

                <div class="flex flex-wrap gap-2">

                    <a class="rounded-md border border-cyan-700 px-3 py-2 text-sm text-cyan-800 hover:bg-cyan-50"
                        href="{{ route('contacts.edit', $contact) }}">
                        Edit
                    </a>

                    <form method="POST"
                        action="{{ route('contacts.destroy', $contact) }}"
                        onsubmit="return confirm('Delete this contact?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-md border border-red-600 px-3 py-2 text-sm text-red-600 hover:bg-red-600 hover:text-white">
                            Delete
                        </button>
                    </form>

                    <a class="rounded-md border border-gray-500 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100"
                        href="{{ route('contacts.index') }}">
                        Back to contacts
                    </a>

                </div>

            </div>
        </div>
    </div>
</main>

@endsection
