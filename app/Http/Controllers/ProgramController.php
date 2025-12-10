<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Category;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        // Ambil program terbaru dengan relasi category + pagination
        $programs = Program::with('category')->latest()->paginate(10);
        $categories = Category::all();

        return view('programs.index', compact('programs', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'due_date'    => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        Program::create($request->only('title', 'category_id', 'due_date', 'description'));

        return redirect()->route('program.index')
            ->with('success', 'Program created successfully!');
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'due_date'    => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $program->update($request->only('title', 'category_id', 'due_date', 'description'));

        return redirect()->route('program.index')
            ->with('success', 'Program updated successfully!');
    }

    public function updateStatus(Request $request, Program $program)
    {
        $request->validate([
            'status' => 'required|in:pending,process,finished',
        ]);

        $program->update(['status' => $request->status]);

        return redirect()->route('program.index')->with('success', 'Program status updated!');
    }

    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('program.index')
            ->with('success', 'Program deleted successfully!');
    }
}
