<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Prikaži prijave za nastavnika
     */
    public function index(): View
    {
        $tasks = Task::where('nastavnik_id', Auth::id())
            ->with(['applications.student'])
            ->get();

        return view('tasks.applications', compact('tasks'));
    }

    /**
     * Student se prijavljuje na rad
     */
    public function store(Request $request, Task $task): RedirectResponse
    {
        // Provjeri da li student već ima prihvaćenu prijavu
        $acceptedApplication = TaskApplication::where('student_id', Auth::id())
            ->where('status', 'accepted')
            ->first();

        if ($acceptedApplication) {
            return redirect()->back()
                ->with('error', __('messages.already_accepted_student'));
        }

        // BONUS: Provjeri da student nema više od 5 prijava
        $existingApplications = TaskApplication::where('student_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        if ($existingApplications >= 5) {
            return redirect()->back()
                ->with('error', __('messages.max_applications_reached'));
        }

        // Provjeri da li je već prijavljen na ovaj rad
        $existing = TaskApplication::where('task_id', $task->id)
            ->where('student_id', Auth::id())
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', __('messages.already_applied'));
        }

        // Provjeri da li je rad već prihvaćen
        if ($task->isAccepted()) {
            return redirect()->back()
                ->with('error', __('messages.task_already_accepted'));
        }

        $validated = $request->validate([
            'priority' => 'required|integer|min:1|max:5',
        ]);

        // Provjeri da li već postoji prijava s tim prioritetom
        $priorityExists = TaskApplication::where('student_id', Auth::id())
            ->where('priority', $validated['priority'])
            ->where('status', 'pending')
            ->exists();

        if ($priorityExists) {
            return redirect()->back()
                ->with('error', __('messages.priority_already_used'));
        }

        TaskApplication::create([
            'task_id' => $task->id,
            'student_id' => Auth::id(),
            'priority' => $validated['priority'],
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')
            ->with('success', __('messages.application_submitted'));
    }

    /**
     * Prihvati prijavu studenta (BONUS: samo prioritet 1)
     */
    public function accept(TaskApplication $application): RedirectResponse
    {
        // Provjeri da je nastavnik vlasnik rada
        if ($application->task->nastavnik_id !== Auth::id()) {
            abort(403);
        }

        // BONUS: Prihvati samo ako je prioritet 1
        if ($application->priority !== 1) {
            return redirect()->back()
                ->with('error', __('messages.only_priority_one'));
        }

        // Provjeri da li je rad već prihvaćen
        if ($application->task->isAccepted()) {
            return redirect()->back()
                ->with('error', __('messages.task_already_accepted'));
        }

        DB::transaction(function () use ($application) {
            // Prihvati ovu prijavu
            $application->update(['status' => 'accepted']);

            // Odbaci sve ostale prijave na ovaj rad
            TaskApplication::where('task_id', $application->task_id)
                ->where('id', '!=', $application->id)
                ->update(['status' => 'rejected']);

            // Odbaci sve ostale prijave ovog studenta
            TaskApplication::where('student_id', $application->student_id)
                ->where('id', '!=', $application->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return redirect()->route('applications.index')
            ->with('success', __('messages.application_accepted'));
    }

    /**
     * Prikaži moje prijave (za studenta)
     */
    public function myApplications(): View
    {
        $applications = TaskApplication::where('student_id', Auth::id())
            ->with('task.nastavnik')
            ->orderBy('priority')
            ->get();

        return view('applications.my', compact('applications'));
    }
}
