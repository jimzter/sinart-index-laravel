<?php

namespace App\Http\Controllers\Admin;

use App\Models\Note;
use App\Models\Script;
use App\Models\ScriptBlock;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScriptBlockController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'script_id' => ['required', 'exists:scripts,id'],
            'note_id' => ['required', 'exists:notes,id'],
        ]);

        $script = Script::findOrFail($validated['script_id']);
        $note = Note::with('assignedUser')->findOrFail($validated['note_id']);

        ScriptBlock::create([
            'script_id' => $script->id,
            'note_id' => $note->id,
            'block_type' => 'note',
            'title' => $note->title,
            'content' => $note->content,
            'journalist_name' => $note->assignedUser?->name,
            'sort_order' => ((int) $script->blocks()->max('sort_order')) + 1,
            'is_visible' => true,
        ]);

        return redirect()
            ->route('admin.scripts.workspace')
            ->with('success', 'Nota agregada al guion correctamente.');
    }
}
