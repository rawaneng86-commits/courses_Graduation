<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="min-h-screen bg-[#0f172a] text-white py-12">
        <div class="max-w-4xl mx-auto px-6">

            <h1 class="text-3xl font-bold text-yellow-400 mb-8">
                Edit Course: {{ $course->title }}
            </h1>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-xl mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('courses.update', $course->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-gray-900 p-8 rounded-2xl shadow-lg space-y-6">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Course Title</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $course->title) }}"
                           required
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Description</label>
                    <textarea name="description"
                              rows="5"
                              required
                              class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">{{ old('description', $course->description) }}</textarea>
                </div>

                {{-- Type --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Course Type</label>
                    <select name="type"
                            required
                            class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="free" {{ $course->type=='free' ? 'selected' : '' }}>Free</option>
                        <option value="paid" {{ $course->type=='paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                {{-- Price --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Price ($)</label>
                    <input type="number"
                           name="price"
                           step="0.01"
                           value="{{ old('price', $course->price) }}"
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Thumbnail --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Course Image URL</label>
                    <input type="text"
                           name="thumbnail"
                           value="{{ old('thumbnail', $course->thumbnail) }}"
                           placeholder="https://..."
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Status</label>
                    <select name="status"
                            class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="draft" {{ $course->status=='draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ $course->status=='published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>

                {{-- Video Link --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">Video Link</label>
                    <input type="text"
                           name="video_link"
                           value="{{ old('video_link', $course->video_link ?? '') }}"
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                           placeholder="https://youtube.com/...">
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('courses.show', $course->id) }}"
                       class="px-6 py-3 rounded-xl border border-gray-600 text-gray-300 hover:border-yellow-400 hover:text-yellow-400 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-yellow-500 text-black px-8 py-3 rounded-xl font-semibold hover:bg-yellow-400 transition">
                        Update Course
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
