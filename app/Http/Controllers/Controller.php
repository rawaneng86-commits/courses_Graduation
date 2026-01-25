<?php

namespace App\Http\Controllers;
    use App\Models\PlanRequest;

abstract class Controller
{
    //



public function dashboard()
{
    $planRequest = PlanRequest::where('user_id', auth()->id())->latest()->first();

    return view('dashboard', compact('planRequest'));
}


}
