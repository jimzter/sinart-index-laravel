<?php

namespace App\Http\Controllers\Periodista;

use App\Models\Note;
use App\Models\NoteInfoStrip;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoteInfoStripController extends Controller
{
    public function store(Request $request, Note $note)
    {
        $this->ensureAssignedToAuthenticatedUser($note);

        $validated = $request->validate([
            'info_text' => ['required', 'string', 'max:255'],
        ]);

        $validated['sort_order'] = ((int) $note->infoStrips()->max('sort_order')) + 1;

        $note->infoStrips()->create($validated);

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo informativo agregado correctamente.');
    }

    public function destroy(NoteInfoStrip $strip)
    {
        $note = $strip->note;
        $this->ensureAssignedToAuthenticatedUser($note);

        $strip->delete();

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo informativo eliminado correctamente.');
    }

    public function update(Request $request, NoteInfoStrip $strip)
    {
        $note = $strip->note;
        $this->ensureAssignedToAuthenticatedUser($note);

        $validated = $request->validate([
            'info_text' => ['required', 'string', 'max:255'],
        ]);

        $strip->update($validated);

        return redirect()
            ->route('periodista.notes.edit', $note)
            ->with('success', 'Cintillo informativo actualizado correctamente.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $stripIds = array_values(array_unique($validated['order']));
        $strips = NoteInfoStrip::with('note')->whereIn('id', $stripIds)->get();

        if ($strips->count() !== count($stripIds)) {
            abort(404);
        }

        foreach ($strips as $strip) {
            $this->ensureAssignedToAuthenticatedUser($strip->note);
        }

        foreach ($validated['order'] as $index => $stripId) {
            NoteInfoStrip::whereKey($stripId)->update([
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
