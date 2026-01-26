<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Send Admin Message</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('admin.messages.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1">User</label>
                {{-- <select name="user_id" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    <option value="">Select User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id')==$user->id?'selected':'' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select> --}}

                <select name="user_id" class="px-4 py-2 rounded-lg bg-gray-700 text-white">
    @foreach($users as $user)
        <option value="{{ $user->id }}"
            @if(isset($selectedUser) && $selectedUser->id == $user->id) selected @endif>
            {{ $user->name }}
        </option>
    @endforeach
</select>

            </div>

            <div>
                <label class="block mb-1">Message</label>
                <textarea name="message" rows="4" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>{{ old('message') }}</textarea>
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Send</button>
                <a href="{{ route('admin.messages') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
