<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Task;
use App\Models\TaskApplication;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Prikaži sve radove za studente
     */
    public function index(): View
    {
        // Provjeri da li student već ima prihvaćenu prijavu
        $hasAcceptedApplication = TaskApplication::where('student_id', Auth::id())
            ->where('status', 'accepted')
            ->exists();

        $tasks = Task::with(['nastavnik', 'applications' => function ($query) {
            $query->where('student_id', Auth::id());
        }])
            ->whereDoesntHave('applications', function ($query) {
                $query->where('status', 'accepted');
            })
            ->get();

        return view('tasks.index', compact('tasks', 'hasAcceptedApplication'));
    }

    /**
     * Prikaži formu za dodavanje rada
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Spremi novi rad
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'naziv_hr' => 'required|string|max:255',
            'naziv_en' => 'required|string|max:255',
            'zadatak' => 'required|string',
            'tip_studija' => 'required|in:stručni,preddiplomski,diplomski',
        ]);

        Task::create([
            'naziv_hr' => $validated['naziv_hr'],
            'naziv_en' => $validated['naziv_en'],
            'zadatak' => $validated['zadatak'],
            'tip_studija' => $validated['tip_studija'],
            'nastavnik_id' => Auth::id(),
        ]);

        return redirect()->route('tasks.create')
            ->with('success', __('messages.task_created'));
    }
}
