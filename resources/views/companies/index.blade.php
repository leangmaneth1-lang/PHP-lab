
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
                    <h1 class="text-xl font-semibold">All Companies</h1>

                    <a href="{{ route('companies.create') }}"
                        class="inline-flex items-center justify-center gap-1 rounded-md border px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-blue-600 bg-blue-600 text-white hover:bg-blue-700">
                        Add Company
                    </a>
                </div>
            </div>

            <div class="p-5">
                @if (session('success'))
                    <p role="status" class="mb-4 rounded bg-green-50 p-3 text-green-800">
                        {{ session('success') }}
                    </p>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse whitespace-nowrap text-left text-sm [&_tbody_tr:nth-child(odd)]:bg-gray-50 [&_tbody_tr:hover]:bg-gray-100">
                        <thead class="bg-gray-100 text-gray-800">
                            <tr>
                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">#</th>

                                <th scope="col" class="border-b border-gray-200 px-3 py-3 font-semibold"
                                    @if ($sort === 'name') aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                    <a class="text-blue-700 hover:underline" href="{{ route('companies.index', [
                                        'sort' => 'name',
                                        'direction' => $nameDirection,
                                    ]) }}">
                                        Name
                                        @if ($sort === 'name')
                                            <span aria-hidden="true">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </a>
                                </th>

                                <th scope="col" class="border-b border-gray-200 px-3 py-3 font-semibold"
                                    @if ($sort === 'email') aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                    <a class="text-blue-700 hover:underline" href="{{ route('companies.index', [
                                        'sort' => 'email',
                                        'direction' => $emailDirection,
                                    ]) }}">
                                        Email
                                        @if ($sort === 'email')
                                            <span aria-hidden="true">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </a>
                                </th>

                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">Address</th>
                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">Website</th>
                                <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($companies as $company)
                                @include('companies._company', ['company' => $company])
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-gray-500">
                                        No companies found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $companies->links() }}
            </div>
        </div>
    </div>
</main>
@endsection
