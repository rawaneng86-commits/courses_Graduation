<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Admin Message</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('admin.messages.update', $admin_message->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">User</label>
                <select name="user_id" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $admin_message->user_id)==$user->id?'selected':'' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1">Message</label>
                <textarea name="message" rows="4" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>{{ old('message', $admin_message->message) }}</textarea>
            </div>

            <div>
                <label class="block mb-1">Is Read</label>
                <select name="is_read" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    <option value="0" {{ old('is_read', $admin_message->is_read)==0?'selected':'' }}>No</option>
                    <option value="1" {{ old('is_read', $admin_message->is_read)==1?'selected':'' }}>Yes</option>
                </select>
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Update</button>
                <a href="{{ route('admin.messages') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
