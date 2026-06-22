<?php

namespace App\Http\Controllers\Admin;

use App\Models\Note;
use App\Models\NoteInfoStrip;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoteInfoStripController extends Controller
{
    public function store(Request $request, Note $note)
    {
        $validated = $request->validate([
            'info_text' => ['required', 'string', 'max:255'],
        ]);

        $validated['sort_order'] = ((int) $note->infoStrips()->max('sort_order')) + 1;

        $note->infoStrips()->create($validated);

        return redirect()
            ->route('admin.notes.edit', $note)
            ->with('success', 'Cintillo informativo agregado correctamente.');
    }

    public function destroy(NoteInfoStrip $strip)
    {
        $note = $strip->note;
        $strip->delete();

        return redirect()
            ->route('admin.notes.edit', $note)
            ->with('success', 'Cintillo informativo eliminado correctamente.');
    }

    public function update(Request $request, NoteInfoStrip $strip)
    {
        $validated = $request->validate([
            'info_text' => ['required', 'string', 'max:255'],
        ]);

        $strip->update($validated);

        return redirect()
            ->route('admin.notes.edit', $strip->note)
            ->with('success', 'Cintillo informativo actualizado correctamente.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:note_info_strips,id'],
        ]);

        foreach ($validated['order'] as $index => $stripId) {
            NoteInfoStrip::whereKey($stripId)->update([
                'sort_order' => $index + 1,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
