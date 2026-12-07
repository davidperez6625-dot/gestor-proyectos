<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $project->title }}</h2>
            <a href="{{ route('projects.index') }}" class="text-sm text-gray-600 hover:underline">← Volver</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
            <p class="text-gray-700">{{ $project->description }}</p>
            <div class="text-sm text-gray-500">
                <strong>Creado por:</strong> {{ $project->user->name }} |
                <strong>Estado:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }} |
                <strong>Fecha límite:</strong> {{ $project->due_date->format('d/m/Y') }}
            </div>

            <div>
                <strong class="text-sm">Etiquetas:</strong>
                @forelse($project->tags as $tag)
                    <span class="text-xs text-white px-2 py-1 rounded ml-1" style="background-color: {{ $tag->color }}">
                        {{ $tag->name }} @if($tag->pivot->assigned_note) ({{ $tag->pivot->assigned_note }}) @endif
                    </span>
                @empty
                    <span class="text-sm text-gray-400">Sin etiquetas</span>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h3 class="font-semibold text-lg mb-3">Archivos Adjuntos ({{ $project->attachments->count() }})</h3>
            @forelse($project->attachments as $attachment)
                <div class="flex justify-between items-center py-2 border-b">
                    <span>{{ $attachment->original_name }}</span>
                    <div class="space-x-3">
                        <a href="{{ route('attachments.download', $attachment) }}" class="text-indigo-600 text-sm hover:underline">Descargar</a>
                        @can('update', $project)
                            <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 text-sm hover:underline">Eliminar</button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">No hay archivos adjuntos en este proyecto.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>