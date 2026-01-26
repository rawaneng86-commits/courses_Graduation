<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Admin Messages</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-between mb-4">
            <form action="{{ route('admin.messages') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" placeholder="Search by user name or email..." value="{{ request('search') }}"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none">
                <button type="submit" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Search</button>
                <a href="{{ route('admin.messages') }}" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Reset</a>
            </form>

            <a href="{{ route('admin.messages.create') }}"
               class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Add Message</a>
        </div>

        <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-900 text-yellow-400">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Message</th>
                    <th class="px-6 py-3">Is Read</th>
                    {{-- <th class="px-6 py-3">Replied</th> --}}
                    <th class="px-6 py-3">Created At</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                <tr class="border-b border-gray-700">
                    <td class="px-6 py-4">{{ $msg->id }}</td>
                    <td class="px-6 py-4">{{ $msg->user->name ?? 'Deleted User' }}</td>
                    <td class="px-6 py-4">{{ Str::limit($msg->message, 50) }}</td>
                    <td class="px-6 py-4">{{ $msg->is_read ? 'Yes' : 'No' }}</td>

                  {{-- <td>
    @if($msg->contact_id)
        <a href="{{ route('admin.messages.edit', $msg->id) }}" class="text-green-400 underline">Yes</a>
    @else
        {{-- لو لم يتم الرد، نرسل لصفحة إنشاء رسالة مع تمرير user_id و contact_id --}}
        {{-- <a href="{{ route('admin.messages.create', [
            'user_id' => $msg->user_id,
            'contact_id' => $msg->contact_id // أو $msg->contact->id إذا موجود العلاقة
        ]) }}" class="text-red-400 underline">No</a>
    @endif
</td> --}}



                    <td class="px-6 py-4">{{ $msg->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('admin.messages.edit', $msg->id) }}" class="text-yellow-400 underline">Edit</a>
                        <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $messages->links() }}
        </div>
    </div>
</x-app-layout>
