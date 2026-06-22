<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestor de guiones
        </h2>
    </x-slot>

    <style>
        .script-workspace { background: #f3f4f6; min-height: calc(100vh - 64px); padding: 28px; }
        .script-toolbar { display: flex; flex-wrap: wrap; gap: 12px; margin: 0 auto 22px; max-width: 1440px; }
        .script-button { background: #b91c1c; border: 0; border-radius: 6px; color: #fff; display: inline-block; font-weight: 700; padding: 10px 16px; text-decoration: none; }
        .script-button:hover { background: #991b1b; }
        .workspace-message { background: #dcfce7; border: 1px solid #86efac; border-radius: 8px; color: #166534; font-weight: 700; margin: 0 auto 18px; max-width: 1440px; padding: 12px 16px; }
        .script-layout { display: grid; gap: 22px; grid-template-columns: 35% 65%; margin: 0 auto; max-width: 1440px; }
        .notes-bank, .scripts-area { min-width: 0; }
        .notes-bank { background: #7f1d1d; border: 3px solid #991b1b; border-radius: 10px; overflow: hidden; }
        .notes-bank-header { color: #fff; font-size: 20px; font-weight: 800; padding: 16px 18px; }
        .notes-bank-list { background: #fee2e2; max-height: 760px; overflow-y: auto; padding: 16px; }
        .note-card { background: #fff; border: 1px solid #fecaca; border-radius: 8px; margin-bottom: 12px; padding: 14px; }
        .note-card-title { color: #111827; font-weight: 800; margin-bottom: 4px; }
        .note-card-date, .script-meta, .script-creator { color: #4b5563; font-size: 14px; }
        .card-actions { align-items: center; display: flex; gap: 14px; margin-top: 10px; }
        .plain-link, .plain-danger { background: transparent; border: 0; color: #1d4ed8; cursor: pointer; font-size: 14px; padding: 0; text-decoration: underline; }
        .plain-danger { color: #b91c1c; }
        .add-to-script-form { border-top: 1px solid #fee2e2; margin-top: 12px; padding-top: 12px; }
        .add-to-script-form label { color: #374151; display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
        .add-to-script-row { display: grid; gap: 8px; grid-template-columns: 1fr; }
        .add-to-script-row select { border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; min-width: 0; padding: 8px; }
        .add-to-script-row button { background: #b91c1c; border: 0; border-radius: 6px; color: #fff; font-size: 13px; font-weight: 700; padding: 8px 10px; }
        .scripts-title-row { align-items: center; display: flex; justify-content: space-between; margin-bottom: 14px; }
        .scripts-title-row h3 { color: #111827; font-size: 22px; font-weight: 800; }
        .script-card { background: #fff; border: 3px solid #b91c1c; border-radius: 10px; margin-bottom: 20px; overflow: hidden; }
        .script-card-header { align-items: flex-start; background: #fff1f2; border-bottom: 1px solid #fecaca; display: flex; gap: 16px; justify-content: space-between; padding: 18px; }
        .script-card-title { color: #111827; font-size: 24px; font-weight: 900; margin-bottom: 6px; }
        .script-menu { align-items: center; display: flex; gap: 10px; white-space: nowrap; }
        .script-body { padding: 18px; }
        .script-body h5 { color: #111827; font-size: 16px; font-weight: 800; margin-bottom: 12px; }
        .script-block { background: #dcfce7; border: 1px solid #86efac; border-radius: 8px; margin-bottom: 10px; padding: 12px; }
        .script-empty { background: #f9fafb; border: 2px dashed #9ca3af; border-radius: 8px; color: #4b5563; padding: 24px; text-align: center; }
        .script-footer { border-top: 1px solid #e5e7eb; display: flex; flex-wrap: wrap; gap: 10px; padding: 16px 18px; }
        .script-footer button { background: #b91c1c; border: 0; border-radius: 6px; color: #fff; cursor: default; font-weight: 700; padding: 10px 14px; }
        @media (max-width: 900px) {
            .script-workspace { padding: 18px; }
            .script-layout { grid-template-columns: 1fr; }
            .script-card-header { display: block; }
            .script-menu { margin-top: 12px; }
        }
    </style>

    <div class="script-workspace">
        @if (session('success'))
            <div class="workspace-message">{{ session('success') }}</div>
        @endif

        <div class="script-toolbar">
            <a href="{{ route('admin.notes.create') }}" class="script-button">Crear nota</a>
            <a href="{{ route('admin.scripts.create') }}" class="script-button">Crear guion</a>
            <button type="button" class="script-button">Buscar</button>
        </div>

        <div class="script-layout">
            <aside class="notes-bank">
                <div class="notes-bank-header">Banco de notas</div>

                <div class="notes-bank-list">
                    @forelse ($notes as $note)
                        <div class="note-card">
                            <div class="note-card-title">{{ $note->title }}</div>
                            <div class="note-card-date">{{ $note->note_date?->format('Y-m-d') ?? $note->created_at->format('Y-m-d') }}</div>

                            <div class="card-actions">
                                <a href="{{ route('admin.notes.edit', $note) }}" class="plain-link">Editar</a>

                                <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" onsubmit="return confirm('¿Eliminar esta nota?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="plain-danger">Eliminar</button>
                                </form>
                            </div>

                            <form action="{{ route('admin.script-blocks.store') }}" method="POST" class="add-to-script-form">
                                @csrf
                                <input type="hidden" name="note_id" value="{{ $note->id }}">

                                <label for="script_id_{{ $note->id }}">Agregar a guion</label>
                                <div class="add-to-script-row">
                                    <select id="script_id_{{ $note->id }}" name="script_id" required>
                                        <option value="">Seleccione un guion</option>
                                        @foreach ($scripts as $targetScript)
                                            <option value="{{ $targetScript->id }}">{{ $targetScript->title }}</option>
                                        @endforeach
                                    </select>

                                    <button type="submit">Agregar al guion</button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <div class="note-card">No hay notas disponibles.</div>
                    @endforelse
                </div>
            </aside>

            <main class="scripts-area">
                <div class="scripts-title-row">
                    <h3>Guiones</h3>
                    <a href="{{ route('admin.scripts.index') }}" class="plain-link">Ver listado</a>
                </div>

                @forelse ($scripts as $script)
                    <section class="script-card">
                        <div class="script-card-header">
                            <div>
                                <div class="script-card-title">{{ $script->title }}</div>
                                <div class="script-meta">
                                    Fecha: {{ $script->broadcast_date?->format('Y-m-d') ?? '-' }}
                                    | Edición: {{ $script->edition ?? '-' }}
                                    | Estado: {{ $statusLabels[$script->status] ?? $script->status }}
                                </div>
                                <div class="script-creator">Creado por: {{ $script->creator?->name ?? 'Sin usuario' }}</div>
                            </div>

                            <div class="script-menu">
                                <a href="{{ route('admin.scripts.edit', $script) }}" class="plain-link">Editar</a>
                                <form action="{{ route('admin.scripts.destroy', $script) }}" method="POST" onsubmit="return confirm('¿Eliminar este guion?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="plain-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>

                        <div class="script-body">
                            <h5>Bloques del guion</h5>

                            @forelse ($script->blocks as $block)
                                <div class="script-block">
                                    <strong>{{ $block->title ?? $block->note?->title ?? 'Bloque sin título' }}</strong>
                                    <div class="script-meta">Tipo: {{ $block->block_type === 'note' ? 'Nota' : $block->block_type }}</div>
                                    @if ($block->journalist_name)
                                        <div class="script-meta">Periodista: {{ $block->journalist_name }}</div>
                                    @endif
                                </div>
                            @empty
                                <div class="script-empty">Arrastre aquí sus notas.</div>
                            @endforelse
                        </div>

                        <div class="script-footer">
                            <button type="button">Corte</button>
                            <button type="button">Exportar tabla</button>
                            <button type="button">Exportar guion</button>
                            <button type="button">Exportar cintillos</button>
                        </div>
                    </section>
                @empty
                    <div class="script-card">
                        <div class="script-body">No hay guiones registrados.</div>
                    </div>
                @endforelse
            </main>
        </div>
    </div>
</x-app-layout>
