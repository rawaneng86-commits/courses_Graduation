<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Plan Request</h2>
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

        <form action="{{ route('admin.plan_requests.update', $plan_request->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">User</label>
                <select name="user_id" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $plan_request->user_id)==$user->id?'selected':'' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- <div>
                <label class="block mb-1">Plan</label>
                <input type="text" name="plan" value="{{ old('plan', $plan_request->plan) }}" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
            </div> --}}

            <div>
    <label class="block mb-1">Plan</label>
    <select name="plan" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
        <option value="">Select Plan</option>
        <option value="Free" {{ old('plan', $plan_request->plan)=='Free'?'selected':'' }}>Free</option>
        <option value="Basic" {{ old('plan', $plan_request->plan)=='Basic'?'selected':'' }}>Basic</option>
        <option value="Pro" {{ old('plan', $plan_request->plan)=='Pro'?'selected':'' }}>Pro</option>
        <option value="Pro Yearly" {{ old('plan', $plan_request->plan)=='Pro Yearly'?'selected':'' }}>Pro Yearly</option>
    </select>
</div>



            <div>
                <label class="block mb-1">WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $plan_request->whatsapp) }}" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
            </div>

            <div>
                <label class="block mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white" required>
                    <option value="pending" {{ old('status', $plan_request->status)=='pending'?'selected':'' }}>Pending</option>
                    <option value="approved" {{ old('status', $plan_request->status)=='approved'?'selected':'' }}>Approved</option>
                    <option value="rejected" {{ old('status', $plan_request->status)=='rejected'?'selected':'' }}>Rejected</option>
                </select>
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow-400 text-black rounded-lg font-semibold">Update</button>
                <a href="{{ route('admin.plan_requests') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg font-semibold">Cancel</a>
            </div>

        </form>
    </div>
</x-app-layout>
