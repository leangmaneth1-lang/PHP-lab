@extends('layouts.main')

@section('content')

@php
    $nameDirection = 'asc';
    $emailDirection = 'asc';

    if ($sort === 'name' && $direction === 'asc') {
        $nameDirection = 'desc';
    }

    if ($sort === 'email' && $direction === 'asc') {
        $emailDirection = 'desc';
    }
@endphp

<main class="py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-xl font-semibold">All Contacts</h1>

                    <a href="{{ route('contacts.create') }}"
                        class="rounded-md border border-blue-600 bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Add New
                    </a>
                </div>
            </div>

            <div class="p-5">

                @if (session('success'))
                    <p role="status" class="mb-4 rounded bg-green-50 p-3 text-green-800">
                        {{ session('success') }}
                    </p>
                @endif

                @include('contacts._company-filter')

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse whitespace-nowrap text-left text-sm [&_tbody_tr:nth-child(odd)]:bg-gray-50 [&_tbody_tr:hover]:bg-gray-100">

                        <thead class="bg-gray-100 text-gray-800">
                            <tr>
                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
                                    #
                                </th>

                                <th scope="col"
                                    class="border-b border-gray-200 px-3 py-3 font-semibold"
                                    @if ($sort === 'name')
                                        aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}"
                                    @endif>

                                    <a class="text-blue-700 hover:underline"
                                        href="{{ route('contacts.index', [
                                            'company' => $companyId ?: null,
                                            'q' => $search !== '' ? $search : null,
                                            'sort' => 'name',
                                            'direction' => $nameDirection,
                                        ]) }}">
                                        Name

                                        @if ($sort === 'name')
                                            <span aria-hidden="true">
                                                {{ $direction === 'asc' ? '↑' : '↓' }}
                                            </span>
                                        @endif
                                    </a>
                                </th>

                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
                                    Gender
                                </th>

                                <th scope="col"
                                    class="border-b border-gray-200 px-3 py-3 font-semibold"
                                    @if ($sort === 'email')
                                        aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}"
                                    @endif>

                                    <a class="text-blue-700 hover:underline"
                                        href="{{ route('contacts.index', [
                                            'company' => $companyId ?: null,
                                            'q' => $search !== '' ? $search : null,
                                            'sort' => 'email',
                                            'direction' => $emailDirection,
                                        ]) }}">
                                        Email

                                        @if ($sort === 'email')
                                            <span aria-hidden="true">
                                                {{ $direction === 'asc' ? '↑' : '↓' }}
                                            </span>
                                        @endif
                                    </a>
                                </th>

                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
                                    Phone
                                </th>

                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
                                    Company
                                </th>

                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($contacts as $contact)
                                @include('contacts._contact', ['contact' => $contact])
                            @empty
                                @include('contacts._empty')
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{ $contacts->links() }}

            </div>
        </div>
    </div>
</main>

@endsection