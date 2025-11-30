@extends('layouts.app')

@section('content')
@if(auth()->user()->is($project->owner))
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold">Ažuriraj projekt</h1>
</div>
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <form action="{{ route('projects.update', $project) }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Naziv projekta</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required value="{{ $project->name }}">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Opis projekta</label>
            <textarea name="description" id="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ $project->description }}</textarea>
        </div>
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-700">Cijena projekta</label>
            <input type="number" name="price" id="price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required value="{{ $project->price }}">
        </div>
        <div class="mb-4">
            <label for="start_date" class="block text-sm font-medium text-gray-700">Datum početka</label>
            <input type="date" name="start_date" id="start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required value="{{ $project->start_date }}">
        </div>
        <div class="mb-4">
            <label for="end_date" class="block text-sm font-medium text-gray-700">Datum završetka</label>
            <input type="date" name="end_date" id="end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ $project->end_date }}">
        </div>
        <div class="mb-4">
            <label for="completed_tasks" class="block text-sm font-medium text-gray-700">Obavljeni poslovi</label>
            <textarea name="completed_tasks" id="completed_tasks" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $project->completed_tasks }}</textarea>
        </div>
        <div class="mb-4">
            <label for="members" class="block text-sm font-medium text-gray-700 mb-2">Članovi projekta</label>
            <p class="text-sm text-gray-500 mb-2">Držite Ctrl (ili Cmd na Mac) za odabir više korisnika. Voditelj projekta ({{ $project->owner->name }}) će automatski biti uključen kao član.</p>
            <select name="members[]" id="members" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" multiple size="8">
                @foreach ($users as $user)
                    @if ($user->id !== $project->owner_id)
                        <option value="{{ $user->id }}" {{ $project->members->contains($user->id) ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="flex justify-center mx-auto py-6 px-full sm:px-6 lg:px-8 mt-4 mb-4">
            <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded-md text-lg">Ažuriraj projekt</button>
        </div>
    </form>
</div>
@elseif($project->members->contains(auth()->user()->id))
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold">Ažuriraj obavljene poslove</h1>
    <p class="text-gray-600 mt-2">Kao član projektnog tima, možete ažurirati samo obavljene poslove.</p>
</div>
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <form action="{{ route('projects.update', $project) }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="completed_tasks" class="block text-sm font-medium text-gray-700">Obavljeni poslovi</label>
            <textarea name="completed_tasks" id="completed_tasks" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="6">{{ $project->completed_tasks }}</textarea>
        </div>
        <div class="flex justify-center mx-auto py-6 px-full sm:px-6 lg:px-8 mt-4 mb-4">
            <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded-md text-lg">Ažuriraj obavljene poslove</button>
        </div>
    </form>
</div>
@else
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <p>Nemate pristup ovom projektu.</p>
    </div>
</div>
@endif
@endsection