@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        <strong class="font-bold">Revisa los siguientes errores:</strong>
        <ul class="list-disc list-inside mt-2 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Título del Proyecto *</label>
        <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}" required minlength="3" maxlength="255"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('title') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Descripción *</label>
        <textarea name="description" rows="4" required minlength="10"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Estado *</label>
            <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                @foreach(['pendiente' => 'Pendiente', 'en_progreso' => 'En Progreso', 'completado' => 'Completado'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $project->status ?? 'pendiente') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Fecha Límite *</label>
            <input type="date" name="due_date" value="{{ old('due_date', isset($project) ? $project->due_date->format('Y-m-d') : '') }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('due_date') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Etiquetas (Relación M:N)</label>
        <div class="flex flex-wrap gap-3">
            @php $selectedTags = old('tags', isset($project) ? $project->tags->pluck('id')->toArray() : []); @endphp
            @foreach($tags as $tag)
                <label class="inline-flex items-center space-x-2 bg-gray-100 px-3 py-1 rounded">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                    <span>{{ $tag->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nota de Asignación (Dato extra en tabla pivote)</label>
        <input type="text" name="assigned_note" maxlength="255"
               value="{{ old('assigned_note', isset($project) && $project->tags->first() ? $project->tags->first()->pivot->assigned_note : '') }}"
               placeholder="Ej. Prioridad alta para entrega"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Archivos Adjuntos (Múltiples, máx 5MB c/u)</label>
        <input type="file" name="files[]" multiple class="mt-1 block w-full text-sm text-gray-600">
        @error('files.*') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div class="pt-4 flex justify-end gap-2">
        <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancelar</a>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Guardar Proyecto</button>
    </div>
</div>