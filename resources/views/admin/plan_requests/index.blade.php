<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Plan Requests</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-between mb-4">
            <form action="{{ route('admin.plan_requests') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" placeholder="Search by user name or email..."
                    value="{{ request('search') }}"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none">
                <button type="submit" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Search</button>
                <a href="{{ route('admin.plan_requests') }}"
                   class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Reset</a>
            </form>

            <a href="{{ route('admin.plan_requests.create') }}"
               class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Add Plan Request</a>
        </div>

        <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-900 text-yellow-400">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Plan</th>
                    <th class="px-6 py-3">WhatsApp</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan_requests as $request)
                <tr class="border-b border-gray-700">
                    <td class="px-6 py-4">{{ $request->id }}</td>
                    <td class="px-6 py-4">{{ $request->user->name ?? 'Deleted User' }}</td>
                    <td class="px-6 py-4">{{ $request->plan }}</td>
                    <td class="px-6 py-4">
                        <a href="https://wa.me/{{ $request->whatsapp }}" target="_blank" class="underline text-yellow-400">
                            {{ $request->whatsapp }}
                        </a>
                    </td>
                    <td class="px-6 py-4 capitalize">{{ $request->status }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('admin.plan_requests.edit', $request->id) }}" class="text-yellow-400 underline">Edit</a>
                        <form action="{{ route('admin.plan_requests.destroy', $request->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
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
            {{ $plan_requests->links() }}
        </div>
    </div>
</x-app-layout>
