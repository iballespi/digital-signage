<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Slide;
use Illuminate\Http\Request;

class ScreenController extends Controller
{
    public function index()
    {
        $screens = Screen::all();
        return view('admin.screens.index', compact('screens'));
    }

    public function create()
    {
        $slides = Slide::where('is_active', true)->get();
        return view('admin.screens.create', compact('slides'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'content_order' => 'required|in:web_first,manual_first',
            'slides' => 'array'
        ]);

        $screen = Screen::create($request->only('name', 'location', 'content_order'));
        
        if ($request->has('slides')) {
            $screen->slides()->sync($request->slides);
        }

        return redirect()->route('admin.screens.index')->with('success', 'Pantalla creada correctament.');
    }

    public function edit(Screen $screen)
    {
        $slides = Slide::where('is_active', true)->get();
        return view('admin.screens.edit', compact('screen', 'slides'));
    }

    public function update(Request $request, Screen $screen)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'content_order' => 'required|in:web_first,manual_first',
            'slides' => 'array'
        ]);

        $screen->update($request->only('name', 'location', 'content_order'));
        
        if ($request->has('slides')) {
            $screen->slides()->sync($request->slides);
        } else {
            $screen->slides()->detach();
        }

        return redirect()->route('admin.screens.index')->with('success', 'Pantalla actualitzada.');
    }

    public function destroy(Screen $screen)
    {
        $screen->delete();
        return redirect()->route('admin.screens.index')->with('success', 'Pantalla eliminada.');
    }

    public function toggleBlock(Screen $screen)
    {
        $screen->is_blocked = !$screen->is_blocked;
        $screen->save();
        return back()->with('success', 'Estat de la pantalla modificat.');
    }
}
