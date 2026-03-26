<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">My Tasks</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('tasks.create') }}"
           class="mb-6 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + New Task
        </a>

        <div class="space-y-3 mt-4">
            @forelse($tasks as $task)
                <div class="bg-white p-4 rounded shadow flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $task->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $task->description }}</p>
                        <span class="text-xs px-2 py-1 rounded mt-1 inline-block
                            {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                    onclick="return confirm('Delete this task?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No tasks yet. Create one!</p>
            @endforelse
        </div>
    </div>
</x-app-layout>