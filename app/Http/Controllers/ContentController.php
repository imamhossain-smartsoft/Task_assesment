<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{

    public function index()
    {
        //
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'nullable|string',
            'external_link' => 'nullable|url',
        ]);

        $content = Content::create($validated);

        return response()->json(['success' => true, 'content' => $content]);
    }



    public function show(Content $content)
    {
        //
    }


    public function edit(Content $content)
    {
        //
    }


    public function update(Request $request, Content $content)
    {
        //
    }


    public function destroy(Content $content)
    {
        //
    }
}
