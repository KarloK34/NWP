@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold">Kreiraj projekt</h1>
</div>
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('projects.store') }}" method="post">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Naziv projekta</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
            @error('name')
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            @enderror
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Opis projekta</label>
            <textarea name="description" id="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror" required>{{ old('description') }}</textarea>
            @error('description')
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            @enderror
        </div>
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-700">Cijena projekta</label>
            <input type="number" name="price" id="price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('price') border-red-500 @enderror" value="{{ old('price') }}" required>
            @error('price')
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            @enderror
        </div>
        <div class="mb-4">
            <label for="start_date" class="block text-sm font-medium text-gray-700">Datum početka</label>
            <input type="date" name="start_date" id="start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('start_date') border-red-500 @enderror" value="{{ old('start_date') }}" required>
            @error('start_date')
                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
            @enderror
        </div>
        <div class="mb-4">
            <label for="end_date" class="block text-sm font-medium text-gray-700">Datum završetka</label>
            <input type="date" name="end_date" id="end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('end_date') border-red-500 @enderror" value="{{ old('end_date') }}">
            @error('end_date')
                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
            @enderror
        </div>
        <div class="mb-4">
            <label for="members" class="block text-sm font-medium text-gray-700 mb-2">Članovi projekta</label>
            <p class="text-sm text-gray-500 mb-2">Držite Ctrl (ili Cmd na Mac) za odabir više korisnika. Voditelj projekta će automatski biti dodan kao član.</p>
            <select name="members[]" id="members" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" multiple size="8">
                @foreach ($users as $user)
                @if ($user->id !== auth()->user()->id)
                    <option value="{{ $user->id }}" {{ in_array($user->id, old('members', [])) ? 'selected' : '' }}>{{ $user->name }}</option>
                @endif
                @endforeach
            </select>
        </div>
        <div class="flex justify-center mx-auto py-6 px-full sm:px-6 lg:px-8 mt-4 mb-4">
            <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded-md text-lg">Kreiraj projekt</button>
        </div>
    </form>
</div>
@endsection