<?php

namespace App\Http\Controllers\Periodista;

use App\Models\Note;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    private const STATUS_LABELS = [
        'draft' => 'Borrador',
        'in_progress' => 'En progreso',
        'reviewed' => 'Revisada',
        'archived' => 'Archivada',
    ];

    public function index()
    {
        $notes = Note::where('assigned_user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return view('periodista.notes.index', [
            'notes' => $notes,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function edit(Note $note)
    {
        $this->ensureAssignedToAuthenticatedUser($note);
        $note->load(['nameStrips', 'infoStrips']);

        return view('periodista.notes.edit', [
            'note' => $note,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $this->ensureAssignedToAuthenticatedUser($note);

        $validated = $request->validate([
            'content' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
        ]);

        $note->update($validated);

        return redirect()
            ->route('periodista.notes.index')
            ->with('success', 'Nota actualizada correctamente.');
    }

    private function ensureAssignedToAuthenticatedUser(Note $note): void
    {
        if ($note->assigned_user_id !== auth()->id()) {
            abort(404);
        }
    }
}
