<tr>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->id }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->name }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->gender ?? '—' }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->email ?? '—' }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->phone ?? '—' }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact->company?->name ?? 'No company' }}
    </td>

    <td class="border-b border-gray-200 px-3 py-3">
        <div class="flex items-center gap-2">

            <a href="{{ route('contacts.show', $contact) }}"
                class="rounded-md border border-cyan-700 px-3 py-2 text-sm text-cyan-700 hover:bg-cyan-700 hover:text-white">
                Show
            </a>

            <a href="{{ route('contacts.edit', $contact) }}"
                class="rounded-md border border-blue-600 px-3 py-2 text-sm text-blue-600 hover:bg-blue-600 hover:text-white">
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

        </div>
    </td>
</tr>