<?php

namespace App\Http\Controllers\Admin;

use App\Models\Note;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    private const STATUSES = ['draft', 'in_progress', 'reviewed', 'archived'];

    private const STATUS_LABELS = [
        'draft' => 'Borrador',
        'in_progress' => 'En progreso',
        'reviewed' => 'Revisada',
        'archived' => 'Archivada',
    ];

    public function index()
    {
        $notes = Note::with(['assignedUser', 'creator'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.notes.index', [
            'notes' => $notes,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function create()
    {
        return view('admin.notes.create', [
            'journalists' => $this->journalists(),
            'statuses' => self::STATUSES,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateNote($request);
        $validated['created_by'] = auth()->id();
        $validated['is_reviewed'] = $request->boolean('is_reviewed');

        Note::create($validated);

        return redirect()
            ->route('admin.notes.index')
            ->with('success', 'Nota creada correctamente.');
    }

    public function edit(Note $note)
    {
        $note->load(['nameStrips', 'infoStrips']);

        return view('admin.notes.edit', [
            'journalists' => $this->journalists(),
            'note' => $note,
            'statuses' => self::STATUSES,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $this->validateNote($request);
        $validated['is_reviewed'] = $request->boolean('is_reviewed');

        $note->update($validated);

        return redirect()
            ->route('admin.notes.index')
            ->with('success', 'Nota actualizada correctamente.');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()
            ->route('admin.notes.index')
            ->with('success', 'Nota eliminada correctamente.');
    }

    private function validateNote(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['nullable', 'string'],
            'assigned_user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'periodista'),
            ],
            'note_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'observations' => ['nullable', 'string'],
            'is_reviewed' => ['nullable', 'boolean'],
        ]);
    }

    private function journalists()
    {
        return User::where('role', 'periodista')
            ->orderBy('name')
            ->get();
    }
}
