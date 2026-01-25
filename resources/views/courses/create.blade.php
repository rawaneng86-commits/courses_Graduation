<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="min-h-screen bg-[#0f172a] text-white py-12">
        <div class="max-w-4xl mx-auto px-6">

            <h1 class="text-3xl font-bold text-yellow-400 mb-8">
                Create New Course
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

            <form action="{{ route('courses.store') }}"
                  method="POST"
                  class="bg-gray-900 p-8 rounded-2xl shadow-lg space-y-6">

                @csrf

                {{-- Title --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Course Title
                    </label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           required
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:ring-yellow-400">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Description
                    </label>
                    <textarea name="description"
                              rows="4"
                              required
                              class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3 focus:ring-yellow-400">{{ old('description') }}</textarea>
                </div>

                {{-- Type --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Course Type
                    </label>
                    <select name="type"
                            id="courseType"
                            class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3">
                        <option value="free">Free</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>

                {{-- Price (Paid only) --}}
                <div id="priceField" class="hidden">
                    <label class="block mb-2 text-sm text-gray-300">
                        Price ($)
                    </label>
                    <input type="number"
                           name="price"
                           step="0.01"
                           value="{{ old('price') }}"
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3">
                </div>

                {{-- Video Link --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Video Link
                    </label>
                    <input type="url"
                           name="video_link"
                           value="{{ old('video_link') }}"
                           placeholder="https://youtube.com/..."
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3">
                </div>

                {{-- Thumbnail URL (optional) --}}
                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Course Image URL (optional)
                    </label>
                    <input type="url"
                           name="thumbnail"
                           value="{{ old('thumbnail') }}"
                           placeholder="https://example.com/image.gif"
                           class="w-full rounded-xl bg-[#0f172a] border border-gray-700 text-white px-4 py-3">
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('courses.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-600 text-gray-300 hover:text-yellow-400">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-yellow-500 text-black px-8 py-3 rounded-xl font-semibold hover:bg-yellow-400">
                        Create Course
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- JS --}}
    <script>
        const typeSelect = document.getElementById('courseType');
        const priceField = document.getElementById('priceField');

        typeSelect.addEventListener('change', function () {
            priceField.classList.toggle('hidden', this.value !== 'paid');
        });
    </script>
</x-app-layout>
