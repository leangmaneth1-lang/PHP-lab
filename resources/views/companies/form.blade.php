@extends('layouts.main')

@section('content')

@php($editing = $company->exists)

<main class="py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">
                <h1 class="text-xl font-semibold">
                    {{ $editing ? 'Edit Company' : 'Add Company' }}
                </h1>
            </div>

            <div class="p-5">
                <form method="POST"
                    class="space-y-4"
                    action="{{ $editing ? route('companies.update', $company) : route('companies.store') }}">

                    @csrf

                    @if ($editing)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="name" class="mb-1 block font-medium">
                            Name
                        </label>

                        <input id="name" name="name" type="text"
                            value="{{ old('name', $company->name) }}"
                            maxlength="255" required
                            class="w-full rounded border border-gray-300 px-3 py-2">

                        @error('name')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block font-medium">
                            Email
                        </label>

                        <input id="email" name="email" type="email"
                            value="{{ old('email', $company->email) }}"
                            maxlength="255" required
                            class="w-full rounded border border-gray-300 px-3 py-2">

                        @error('email')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="mb-1 block font-medium">
                            Address
                        </label>

                        <input id="address" name="address" type="text"
                            value="{{ old('address', $company->address) }}"
                            maxlength="255"
                            class="w-full rounded border border-gray-300 px-3 py-2">

                        @error('address')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="website" class="mb-1 block font-medium">
                            Website
                        </label>

                        <input id="website" name="website" type="url"
                            value="{{ old('website', $company->website) }}"
                            maxlength="255"
                            class="w-full rounded border border-gray-300 px-3 py-2">

                        @error('website')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="rounded bg-blue-700 px-3 py-2 text-white">
                        Save Company
                    </button>

                    <a class="ml-2 text-blue-700 hover:underline"
                        href="{{ route('companies.index') }}">
                        Cancel
                    </a>

                </form>
            </div>

        </div>
    </div>
</main>

@endsection