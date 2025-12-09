<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.add_new_task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('tasks.store') }}">
                        @csrf

                        <!-- Naziv rada (HR) -->
                        <div class="mb-4">
                            <x-input-label for="naziv_hr" :value="__('messages.task_title_croatian')" />
                            <x-text-input id="naziv_hr" class="block mt-1 w-full" type="text" name="naziv_hr" :value="old('naziv_hr')" required autofocus />
                            <x-input-error :messages="$errors->get('naziv_hr')" class="mt-2" />
                        </div>

                        <!-- Naziv rada (EN) -->
                        <div class="mb-4">
                            <x-input-label for="naziv_en" :value="__('messages.task_title_english')" />
                            <x-text-input id="naziv_en" class="block mt-1 w-full" type="text" name="naziv_en" :value="old('naziv_en')" required />
                            <x-input-error :messages="$errors->get('naziv_en')" class="mt-2" />
                        </div>

                        <!-- Zadatak rada -->
                        <div class="mb-4">
                            <x-input-label for="zadatak" :value="__('messages.task_description')" />
                            <textarea id="zadatak" name="zadatak" rows="4"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>{{ old('zadatak') }}</textarea>
                            <x-input-error :messages="$errors->get('zadatak')" class="mt-2" />
                        </div>

                        <!-- Tip studija -->
                        <div class="mb-4">
                            <x-input-label for="tip_studija" :value="__('messages.study_type')" />
                            <select id="tip_studija" name="tip_studija"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="">{{ __('messages.select_study_type') }}</option>
                                <option value="stručni" {{ old('tip_studija') === 'stručni' ? 'selected' : '' }}>{{ __('messages.professional') }}</option>
                                <option value="preddiplomski" {{ old('tip_studija') === 'preddiplomski' ? 'selected' : '' }}>{{ __('messages.undergraduate') }}</option>
                                <option value="diplomski" {{ old('tip_studija') === 'diplomski' ? 'selected' : '' }}>{{ __('messages.graduate') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('tip_studija')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('messages.create_task') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>