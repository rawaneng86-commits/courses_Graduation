<?php

use App\Models\PlanRequest;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ContactController;



use App\Models\AdminMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

Route::get('/dashboard', function () {

    $planRequest = PlanRequest::where('user_id', auth()->id())
                    ->latest()
                    ->first();

    // عدد الرسائل الغير مقروءة
    $messagesCount = AdminMessage::where('user_id', auth()->id())
                                 ->where('is_read', false)
                                 ->count();

    // آخر 3 رسائل
    $latestMessages = AdminMessage::where('user_id', auth()->id())
                                  ->latest()
                                  ->take(3)
                                  ->get();

    return view('dashboard', compact('planRequest', 'messagesCount', 'latestMessages'));

})->middleware(['auth', 'verified'])->name('dashboard');



// Route::get('/dashboard', function () {

//     $planRequest = PlanRequest::where('user_id', auth()->id())
//                     ->latest()
//                     ->first();

//     return view('dashboard', compact('planRequest'));

// })->middleware(['auth', 'verified'])->name('dashboard');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::resource('courses', CourseController::class);
});

Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');


use App\Http\Controllers\PlanRequestController;

// صفحة الكونتاكت (GET) - لو بدك تعرض الفورم


// حفظ البيانات (POST)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


Route::get('/contact', [ContactController::class, 'create'])->name('contact.create'); // صفحة الفورم



// web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/plan-request/{plan}', [PlanRequestController::class, 'create'])->name('plan-request.create');
    Route::post('/plan-request', [PlanRequestController::class, 'store'])->name('plan-request.store');
});


// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/plan-requests', [AdminController::class, 'planRequests'])->name('admin.plan-requests');
//     Route::post('/admin/plan-requests/{id}/approve', [AdminController::class, 'approvePlan'])->name('admin.plan-requests.approve');
// });


Route::post('/admin/send-message', function (Request $request) {

    AdminMessage::create([
        'admin_id' => auth()->id(),
        'user_id'  => $request->user_id,
        'message'  => $request->message,
    ]);

    return back()->with('success', 'Message sent successfully');

})->middleware('auth');




Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'manageUsers'])->name('users');              // Index
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create'); // Create page
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');         // Store
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');// Edit page
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');// Update
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');// Delete

    Route::get('/contacts', [AdminController::class, 'manageContacts'])->name('contacts');
         Route::delete('/contacts/{contact}', [AdminController::class, 'destroyContact'])->name('contacts.destroy');



Route::get('/courses', [AdminController::class, 'manageCourses'])->name('courses');
Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
Route::delete('/courses/{course}', [AdminController::class, 'destroyCourse'])->name('courses.destroy');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');         // Store





        // Plan Requests CRUD
    Route::get('/plan-requests', [AdminController::class, 'managePlanRequests'])->name('plan_requests');             // Index
    Route::get('/plan-requests/create', [AdminController::class, 'createPlanRequest'])->name('plan_requests.create'); // Create
    Route::post('/plan-requests', [AdminController::class, 'storePlanRequest'])->name('plan_requests.store');        // Store
    Route::get('/plan-requests/{plan_request}/edit', [AdminController::class, 'editPlanRequest'])->name('plan_requests.edit'); // Edit
    Route::put('/plan-requests/{plan_request}', [AdminController::class, 'updatePlanRequest'])->name('plan_requests.update'); // Update
    Route::delete('/plan-requests/{plan_request}', [AdminController::class, 'destroyPlanRequest'])->name('plan_requests.destroy'); // Delete


    // Admin Messages CRUD
    Route::get('/messages', [AdminController::class, 'adminMessages'])->name('messages');               // Index
    Route::get('/messages/create', [AdminController::class, 'createAdminMessage'])->name('messages.create'); // Create
    Route::post('/messages', [AdminController::class, 'storeAdminMessage'])->name('messages.store');       // Store
    Route::get('/messages/{admin_message}/edit', [AdminController::class, 'editAdminMessage'])->name('messages.edit'); // Edit
    Route::put('/messages/{admin_message}', [AdminController::class, 'updateAdminMessage'])->name('messages.update'); // Update
    Route::delete('/messages/{admin_message}', [AdminController::class, 'destroyAdminMessage'])->name('messages.destroy'); // Delete






    // أضف باقي الجداول بنفس الطريقة
});





Route::middleware(['auth'])->prefix('user')->name('user.')->group(function() {
    Route::get('/messages', [UserController::class, 'messages'])->name('messages');
    Route::put('/messages/{admin_message}/read', [UserController::class, 'markAsRead'])->name('messages.read');
});



require __DIR__.'/auth.php';
