<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $courses = $user->is_admin
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'max:255'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        $query = $user->is_admin
            ? Course::query()
            : $user->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        return response()->json(
            $query->latest()->get(['id', 'name', 'duration', 'fee', 'difficulty'])
        );
    }
}
