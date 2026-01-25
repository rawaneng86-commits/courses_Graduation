<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="min-h-screen bg-[#0f172a] text-white">

        {{-- Hero Image --}}
        <div class="relative h-[420px] w-full overflow-hidden">
            <img
                src="{{ $course->thumbnail ?: 'https://media.giphy.com/media/3o7aD2saalBwwftBIY/giphy.gif' }}"
                alt="{{ $course->title }}"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-black/60"></div>

            {{-- Title Overlay --}}
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-center px-6">
                <h1 class="text-4xl md:text-5xl font-extrabold text-yellow-400">
                    {{ $course->title }}
                </h1>
            </div>
        </div>

        {{-- Content --}}
        <div class="max-w-5xl mx-auto px-6 py-16 space-y-12">

            {{-- Description --}}
            <div class="bg-gray-900 p-8 rounded-2xl shadow-lg border border-gray-800">
                <h2 class="text-2xl font-bold text-yellow-400 mb-4">
                    Course Description
                </h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    {{ $course->description }}
                </p>
            </div>

            {{-- Course Meta --}}
            <div class="grid md:grid-cols-3 gap-6">

                {{-- Price --}}
                <div class="bg-black p-6 rounded-2xl border border-yellow-500 text-center">
                    <p class="text-gray-400 mb-2">Price</p>
                    <p class="text-3xl font-bold text-yellow-400">
                        {{ $course->price ? '$' . number_format($course->price, 2) : 'Free' }}
                    </p>
                </div>

                {{-- Status --}}
                <div class="bg-black p-6 rounded-2xl border border-gray-700 text-center">
                    <p class="text-gray-400 mb-2">Status</p>
                    <p class="text-xl font-semibold">
                        {{ ucfirst($course->status ?? 'published') }}
                    </p>
                </div>

                {{-- Video --}}
                <div class="bg-black p-6 rounded-2xl border border-gray-700 text-center">
                    <p class="text-gray-400 mb-2">Video</p>

                    @if($course->video_link)
                        <a href="{{ $course->video_link }}"
                           target="_blank"
                           class="inline-block mt-2 text-yellow-400 font-semibold hover:underline">
                            Watch Preview
                        </a>
                    @else
                        <span class="text-gray-500">Not available</span>
                    @endif
                </div>

            </div>

            {{-- Actions --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <div class="flex flex-wrap gap-4 justify-end pt-8">

                        <a href="{{ route('courses.edit', $course) }}"
                           class="px-6 py-3 rounded-xl bg-yellow-500 text-black font-semibold hover:bg-yellow-400 transition">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('courses.destroy', $course) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-6 py-3 rounded-xl border border-red-500 text-red-500 hover:bg-red-500 hover:text-black transition">
                                🗑 Delete
                            </button>
                        </form>

                        <a href="{{ route('courses.index') }}"
                           class="px-6 py-3 rounded-xl border border-gray-600 text-gray-300 hover:border-yellow-400 hover:text-yellow-400 transition">
                            ← Back
                        </a>

                    </div>
                @endif
            @endauth

        </div>
    </div>
</x-app-layout>
