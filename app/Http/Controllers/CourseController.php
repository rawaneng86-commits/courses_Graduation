<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     */
    public function index()
    {
        $courses = Course::latest()->get();
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created course.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title'       => 'required|string|max:255',
    //         'description' => 'required|string',
    //         'type'        => 'required|in:free,paid',
    //         'price'       => 'nullable|required_if:type,paid|numeric|min:0',
    //         'video_link'  => 'nullable|url',
    //         'thumbnail'   => 'nullable|url',
    //     ]);

    //     $course = Course::create([
    //         'title'       => $request->title,
    //         'description' => $request->description,
    //         'type'        => $request->type,
    //         'price'       => $request->type === 'paid' ? $request->price : null,
    //         'video_link'  => $request->video_link,
    //         'thumbnail'   => $request->thumbnail
    //             // ?? 'https://via.placeholder.com/600x400?text=Course+Image',
    //     ]);

    //     return redirect()->route('courses.index')
    //              ->with('success', 'Course created successfully');
    // }


    public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required',
        'price' => 'nullable|numeric',
        'video_link' => 'nullable|url',
    ]);

    $data['thumbnail'] = 'https://kmwade.com/wp-content/uploads/Host-training-seminars-or-courses.gif';

    Course::create($data);

    return redirect()->route('courses.index')
        ->with('success', 'Course created successfully');
}


    /**
     * Display the specified course.
     */
    public function show($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.show', compact('course'));
    }



      public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    // public function update(Request $request, $id)
    // {
    //     $course = Course::findOrFail($id);

    //     $request->validate([
    //         'title'       => 'sometimes|required|string|max:255',
    //         'description' => 'sometimes|required|string',
    //         'type'        => 'sometimes|required|in:free,paid',
    //         'price'       => 'nullable|required_if:type,paid|numeric|min:0',
    //         'video_link'  => 'nullable|url',
    //         'thumbnail'   => 'nullable|url',
    //     ]);

    //     $course->update([
    //         'title'       => $request->title       ?? $course->title,
    //         'description' => $request->description ?? $course->description,
    //         'type'        => $request->type        ?? $course->type,
    //         'price'       => $request->type === 'paid'
    //                             ? $request->price
    //                             : ($request->type === 'free' ? null : $course->price),
    //         'video_link'  => $request->video_link  ?? $course->video_link,
    //         'thumbnail'   => $request->thumbnail   ?? $course->thumbnail,
    //     ]);

    //     return response()->json([
    //         'message' => 'Course updated successfully',
    //         'course'  => $course
    //     ]);
    // }



     public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // Validate request
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:free,paid',
            'price'       => 'nullable|required_if:type,paid|numeric|min:0',
            'video_link'  => 'nullable|url',
            'thumbnail'   => 'nullable|url',
        ]);

        // Adjust price if course type is free
        if ($data['type'] === 'free') {
            $data['price'] = null;
        }

        $course->update($data);

            return redirect()->route('courses.show', $course->id)
                         ->with('success', 'Course updated successfully');
    }


    /**
     * Remove the specified course.
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')
                 ->with('success', 'Course deleted successfully');
    }
}
