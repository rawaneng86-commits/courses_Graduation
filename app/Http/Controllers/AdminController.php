<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;


    use App\Models\PlanRequest;
use App\Models\Contact;
use App\Models\AdminMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// أضف بقية الموديلات حسب الحاجة

class AdminController extends Controller
{
    // صفحة الداشبورد
    public function dashboard()
    {
        $usersCount = User::count();
        $coursesCount = Course::count();
        $contactCount= Contact::count();
        $planRequestCount= PlanRequest::count();
        $adminMessageCount= AdminMessage::count();

        $pendingPlanRequestsCount = PlanRequest::where('status', 'pending')->count();

    $latestPlanRequests = PlanRequest::with('user')->latest()->take(5)->get();
    $adminMessagesCount = AdminMessage::count(); // عدد الرسائل
    $latestAdminMessages = AdminMessage::with('user')->latest()->take(5)->get(); // آخر 5 رسائل


      // Pending Contacts (لم يتم الرد عليها من الأدمن)
    $pendingContactMessagesCount = Contact::whereNotIn(
        'id',
        AdminMessage::whereNotNull('contact_id')->pluck('contact_id')
    )->count();




    // آخر 5 رسائل لم يتم الرد عليها
$latestPendingContacts = Contact::whereNotIn(
    'id',
    AdminMessage::whereNotNull('contact_id')->pluck('contact_id')
)->latest()->take(5)->get();

        // باقي الجداول نفس الفكرة

        return view('admin.dashboard', compact(
            'usersCount', 'coursesCount', 'contactCount','adminMessageCount','planRequestCount',   'adminMessagesCount',
        'latestPlanRequests',
        'latestAdminMessages',
        'pendingPlanRequestsCount',
         'pendingContactMessagesCount',
         'latestPendingContacts'
        ));
    }

  public function manageUsers(Request $request)
{
    $query = User::query();
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
    }
    $users = $query->orderBy('id','desc')->paginate(10);
    return view('admin.users.index', compact('users'));
}


public function createUser()
{
    return view('admin.users.create');
}

// Store
public function storeUser(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|string'
    ]);

   User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->route('admin.users')->with('success','User created successfully!');
}

// Edit page
public function editUser(User $user)
{
    return view('admin.users.edit', compact('user'));
}

// public function updateUser(Request $request, User $user)
// {
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|email|unique:users,email,' . $user->id,
//         'role' => 'required|in:admin,user',
//     ]);

//     $user->update($request->only('name','email','role'));

//     if($request->filled('password')){
//         $user->update(['password' => Hash::make($request->password)]);
//     }

//     return redirect()->route('admin.users')->with('success','User updated successfully!');
// }



public function updateUser(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:admin,user', // <- فقط القيم المسموح بها
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    // فقط إذا اختار الادمن دور صالح نحدثه
    if (in_array($request->role, ['admin','user'])) {
        $user->role = $request->role;
    }

    // تحديث كلمة المرور إذا تم تعبئتها
    if($request->filled('password')){
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('admin.users')->with('success','User updated successfully!');
}


public function destroyUser(User $user)
{
    $user->delete();
    return redirect()->route('admin.users')->with('success','User deleted successfully!');
}



public function manageContacts(Request $request)
{
    $query = Contact::query();

    // فلترة بالاسم الأول، الاسم الأخير أو البريد
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
        });
    }

$contacts = $query->orderBy('id','desc')->with('adminMessage')->paginate(10);

    return view('admin.contacts.index', compact('contacts'));
}


public function destroyContact(Contact $contact)
{
    $contact->delete();
    return redirect()->route('admin.contacts')->with('success', 'Contact message deleted successfully!');
}








// Index
public function manageCourses(Request $request)
{
    $query = Course::query();
    if($request->has('search') && $request->search != ''){
        $query->where('title','like',"%{$request->search}%");
    }
    $courses = $query->orderBy('id','desc')->paginate(10);
    return view('admin.courses.index', compact('courses'));
}

// Create
public function createCourse() { return view('admin.courses.create'); }

// Store
public function storeCourse(Request $request){
    $request->validate([
        'title'=>'required|string|max:255',
        'type'=>'required|string',
        'price'=>'required|numeric|min:0',
        'video_link'=>'nullable|url'
    ]);
    Course::create($request->all());
    return redirect()->route('admin.courses')->with('success','Course created successfully!');
}

// Edit
public function editCourse(Course $course){ return view('admin.courses.edit', compact('course')); }

// Update
public function updateCourse(Request $request, Course $course){
    $request->validate([
        'title'=>'required|string|max:255',
        'type'=>'required|string',
        'price'=>'required|numeric|min:0',
        'video_link'=>'nullable|url'
    ]);
    $course->update($request->all());
    return redirect()->route('admin.courses')->with('success','Course updated successfully!');
}

// Delete
public function destroyCourse(Course $course){
    $course->delete();
    return redirect()->route('admin.courses')->with('success','Course deleted successfully!');
}


    // وهكذا لكل جدول تحب تتحكم فيه






// Index
public function managePlanRequests(Request $request)
{
    $query = PlanRequest::with('user');
    if($request->has('search') && $request->search != ''){
        $query->whereHas('user', function($q) use ($request){
            $q->where('name','like',"%{$request->search}%")
              ->orWhere('email','like',"%{$request->search}%");
        });
    }
    $plan_requests = $query->orderBy('id','desc')->paginate(10);
    return view('admin.plan_requests.index', compact('plan_requests'));
}

// Create
public function createPlanRequest()
{
    $users = User::all(); // لاختيار المستخدم
    return view('admin.plan_requests.create', compact('users'));
}

// Store
public function storePlanRequest(Request $request)
{
    $request->validate([
        'user_id'=>'required|exists:users,id',
        'plan'=>'required|string|max:255',
        'whatsapp'=>'required|string|max:20',
        'status'=>'required|in:pending,approved,rejected',
    ]);

    PlanRequest::create($request->all());

    return redirect()->route('admin.plan_requests')->with('success','Plan Request created successfully!');
}

// Edit
public function editPlanRequest(PlanRequest $plan_request)
{
    $users = User::all();
    return view('admin.plan_requests.edit', compact('plan_request','users'));
}

// Update
public function updatePlanRequest(Request $request, PlanRequest $plan_request)
{
    $request->validate([
        'user_id'=>'required|exists:users,id',
        'plan'=>'required|string|max:255',
        'whatsapp'=>'required|string|max:20',
        'status'=>'required|in:pending,approved,rejected',
    ]);

    $plan_request->update($request->all());

    return redirect()->route('admin.plan_requests')->with('success','Plan Request updated successfully!');
}

// Delete
public function destroyPlanRequest(PlanRequest $plan_request)
{
    $plan_request->delete();
    return redirect()->route('admin.plan_requests')->with('success','Plan Request deleted successfully!');
}





//


// Index
public function adminMessages(Request $request)
{
    $query = AdminMessage::with('user');

    if($request->has('search') && $request->search != ''){
        $query->whereHas('user', function($q) use ($request){
            $q->where('name','like',"%{$request->search}%")
              ->orWhere('email','like',"%{$request->search}%");
        });
    }

    $messages = $query->latest()->paginate(10);
    return view('admin.messages.index', compact('messages'));
}

// Create
// public function createAdminMessage()
// {
//     $users = User::all();
//     return view('admin.messages.create', compact('users'));
// }


public function createAdminMessage(Request $request)
{
    $users = User::all();
    $selectedUser = null;

    // إذا جاء user_id في الـ query string
    if ($request->has('user_id')) {
        $selectedUser = User::find($request->user_id);
    }

    return view('admin.messages.create', compact('users', 'selectedUser'));
}


// Store
public function storeAdminMessage(Request $request)
{
    $request->validate([
        'user_id'=>'required|exists:users,id',
        'message'=>'required|string|max:1000',
    ]);

    AdminMessage::create([
        'admin_id'=>auth()->id(),
        'user_id'=>$request->user_id,
        'contact_id' => $request->contact_id, 
        'message'=>$request->message,
        'is_read'=>false,
    ]);

    return redirect()->route('admin.messages')->with('success','Message sent successfully!');
}

// Edit
public function editAdminMessage(AdminMessage $admin_message)
{
    $users = User::all();
    return view('admin.messages.edit', compact('admin_message','users'));
}

// Update
public function updateAdminMessage(Request $request, AdminMessage $admin_message)
{
    $request->validate([
        'user_id'=>'required|exists:users,id',
        'message'=>'required|string|max:1000',
        'is_read'=>'required|boolean',
    ]);

    $admin_message->update([
        'user_id'=>$request->user_id,
        'message'=>$request->message,
        'is_read'=>$request->is_read,
    ]);

    return redirect()->route('admin.messages')->with('success','Message updated successfully!');
}

// Delete
public function destroyAdminMessage(AdminMessage $admin_message)
{
    $admin_message->delete();
    return redirect()->route('admin.messages')->with('success','Message deleted successfully!');
}




}
