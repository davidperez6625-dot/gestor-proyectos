<x-mail::message>
# ¡Nuevo Proyecto Registrado!

Hola **{{ $project->user->name }}**, se ha creado exitosamente tu proyecto en el sistema:

- **Título:** {{ $project->title }}
- **Estado:** {{ ucfirst(str_replace('_', ' ', $project->status)) }}
- **Fecha límite:** {{ $project->due_date->format('d/m/Y') }}

<x-mail::button :url="route('projects.show', $project)">
Ver Proyecto
</x-mail::button>

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>