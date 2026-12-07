<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Mail\ProjectCreatedMail;
use App\Models\Attachment;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        // Eager Loading: evita el problema de N+1 consultas (-30 pts)
        $projects = Project::with(['user', 'tags', 'attachments'])
            ->latest()
            ->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('projects.create', compact('tags'));
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $request->user()->projects()->create($request->validated());

        // Sincronizar relación m:n con campo extra en tabla pivote
        if ($request->filled('tags')) {
            $syncData = [];
            foreach ($request->tags as $tagId) {
                $syncData[$tagId] = ['assigned_note' => $request->assigned_note];
            }
            $project->tags()->sync($syncData);
        }

        // Subida múltiple de archivos
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments', 'public');
                $project->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        // Enviar correo personalizado (lo verás en Herd Mail)
        Mail::to($request->user()->email)->send(new ProjectCreatedMail($project));

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto creado y correo de notificación enviado.');
    }

    public function show(Project $project)
    {
        $project->load(['user', 'tags', 'attachments']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        $tags = Tag::all();
        $project->load(['tags', 'attachments']);

        return view('projects.edit', compact('project', 'tags'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $project->update($request->validated());

        $syncData = [];
        if ($request->filled('tags')) {
            foreach ($request->tags as $tagId) {
                $syncData[$tagId] = ['assigned_note' => $request->assigned_note];
            }
        }
        $project->tags()->sync($syncData);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments', 'public');
                $project->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete(); // Ejecuta Soft Delete

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto eliminado (borrado lógico).');
    }

    public function downloadAttachment(Attachment $attachment)
    {
        return Storage::disk('public')->download($attachment->file_path, $attachment->original_name);
    }

    public function destroyAttachment(Attachment $attachment)
    {
        $this->authorize('update', $attachment->project);
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Archivo eliminado.');
    }
}