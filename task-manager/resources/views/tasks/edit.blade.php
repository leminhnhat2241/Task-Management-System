<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
			{{ __('Edit Task') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<form method="POST" action="{{ route('tasks.update', $task) }}">
						@csrf
						@method('PUT')

						<div>
							<x-input-label for="project_id" :value="__('Project')" />
							<select id="project_id" name="project_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
								<option value="" disabled>{{ __('Select a project') }}</option>
								@foreach ($projects as $project)
									<option value="{{ $project->id }}" {{ (string) old('project_id', $task->project_id) === (string) $project->id ? 'selected' : '' }}>
										{{ $project->name }}
									</option>
								@endforeach
							</select>
							<x-input-error :messages="$errors->get('project_id')" class="mt-2" />
						</div>

						<div class="mt-4">
							<x-input-label for="title" :value="__('Title')" />
							<x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $task->title)" required autofocus />
							<x-input-error :messages="$errors->get('title')" class="mt-2" />
						</div>

						<div class="mt-4">
							<x-input-label for="description" :value="__('Description')" />
							<textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $task->description) }}</textarea>
							<x-input-error :messages="$errors->get('description')" class="mt-2" />
						</div>

						<div class="mt-4">
							<x-input-label for="status" :value="__('Status')" />
							<select id="status" name="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
								@php
									$statuses = ['todo' => 'Todo', 'doing' => 'Doing', 'done' => 'Done'];
								@endphp
								@foreach ($statuses as $value => $label)
									<option value="{{ $value }}" {{ old('status', $task->status) === $value ? 'selected' : '' }}>
										{{ $label }}
									</option>
								@endforeach
							</select>
							<x-input-error :messages="$errors->get('status')" class="mt-2" />
						</div>

						<div class="flex items-center justify-end gap-3 mt-6">
							<a href="{{ route('tasks.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
								{{ __('Cancel') }}
							</a>

							<x-primary-button>
								{{ __('Save') }}
							</x-primary-button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
