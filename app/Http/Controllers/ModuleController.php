<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{

    public function index()
    {

    }


    public function create()
    {

    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $module = Module::create($validated);

        return response()->json(['success' => true, 'module' => $module]);
    }


    public function show(Module $module)
    {
        //
    }


    public function edit(Module $module)
    {

    }


    public function update(Request $request, Module $module)
    {

    }


    public function destroy(Module $module)
    {

    }
}
