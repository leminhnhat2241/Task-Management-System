<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Task') }}: {{ $task->title }}
            </h2>

            <a href="{{ route('tasks.edit', $task) }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                {{ __('Edit') }}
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
                    <div class="space-y-4">
                        <div>
                            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Project') }}</div>
                            <div class="text-sm">
                                @if ($task->project)
                                    <a href="{{ route('projects.show', $task->project) }}" class="underline text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">
                                        {{ $task->project->name }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Status') }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $task->status }}</div>
                        </div>

                        <div>
                            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Description') }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $task->description ?: '—' }}</div>
                        </div>

                        <div>
                            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Created') }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ optional($task->created_at)->format('Y-m-d H:i') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 mt-6">
                        <a href="{{ route('tasks.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Back') }}
                        </a>

                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Delete this task?') }}');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>
                                {{ __('Delete') }}
                            </x-danger-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
