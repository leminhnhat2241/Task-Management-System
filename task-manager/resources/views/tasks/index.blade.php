<x-app-layout>
	<x-slot name="header">
		<div class="flex items-center justify-between">
			<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
				{{ __('Tasks') }}
			</h2>

			<a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
				{{ __('Create') }}
			</a>
		</div>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			@if (session('success'))
				<div class="mb-4 bg-green-50 dark:bg-gray-800 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded">
					{{ session('success') }}
				</div>
			@endif

			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					@if ($tasks->count() === 0)
						<div class="text-sm text-gray-600 dark:text-gray-400">
							{{ __('No tasks yet.') }}
						</div>
					@else
						<div class="overflow-x-auto">
							<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
								<thead>
									<tr>
										<th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
											{{ __('Title') }}
										</th>
										<th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
											{{ __('Project') }}
										</th>
										<th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
											{{ __('Status') }}
										</th>
										<th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
											{{ __('Created') }}
										</th>
										<th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
											{{ __('Actions') }}
										</th>
									</tr>
								</thead>
								<tbody class="divide-y divide-gray-200 dark:divide-gray-700">
									@foreach ($tasks as $task)
										<tr>
											<td class="px-3 py-3 whitespace-nowrap">
												<a href="{{ route('tasks.show', $task) }}" class="underline text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">
													{{ $task->title }}
												</a>
											</td>
											<td class="px-3 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
												@if ($task->project)
													<a href="{{ route('projects.show', $task->project) }}" class="underline hover:text-gray-900 dark:hover:text-gray-100">
														{{ $task->project->name }}
													</a>
												@else
													—
												@endif
											</td>
											<td class="px-3 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
												{{ $task->status }}
											</td>
											<td class="px-3 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
												{{ optional($task->created_at)->format('Y-m-d H:i') }}
											</td>
											<td class="px-3 py-3 whitespace-nowrap">
												<div class="flex items-center justify-end gap-2">
													<a href="{{ route('tasks.edit', $task) }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
														{{ __('Edit') }}
													</a>

													<form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Delete this task?') }}');">
														@csrf
														@method('DELETE')
														<x-danger-button>
															{{ __('Delete') }}
														</x-danger-button>
													</form>
												</div>
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>

						<div class="mt-4">
							{{ $tasks->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
