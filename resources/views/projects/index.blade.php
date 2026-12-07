<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Proyectos ({{ auth()->user()->isAdmin() ? 'Modo Admin' : 'Usuario' }})
            </h2>
            <a href="{{ route('projects.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                + Nuevo Proyecto
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                        <th class="py-3">Título</th>
                        <th class="py-3">Autor</th>
                        <th class="py-3">Etiquetas</th>
                        <th class="py-3">Estado</th>
                        <th class="py-3">Entrega</th>
                        <th class="py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($projects as $project)
                        <tr>
                            <td class="py-3 font-medium">
                                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:underline">{{ $project->title }}</a>
                            </td>
                            <td class="py-3 text-sm text-gray-600">{{ $project->user->name }}</td>
                            <td class="py-3">
                                @foreach($project->tags as $tag)
                                    <span class="text-xs text-white px-2 py-0.5 rounded" style="background-color: {{ $tag->color }}">{{ $tag->name }}</span>
                                @endforeach
                            </td>
                            <td class="py-3 text-sm">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                            <td class="py-3 text-sm">{{ $project->due_date->format('d/m/Y') }}</td>
                            <td class="py-3 text-right space-x-2 text-sm">
                                <a href="{{ route('projects.show', $project) }}" class="text-gray-600 hover:underline">Ver</a>
                                @can('update', $project)
                                    <a href="{{ route('projects.edit', $project) }}" class="text-blue-600 hover:underline">Editar</a>
                                @endcan
                                @can('delete', $project)
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar proyecto?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $projects->links() }}</div>
        </div>
    </div>
</x-app-layout> 