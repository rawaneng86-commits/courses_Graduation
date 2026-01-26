<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    @if($pendingPlanRequestsCount > 0)
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-6">
        <div class="flex items-center justify-between bg-yellow-500 text-black px-6 py-4 rounded-lg shadow-lg">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                <span class="font-semibold">
                    You have {{ $pendingPlanRequestsCount }} pending plan request(s) waiting for review.
                </span>
            </div>

            <a href="{{ route('admin.plan_requests') }}"
               class="bg-black text-yellow-400 px-4 py-2 rounded-md text-sm font-semibold hover:bg-gray-900 transition">
                Review Now
            </a>
        </div>
    </div>
@endif



@if($pendingContactMessagesCount > 0)
<div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded">
    📩 There are {{ $pendingContactMessagesCount }} contact messages waiting for admin reply.
    <a href="{{ route('admin.contacts') }}" class="underline font-bold ml-2">Reply now</a>
</div>
@endif






    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-800 text-yellow-400 p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold">Users</h3>
                <p class="text-3xl mt-2">{{ $usersCount }}</p>
                <a href="{{ route('admin.users') }}" class="text-sm underline mt-2 inline-block">Manage</a>
            </div>



            <div class="bg-gray-800 text-yellow-400 p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold">Courses</h3>
                <p class="text-3xl mt-2">{{ $coursesCount }}</p>
                <a href="{{ route('admin.courses') }}" class="text-sm underline mt-2 inline-block">Manage</a>
            </div>

            <div class="bg-gray-800 text-yellow-400 p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold">Contacts</h3>
                <p class="text-3xl mt-2">{{ $contactCount }}</p>
                 <a href="{{ route('admin.contacts') }}" class="text-sm underline mt-2 inline-block">Manage</a>

            </div>


               <div class="bg-gray-800 text-yellow-400 p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold">Plan Requests</h3>
        <p class="text-3xl mt-2">{{ $planRequestCount }}</p>
 <a href="{{ route('admin.plan_requests') }}" class="text-sm underline mt-2 inline-block">Manage</a>

    </div>


     <div class="bg-gray-800 text-yellow-400 p-6 rounded-lg shadow-lg">
        <h3 class="text-yellow-400 font-bold text-lg">Admin Messages</h3>
        <p class="text-3xl mt-2">{{ $adminMessagesCount }}</p>
        <a href="{{ route('admin.messages') }}" class="text-sm underline mt-2 inline-block">Manage</a>
    </div>







    <!-- آخر 5 طلبات خطة -->
<div class="bg-gray-800 p-4 rounded-lg shadow">
    <h3 class="text-yellow-400 font-bold mb-2">Latest Plan Requests</h3>
    <ul class="text-white">
        @foreach($latestPlanRequests as $request)
            <li class="border-b border-gray-700 py-2">
                {{ $request->user->name ?? 'Deleted User' }} - {{ $request->plan }} - <span class="capitalize">{{ $request->status }}</span>
            </li>
        @endforeach
    </ul>
</div>

        </div>
    </div>
</x-app-layout>
