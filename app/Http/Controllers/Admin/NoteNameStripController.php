<?php

namespace App\Http\Controllers\Admin;

use App\Models\Note;
use App\Models\NoteNameStrip;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoteNameStripController extends Controller
{
    public function store(Request $request, Note $note)
    {
        $validated = $request->validate([
            'person_name' => ['required', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:180'],
        ]);

        $validated['sort_order'] = ((int) $note->nameStrips()->max('sort_order')) + 1;

        $note->nameStrips()->create($validated);

        return redirect()
            ->route('admin.notes.edit', $note)
            ->with('success', 'Cintillo de nombre/cargo agregado correctamente.');
    }

    public function destroy(NoteNameStrip $strip)
    {
        $note = $strip->note;
        $strip->delete();

        return redirect()
            ->route('admin.notes.edit', $note)
            ->with('success', 'Cintillo de nombre/cargo eliminado correctamente.');
    }

    public function update(Request $request, NoteNameStrip $strip)
    {
        $validated = $request->validate([
            'person_name' => ['required', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:180'],
        ]);

        $strip->update($validated);

        return redirect()
            ->route('admin.notes.edit', $strip->note)
            ->with('success', 'Cintillo de nombre/cargo actualizado correctamente.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:note_name_strips,id'],
        ]);

        foreach ($validated['order'] as $index => $stripId) {
            NoteNameStrip::whereKey($stripId)->update([
                'sort_order' => $index + 1,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
