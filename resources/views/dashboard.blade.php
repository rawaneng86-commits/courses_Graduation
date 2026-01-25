<x-app-layout>
    <div
        x-data="{ darkMode: true }"
        x-init="
            if (localStorage.getItem('theme') === 'light') darkMode = false;
            $watch('darkMode', value => {
                localStorage.setItem('theme', value ? 'dark' : 'light');
            });
        "
        :class="darkMode ? 'dark' : ''"
        class="min-h-screen bg-gray-100 dark:bg-[#0f172a] transition-colors duration-500"
    >

        <!-- Header -->
        <div class="bg-yellow-500 dark:bg-yellow-600 shadow">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-black dark:text-gray-900">
                    Dashboard
                </h2>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-4 gap-6">

            <!-- Sidebar -->
            <aside class="bg-black dark:bg-gray-900 rounded-2xl p-6 text-yellow-400 space-y-6 shadow-lg">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-yellow-500 flex items-center justify-center text-black text-3xl font-bold animate-bounce">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-yellow-300">{{ Auth::user()->email }}</p>
                </div>

                <!-- Navigation -->
                <nav class="space-y-3">
                    <a href="{{ route('pricing') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-500 hover:text-black transition-all duration-300 shadow hover:scale-105">
                        💰 <span>Pricing</span>
                    </a>
                    <a href="{{ route('courses.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-500 hover:text-black transition-all duration-300 shadow hover:scale-105">
                        📚 <span>Courses</span>
                    </a>
                    <a href="{{ route('contact.create') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-500 hover:text-black transition-all duration-300 shadow hover:scale-105">
                        📞 <span>Contact</span>
                    </a>
                    <a href="{{ route('about') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-500 hover:text-black transition-all duration-300 shadow hover:scale-105">
                        ℹ️ <span>About Us</span>
                    </a>
                </nav>
            </aside>

            <!-- Main Section -->
            <main class="lg:col-span-3 space-y-6">

                <!-- Welcome Card -->
                <div class="bg-gray-900 dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-shadow duration-300">
                    <h3 class="text-xl font-bold text-yellow-400 mb-2">
                        Welcome back, {{ auth()->user()->name }} 👋
                    </h3>
                    <p class="text-sm text-gray-300 mb-4">(Role: {{ auth()->user()->role }})</p>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-block px-6 py-2 bg-yellow-600 text-black font-semibold rounded-lg hover:bg-yellow-500 transition-all duration-300 shadow hover:scale-105">
                            Go to Admin Dashboard
                        </a>
                    @endif
                </div>

                <!-- Messages Card -->
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h3 class="text-yellow-400 font-bold text-lg flex items-center gap-2">
                        💌 Messages <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $messagesCount }}</span>
                    </h3>
                    <ul class="mt-4 text-white space-y-2">
                        @foreach($latestMessages as $msg)
                            <li class="flex justify-between items-center bg-gray-800 rounded-lg px-4 py-2 hover:bg-gray-700 transition duration-200">
                                <span>{{ Str::limit($msg->message, 50) }}</span>
                                <span class="px-2 py-0.5 rounded text-sm {{ $msg->is_read ? 'bg-green-600' : 'bg-red-600' }}">
                                    {{ $msg->is_read ? 'Read' : 'Unread' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('user.messages') }}"
                       class="inline-block mt-4 text-gray-300 underline hover:text-yellow-400 transition">
                        View All Messages
                    </a>
                </div>

                <!-- Plan Request -->
                <div class="bg-[#0f172a] border border-yellow-500/30 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition duration-300">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-5 flex items-center gap-2">
                        📦 Your Subscription Request
                    </h2>

                    @if($planRequest)
                        <div class="space-y-4 text-gray-200">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Plan</span>
                                <span class="font-semibold text-white">{{ $planRequest->plan }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">WhatsApp</span>
                                <span class="font-semibold text-yellow-400">{{ $planRequest->whatsapp }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Status</span>
                                <span class="px-3 py-1 rounded-full text-sm
                                    {{ $planRequest->status == 'pending' ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                                    {{ $planRequest->status == 'approved' ? 'bg-green-500/20 text-green-400' : '' }}
                                    {{ $planRequest->status == 'rejected' ? 'bg-red-500/20 text-red-400' : '' }}">
                                    {{ ucfirst($planRequest->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Requested At</span>
                                <span>{{ $planRequest->created_at->format('Y-m-d') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-gray-400 py-6">
                            🚫 You have not requested any plan yet.
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('pricing') }}"
                               class="inline-block bg-yellow-400 text-black px-6 py-2 rounded-xl font-semibold hover:bg-yellow-500 transition shadow hover:scale-105">
                                View Plans
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-black dark:bg-gray-900 rounded-2xl p-6 text-yellow-400 shadow hover:shadow-2xl transition duration-300">
                        <h4 class="text-sm uppercase">Last Login</h4>
                        <p class="mt-2 text-xl font-bold">{{ Auth::user()->last_login_at ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-black dark:bg-gray-900 rounded-2xl p-6 text-yellow-400 shadow hover:shadow-2xl transition duration-300">
                        <h4 class="text-sm uppercase">Login Count</h4>
                        <p class="mt-2 text-xl font-bold">{{ Auth::user()->login_count ?? 0 }}</p>
                    </div>
                    <div class="bg-black dark:bg-gray-900 rounded-2xl p-6 text-yellow-400 shadow hover:shadow-2xl transition duration-300">
                        <h4 class="text-sm uppercase">Account Status</h4>
                        <p class="mt-2 text-xl font-bold text-green-400">Active</p>
                    </div>
                </div>

            </main>
        </div>
    </div>
</x-app-layout>
