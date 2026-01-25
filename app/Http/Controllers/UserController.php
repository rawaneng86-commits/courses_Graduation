<?php

namespace App\Http\Controllers;

use App\Models\AdminMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    //



public function dashboard()
{
    // عدد الرسائل الغير مقروءة
    $messagesCount = AdminMessage::where('user_id', Auth::id())
                                 ->where('is_read', false)
                                 ->count();

    // لو تحب، ممكن تجيب آخر 3 رسائل للعرض السريع
    $latestMessages = AdminMessage::where('user_id', Auth::id())
                                  ->latest()->take(3)->get();

    return view('dashboard', compact('messagesCount', 'latestMessages'));
}


    // عرض الرسائل
public function messages()
{
    $messages = AdminMessage::where('user_id', Auth::id())
                            ->latest()
                            ->paginate(10);

    return view('user.messages.index', compact('messages'));
}

// تعليم الرسالة كـ Read
public function markAsRead(AdminMessage $admin_message)
{
    // تأكد أن الرسالة تخص اليوزر
    if($admin_message->user_id != Auth::id()){
        abort(403);
    }

    $admin_message->update(['is_read' => true]);

    return redirect()->back()->with('success', 'Message marked as read!');
}
}
