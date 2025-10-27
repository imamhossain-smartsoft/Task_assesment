<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('modules.contents')->latest()->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'required|string',
            'feature_video' => 'nullable|file|mimes:mp4,avi,mpeg,mov|max:51200',
            'price'         => 'nullable|numeric',
            'level'         => 'required|in:beginner,intermediate,advanced',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('feature_video') && $request->file('feature_video')->isValid()) {
                $validated['feature_video'] = $request->file('feature_video')->store('courses/videos', 'public');
            }

            $course = Course::create($validated);

            if ($request->modules) {
                foreach ($request->modules as $moduleData) {
                    $module = $course->modules()->create([
                        'title'       => $moduleData['title'] ?? '',
                        'description' => $moduleData['description'] ?? '',
                    ]);

                    if (!empty($moduleData['contents'])) {
                        foreach ($moduleData['contents'] as $contentData) {
                            $module->contents()->create([
                                'title'         => $contentData['title'] ?? '',
                                'type'          => $contentData['type'] ?? 'text',
                                'content'       => $contentData['content'] ?? null,
                                'external_link' => $contentData['external_link'] ?? null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $course = Course::with('modules.contents')->findOrFail($id);
        return view('courses.show', compact('course'));
    }

    public function edit($id)
    {
        $course = Course::with('modules.contents')->findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'required|string',
            'feature_video' => 'nullable|file|mimes:mp4,avi,mpeg,mov|max:51200',
            'price'         => 'nullable|numeric',
            'level'         => 'required|in:beginner,intermediate,advanced',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('feature_video') && $request->file('feature_video')->isValid()) {
                $validated['feature_video'] = $request->file('feature_video')->store('courses/videos', 'public');
            }

            $course->update($validated);
            $course->modules()->delete();

            if ($request->modules) {
                foreach ($request->modules as $moduleData) {
                    $module = $course->modules()->create([
                        'title'       => $moduleData['title'] ?? '',
                        'description' => $moduleData['description'] ?? '',
                    ]);

                    if (!empty($moduleData['contents'])) {
                        foreach ($moduleData['contents'] as $contentData) {
                            $module->contents()->create([
                                'title'         => $contentData['title'] ?? '',
                                'type'          => $contentData['type'] ?? 'text',
                                'content'       => $contentData['content'] ?? null,
                                'external_link' => $contentData['external_link'] ?? null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
