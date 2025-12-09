<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.available_tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @if(isset($hasAcceptedApplication) && $hasAcceptedApplication)
                <div class="mb-4 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded">
                    {{ __('messages.already_accepted_student') }}
                </div>
                @else
                <!-- Forma za prijavu -->
                @forelse($tasks as $task)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ app()->getLocale() === 'hr' ? $task->naziv_hr : $task->naziv_en }}
                        </h3>

                        <p class="text-sm text-gray-600 mb-2">
                            <strong>{{ __('messages.teacher') }}:</strong> {{ $task->nastavnik->name }}
                        </p>

                        <p class="text-sm text-gray-600 mb-2">
                            <strong>{{ __('messages.study_type') }}:</strong> {{ ucfirst($task->tip_studija) }}
                        </p>

                        <p class="text-sm text-gray-700 mb-4">
                            {{ Str::limit($task->zadatak, 150) }}
                        </p>

                        @php
                        $myApplication = $task->applications->firstWhere('student_id', auth()->id());
                        @endphp

                        @if($myApplication)
                        <div class="text-sm text-green-600 font-medium mb-2">
                            {{ __('messages.already_applied') }} ({{ __('messages.priority') }}: {{ $myApplication->priority }})
                        </div>
                        @else
                        <form method="POST" action="{{ route('applications.store', $task) }}" class="mt-4">
                            @csrf
                            <div class="mb-3">
                                <label for="priority_{{ $task->id }}" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ __('messages.priority') }} (1-5):
                                </label>
                                <select name="priority" id="priority_{{ $task->id }}"
                                    class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="">{{ __('messages.select_priority') }}</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                </select>
                            </div>
                            <x-primary-button class="w-full">
                                {{ __('messages.apply') }}
                            </x-primary-button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500">{{ __('messages.no_available_tasks') }}</p>
                </div>
                @endforelse
                @endif

            </div>
        </div>
    </div>
</x-app-layout>