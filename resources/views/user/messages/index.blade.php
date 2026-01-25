<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-yellow-400 leading-tight">Your Messages</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Intro -->
        <div class="text-yellow-400 font-semibold text-lg mb-4 flex items-center gap-2">
            💌 Messages from Admin
        </div>

        <!-- Messages Table -->
        <div class="overflow-x-auto rounded-lg shadow-lg">
            <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-gray-900 text-yellow-400 uppercase text-sm">
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">User</th>
                        <th class="px-6 py-3 text-left">Message</th>
                        <th class="px-6 py-3 text-left">Is Read</th>
                        <th class="px-6 py-3 text-left">Created At</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr class="border-b border-gray-700 hover:bg-gray-700 transition duration-200">
                        <td class="px-6 py-4">{{ $msg->id }}</td>
                        <td class="px-6 py-4">{{ $msg->user->name ?? 'Deleted User' }}</td>
                        <td class="px-6 py-4">{{ Str::limit($msg->message, 80) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-sm
                                {{ $msg->is_read ? 'bg-green-600' : 'bg-red-600' }}">
                                {{ $msg->is_read ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $msg->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 space-x-2">
                            @if(!$msg->is_read)
                            <form action="{{ route('user.messages.read', $msg->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                        class="px-3 py-1 bg-yellow-400 text-black rounded-lg text-sm font-semibold hover:bg-yellow-500 transition duration-200 shadow hover:scale-105">
                                    Mark as Read
                                </button>
                            </form>
                            @else
                                <span class="text-gray-400 text-sm">Already Read</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-center">
            {{ $messages->links() }}
        </div>

    </div>
</x-app-layout>
