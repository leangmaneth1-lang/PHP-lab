@extends('layouts.main')

@section('content')

@php
    $editing = $contact->exists;
    $selectedGender = old('gender', $contact->gender);
    $genderOptions = ['Female', 'Male'];

    if (
        is_string($selectedGender) &&
        $selectedGender !== '' &&
        ! in_array($selectedGender, $genderOptions, true)
    ) {
        $genderOptions[] = $selectedGender;
    }
@endphp

<main class="py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">
                <h1 class="text-xl font-semibold">
                    {{ $editing ? 'Edit Contact' : 'Add New Contact' }}
                </h1>
            </div>

            <form class="p-5" method="POST"
                action="{{ $editing ? route('contacts.update', $contact) : route('contacts.store') }}">

                @csrf

                @if ($editing)
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label for="fullname" class="mb-1 block font-medium">
                        Name
                    </label>

                    <input
                        id="fullname"
                        name="name"
                        type="text"
                        autocomplete="name"
                        required
                        maxlength="255"
                        value="{{ old('name', $contact->name) }}"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2">

                    @error('name')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="gender" class="mb-1 block font-medium">
                        Gender
                    </label>

                    <select id="gender" name="gender"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2">

                        <option value="">Select Gender</option>

                        @foreach ($genderOptions as $gender)
                            <option value="{{ $gender }}"
                                @selected($selectedGender === $gender)>
                                {{ $gender }}
                            </option>
                        @endforeach

                    </select>

                    @error('gender')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="mb-1 block font-medium">
                        Email
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        maxlength="255"
                        value="{{ old('email', $contact->email) }}"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2">

                    @error('email')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="mb-1 block font-medium">
                        Phone
                    </label>

                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        maxlength="255"
                        value="{{ old('phone', $contact->phone) }}"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2">

                    @error('phone')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="company_id" class="mb-1 block font-medium">
                        Company
                    </label>

                    <select id="company_id" name="company_id"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2">

                        <option value="">No company</option>

                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                @selected((string) old('company_id', $contact->company_id) === (string) $company->id)>
                                {{ $company->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('company_id')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="my-5 border-gray-200">

                <button type="submit"
                    class="rounded-md border border-blue-600 bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                    Save
                </button>

                <a href="{{ route('contacts.index') }}"
                    class="ml-2 rounded-md border border-gray-500 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</main>

@endsection