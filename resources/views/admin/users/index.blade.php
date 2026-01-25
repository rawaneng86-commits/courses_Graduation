<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Users</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Search + Reset + Create --}}
        <div class="mb-4 flex justify-between items-center">
            <form action="{{ route('admin.users') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none">

                <button type="submit" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
                    Search
                </button>

                <a href="{{ route('admin.users') }}"
                   class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
                    Reset
                </a>
            </form>

            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold hover:bg-yellow-300 transition">
                Add User
            </a>
        </div>

        {{-- Users Table --}}
        <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-900 text-yellow-400">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Role</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="px-6 py-4">{{ $user->id }}</td>
                    <td class="px-6 py-4">{{ $user->name }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">{{ $user->role }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-yellow-400 underline">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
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
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
