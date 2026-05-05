<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('order')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'integer|default:0'
        ]);

        $data = $request->only('title', 'content', 'order');
        $data['is_active'] = $request->has('is_active');
        $data['is_pinned'] = $request->has('is_pinned');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('slides', 'public');
        }

        Slide::create($data);

        return redirect()->route('admin.slides.index')->with('success', 'Diapositiva creada.');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'integer'
        ]);

        $data = $request->only('title', 'content', 'order');
        $data['is_active'] = $request->has('is_active');
        $data['is_pinned'] = $request->has('is_pinned');

        if ($request->hasFile('image')) {
            if ($slide->image_path) {
                Storage::disk('public')->delete($slide->image_path);
            }
            $data['image_path'] = $request->file('image')->store('slides', 'public');
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'Diapositiva actualitzada.');
    }

    public function destroy(Slide $slide)
    {
        if ($slide->image_path) {
            Storage::disk('public')->delete($slide->image_path);
        }
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Diapositiva eliminada.');
    }

    public function togglePin(Slide $slide)
    {
        $slide->is_pinned = !$slide->is_pinned;
        $slide->save();
        return back()->with('success', 'Estat fixat modificat.');
    }
}
