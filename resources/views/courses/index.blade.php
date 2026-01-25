<x-app-layout>
    {{-- نلغي هيدر Breeze --}}
    <x-slot name="header"></x-slot>

    <div class="bg-[#0f172a] text-white min-h-screen">

        {{-- Top Banner --}}
        <div class="bg-yellow-500 text-black text-center py-3 font-semibold">
             Courses ⭐ Sale Ends Soon, Get It Now →
        </div>

        {{-- Custom Navbar --}}
        <nav class="flex justify-between items-center px-10 py-6 border-b border-gray-700">
            <h1 class="text-2xl font-bold text-yellow-400">SkillBridge_Courses</h1>

            <ul class="flex gap-6 text-gray-300">
                <li><a href="/" class="hover:text-yellow-400">Home</a></li>
                <li><a href="/courses" class="text-yellow-400 font-semibold">Courses</a></li>
                <li><a href="/about" class="hover:text-yellow-400">About</a></li>
                <li><a href="/pricing" class="hover:text-yellow-400">Pricing</a></li>
                <li><a href="/contact" class="hover:text-yellow-400">Contact</a></li>
            </ul>
        </nav>

        @auth
            @if(auth()->user()->role === 'admin')
                <div class="px-10 py-6 flex justify-end">
                    <a href="{{ route('courses.create') }}" title="create course"
                       class="inline-flex items-center gap-3 bg-black text-yellow-400 border-2 border-yellow-400 hover:bg-yellow-400 hover:text-black px-4 py-2 rounded-full shadow-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="font-semibold"> create course</span>
                    </a>
                </div>
            @endif
        @endauth

        {{-- Hero Section --}}
        <section class="px-10 py-16 grid md:grid-cols-2 gap-10">
            <h2 class="text-4xl font-bold">
                Online Courses on <span class="text-yellow-400">Design & Development</span>
            </h2>

            <p class="text-gray-300 leading-relaxed">
                Welcome to our online course page. Choose from our curated courses
                designed to give you real skills and practical experience.
            </p>
        </section>

        {{-- Courses --}}
        <section class="px-10 pb-20 space-y-16">

            @foreach ($courses as $course)
                <div class="bg-gray-900 rounded-2xl p-8 grid lg:grid-cols-2 gap-10">

                    {{-- Course Info --}}
                    <div>
                        <h2 class="text-3xl font-bold text-yellow-400">
                            {{ $course->title }}
                        </h2>

                        <p class="text-gray-300 mt-4">
                            {{ $course->description }}
                        </p>

                        <a href="{{ route('courses.show', $course) }}"
                           class="inline-block mt-6 bg-yellow-500 text-black px-6 py-3 rounded-lg font-semibold hover:bg-yellow-400 transition">
                            View Course
                        </a>
                    </div>

                  {{-- Course Image --}}
<div class="flex justify-center items-center">
    <div class="w-full h-64 rounded-2xl overflow-hidden shadow-lg border border-gray-700">
<img
    src="{{ $course->thumbnail ?: 'https://kmwade.com/wp-content/uploads/Host-training-seminars-or-courses.gif' }}"
    alt="{{ $course->title }}"
    class="w-full h-full object-cover rounded-2xl shadow-md"
/>




    </div>
</div>


                </div>
            @endforeach

            @if($courses->count() === 0)
                <p class="text-center text-gray-400 text-xl">
                    No courses available right now.
                </p>
            @endif

        </section>

        {{-- Footer --}}
        <footer class="border-t border-gray-700 py-8 text-center text-gray-400">
            © {{ date('Y') }} SkillBridge_Courses. All rights reserved.
        </footer>

    </div>
</x-app-layout>
