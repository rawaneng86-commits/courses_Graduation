<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Courses</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- زر إضافة كورس جديد --}}
        <div class="mb-4 flex justify-between items-center">
            <form action="{{ route('admin.courses') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" placeholder="Search by title..." value="{{ request('search') }}"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none">
                <button type="submit" class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Search</button>

                           {{-- زر Reset --}}
    <a href="{{ route('admin.contacts') }}"
               class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
        Reset
    </a>
            </form>

            <a href="{{ route('admin.courses.create') }}"
                class="px-4 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
                Add Course
            </a>
        </div>

        {{-- جدول الكورسات --}}
        <table class="min-w-full bg-gray-800 text-white rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-900 text-yellow-400">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Video Link</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="px-6 py-4">{{ $course->id }}</td>
                    <td class="px-6 py-4">{{ $course->title }}</td>
                    <td class="px-6 py-4">{{ $course->type }}</td>
                    <td class="px-6 py-4">${{ $course->price }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ $course->video_link }}" target="_blank" class="text-yellow-400 underline">
                            Watch
                        </a>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="text-yellow-400 underline">Edit</a>
                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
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
            {{ $courses->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
