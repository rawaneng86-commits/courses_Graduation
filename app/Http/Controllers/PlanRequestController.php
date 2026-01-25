<?php

namespace App\Http\Controllers;

use App\Models\PlanRequest;
use Illuminate\Http\Request;

class PlanRequestController extends Controller
{
    public function create($plan)
    {
        return view('plan_request.create', compact('plan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'whatsapp' => 'required|string|max:15',
            'plan' => 'required|string',
        ]);

        $planRequest = PlanRequest::create([
            'user_id' => auth()->id(),
            'plan' => $request->plan,
            'whatsapp' => $request->whatsapp,
        ]);

        // إشعار للأدمن (بريد إلكتروني)
        // لاحقًا يمكن استخدام Notification أو Mail
        // Notification::send(Admin::all(), new PlanRequested($planRequest));

        return redirect()->route('dashboard')->with('success', 'Plan request submitted successfully!');
    }
}

