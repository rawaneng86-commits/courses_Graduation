<x-app-layout>
    {{-- إلغاء هيدر Breeze --}}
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
                <li><a href="/courses" class="hover:text-yellow-400">Courses</a></li>
                <li><a href="/about" class="text-yellow-400 font-semibold">About Us</a></li>
                <li><a href="/pricing" class="hover:text-yellow-400">Pricing</a></li>
                <li><a href="/contact" class="hover:text-yellow-400">Contact</a></li>
            </ul>
        </nav>

        {{-- Hero --}}
        <section class="px-10 py-16 grid md:grid-cols-2 gap-10">
            <h2 class="text-4xl font-bold">
                About <span class="text-yellow-400">SkillBridge_Courses</span>
            </h2>

            <p class="text-gray-300 leading-relaxed">
                We empower individuals to master design and development through
                high-quality, practical online courses tailored for real-world success.
            </p>
        </section>

        {{-- Achievements --}}
        <section class="px-10 py-16">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Achievements</h2>
            <p class="text-gray-400 mb-10">
                Our commitment to excellence has led to significant milestones.
            </p>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $achievements = [
                        'Trusted by Thousands' => 'Thousands of students achieved career growth.',
                        'Award-Winning Courses' => 'Recognized for quality and depth.',
                        'Positive Feedback' => 'Highly rated by our learners.',
                        'Industry Partnerships' => 'Strong collaborations with tech leaders.',
                    ];
                @endphp

                @foreach($achievements as $title => $desc)
                    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700">
                        <h3 class="text-xl font-semibold text-yellow-400 mb-3">{{ $title }}</h3>
                        <p class="text-gray-300 text-sm">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Goals --}}
        <section class="px-10 py-16 bg-gray-900">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Our Goals</h2>
            <p class="text-gray-400 mb-10 max-w-3xl">
                Our goal is to make education accessible, practical, and transformative.
            </p>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $goals = [
                        'Practical Skills',
                        'Creative Problem Solving',
                        'Collaboration & Community',
                        'Stay Ahead of Trends'
                    ];
                @endphp

                @foreach($goals as $goal)
                    <div class="bg-[#0f172a] p-6 rounded-xl border border-gray-700">
                        <h3 class="text-lg font-semibold text-yellow-400 mb-2">{{ $goal }}</h3>
                        <p class="text-gray-300 text-sm">
                            Empowering learners with industry-ready knowledge.
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Call to Action --}}
        <section class="px-10 py-20 text-center">
            <h2 class="text-4xl font-bold mb-6">
                <span class="text-yellow-400">Together</span>, let's shape the future
            </h2>
            <p class="text-gray-300 mb-8">
                Join us and unlock your potential in digital innovation.
            </p>

            <a href="/courses"
               class="bg-yellow-500 text-black px-8 py-4 rounded-xl font-semibold hover:bg-yellow-400 transition">
                Join Now
            </a>
        </section>

        {{-- Footer --}}
        <footer class="border-t border-gray-700 py-8 text-center text-gray-400">
            © {{ date('Y') }} SkillBridge_Courses_Courses. All rights reserved.
        </footer>

    </div>
</x-app-layout>
