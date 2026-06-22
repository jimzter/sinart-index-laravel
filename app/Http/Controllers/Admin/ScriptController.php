<?php

namespace App\Http\Controllers\Admin;

use App\Models\Note;
use App\Models\Script;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScriptController extends Controller
{
    private const STATUSES = ['draft', 'active', 'closed'];

    private const STATUS_LABELS = [
        'draft' => 'Borrador',
        'active' => 'Activo',
        'closed' => 'Cerrado',
    ];

    public function workspace()
    {
        $notes = Note::with('assignedUser')
            ->orderByDesc('created_at')
            ->get();

        $scripts = Script::with(['creator', 'blocks.note'])
            ->orderByDesc('broadcast_date')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.scripts.workspace', [
            'notes' => $notes,
            'scripts' => $scripts,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function index()
    {
        $scripts = Script::with('creator')
            ->orderByDesc('broadcast_date')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.scripts.index', [
            'scripts' => $scripts,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function create()
    {
        return view('admin.scripts.create', [
            'statuses' => self::STATUSES,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateScript($request);
        $validated['created_by'] = auth()->id();

        Script::create($validated);

        return redirect()
            ->route('admin.scripts.index')
            ->with('success', 'Guion creado correctamente.');
    }

    public function edit(Script $script)
    {
        return view('admin.scripts.edit', [
            'script' => $script,
            'statuses' => self::STATUSES,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function update(Request $request, Script $script)
    {
        $script->update($this->validateScript($request));

        return redirect()
            ->route('admin.scripts.index')
            ->with('success', 'Guion actualizado correctamente.');
    }

    public function destroy(Script $script)
    {
        $script->delete();

        return redirect()
            ->route('admin.scripts.index')
            ->with('success', 'Guion eliminado correctamente.');
    }

    private function validateScript(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'broadcast_date' => ['nullable', 'date'],
            'edition' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);
    }
}
