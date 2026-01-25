<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 bg-red-500 text-white p-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
            </div>

            <div>
                <label class="block mb-1">Password (leave blank to keep current)</label>
                <input type="password" name="password"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white">
            </div>

            <div>
                <label class="block mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white">
            </div>

           <div>
    <label class="block mb-1">Role</label>
    <select name="role" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
        <option value="">Select Role</option>
        <option value="admin" {{ old('role', $user->role ?? '')=='admin' ? 'selected' : '' }}>Admin</option>
        <option value="user" {{ old('role', $user->role ?? '')=='user' ? 'selected' : '' }}>User</option>
    </select>
</div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
                    Update User
                </button>
                <a href="{{ route('admin.users') }}"
                   class="px-6 py-2 bg-gray-600 text-white rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
