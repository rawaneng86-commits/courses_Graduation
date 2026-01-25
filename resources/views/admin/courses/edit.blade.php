<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Course</h2>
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

        <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $course->title) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
            </div>

            <div>
                <label class="block mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white">{{ old('description', $course->description) }}</textarea>
            </div>

            <div>
                <label class="block mb-1">Thumbnail (Image URL)</label>
                <input type="text" name="thumbnail" value="{{ old('thumbnail', $course->thumbnail) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white">
            </div>

            <div>
                <label class="block mb-1">Type</label>
                <select name="type" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    <option value="Free" {{ old('type', $course->type)=='Free'?'selected':'' }}>Free</option>
                    <option value="Paid" {{ old('type', $course->type)=='Paid'?'selected':'' }}>Paid</option>
                </select>
            </div>

            <div>
                <label class="block mb-1">Price</label>
                <input type="number" name="price" value="{{ old('price', $course->price) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" step="0.01" required>
            </div>

            <div>
                <label class="block mb-1">Video Link</label>
                <input type="text" name="video_link" value="{{ old('video_link', $course->video_link) }}"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white">
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow-400 text-black rounded-lg font-semibold">
                    Update Course
                </button>
                <a href="{{ route('admin.courses') }}"
                   class="px-6 py-2 bg-gray-600 text-white rounded-lg font-semibold">Cancel</a>
            </div>

        </form>
    </div>
</x-app-layout>
