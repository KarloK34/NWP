<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.applications_to_tasks') }}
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

            <div class="space-y-6">
                @forelse($tasks as $task)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            {{ app()->getLocale() === 'hr' ? $task->naziv_hr : $task->naziv_en }}
                        </h3>

                        @if($task->applications->isEmpty())
                        <p class="text-gray-500">{{ __('messages.no_applications_to_this_task') }}</p>
                        @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            {{ __('messages.student') }}
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            {{ __('messages.email') }}
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            {{ __('messages.priority') }}
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            {{ __('messages.status') }}
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            {{ __('messages.action') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($task->applications->sortBy('priority') as $application)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $application->student->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $application->student->email }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $application->priority }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if($application->status === 'accepted') bg-green-100 text-green-800
                                                            @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                                            @else bg-yellow-100 text-yellow-800
                                                            @endif">
                                                @if($application->status === 'accepted') {{ __('messages.accepted') }}
                                                @elseif($application->status === 'rejected') {{ __('messages.rejected') }}
                                                @else {{ __('messages.pending') }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($application->status === 'pending')
                                            @if($application->priority === 1)
                                            <form method="POST" action="{{ route('applications.accept', $application) }}" class="inline">
                                                @csrf
                                                <x-primary-button>
                                                    {{ __('messages.accept') }}
                                                </x-primary-button>
                                            </form>
                                            @else
                                            <span class="text-gray-400">{{ __('messages.only_priority_one') }}</span>
                                            @endif
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-500 text-center">
                        {{ __('messages.no_created_tasks') }}
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>