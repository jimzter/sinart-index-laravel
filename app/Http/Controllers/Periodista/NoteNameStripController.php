<?php

namespace App\Http\Controllers\Periodista;

use App\Models\Note;
use App\Models\NoteNameStrip;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoteNameStripController extends Controller
{
    public function store(Request $request, Note $note)
    {
        $this->ensureAssignedToAuthenticatedUser($note);

        $validated = $request->validate([
            'person_name' => ['required', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:180'],
        ]);

        $validated['sort_order'] = ((int) $note->nameStrips()->max('sort_order')) + 1;

        $note->nameStrips()->create($validated);

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo de nombre/cargo agregado correctamente.');
    }

    public function destroy(NoteNameStrip $strip)
    {
        $note = $strip->note;
        $this->ensureAssignedToAuthenticatedUser($note);

        $strip->delete();

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo de nombre/cargo eliminado correctamente.');
    }

    public function update(Request $request, NoteNameStrip $strip)
    {
        $note = $strip->note;
        $this->ensureAssignedToAuthenticatedUser($note);

        $validated = $request->validate([
            'person_name' => ['required', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:180'],
        ]);

        $strip->update($validated);

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo de nombre/cargo actualizado correctamente.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $stripIds = array_values(array_unique($validated['order']));
        $strips = NoteNameStrip::with('note')->whereIn('id', $stripIds)->get();

        if ($strips->count() !== count($stripIds)) {
            abort(404);
        }

        foreach ($strips as $strip) {
            $this->ensureAssignedToAuthenticatedUser($strip->note);
        }

        foreach ($validated['order'] as $index => $stripId) {
            NoteNameStrip::whereKey($stripId)->update([
                'sort_order' => $index + 1,
            ]);
        }

        return response()->json(['success' => true]);
    }

    private function ensureAssignedToAuthenticatedUser(Note $note): void
    {
        if ($note->assigned_user_id !== auth()->id()) {
            abort(404);
        }
    }
}
