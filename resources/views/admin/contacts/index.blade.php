<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Contacts</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- بحث --}}
        <form action="{{ route('admin.contacts') }}" method="GET" class="mb-4 flex space-x-2">
            <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none">
            <button type="submit" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Search</button>

             {{-- زر Reset --}}
    <a href="{{ route('admin.contacts') }}"
               class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
        Reset
    </a>
        </form>

        {{-- جدول الرسائل --}}
        <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-900 text-yellow-400">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">WhatsApp</th>
                    <th class="px-6 py-3">Subject</th>
                    <th class="px-6 py-3">Message</th>
                    <th class="px-6 py-3">Reply</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="px-6 py-4">{{ $contact->id }}</td>
                    <td class="px-6 py-4">{{ $contact->first_name }} {{ $contact->last_name }}</td>
                    <td class="px-6 py-4">{{ $contact->email }}</td>
<td class="px-6 py-4">
    @if($contact->whatsapp)
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}"
           target="_blank" class="text-green-400 underline hover:text-green-300">
            {{ $contact->whatsapp }}
        </a>
    @else
        N/A
    @endif
</td>
                    <td class="px-6 py-4">{{ $contact->subject }}</td>
                    <td class="px-6 py-4">{{ Str::limit($contact->message, 50) }}</td>
<td>
    @if($contact->adminMessage)
        <a href="{{ route('admin.messages.edit', $contact->adminMessage->id) }}" class="text-green-400 underline">Yes</a>
    @else
        <a href="{{ route('admin.messages.create', [
            'user_id' => $contact->user_id, // صاحب الرسالة الفعلي
            'contact_id' => $contact->id
        ]) }}" class="text-red-400 underline">No</a>
    @endif
</td>


                   <td class="px-6 py-4 space-x-2">
                        {{-- حذف --}}
                        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $contacts->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
