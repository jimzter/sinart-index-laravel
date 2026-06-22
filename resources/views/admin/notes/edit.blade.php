<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar nota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <a href="{{ route('admin.notes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Volver a notas
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.notes.update', $note) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700">Título</label>
                        <input id="title" name="title" type="text" value="{{ old('title', $note->title) }}" maxlength="180" class="mt-1 block w-full rounded-md border-gray-300" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="assigned_user_id" class="block font-medium text-sm text-gray-700">Periodista asignado</label>
                        <select id="assigned_user_id" name="assigned_user_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">Sin asignar</option>
                            @foreach ($journalists as $journalist)
                                <option value="{{ $journalist->id }}" @selected(old('assigned_user_id', $note->assigned_user_id) == $journalist->id)>{{ $journalist->name }}</option>
                            @endforeach
                        </select>
                        @error('assigned_user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="note_date" class="block font-medium text-sm text-gray-700">Fecha</label>
                        <input id="note_date" name="note_date" type="date" value="{{ old('note_date', $note->note_date?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300">
                        @error('note_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block font-medium text-sm text-gray-700">Estado</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $note->status) === $status)>{{ $statusLabels[$status] }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="inline-flex items-center">
                            <input name="is_reviewed" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('is_reviewed', $note->is_reviewed))>
                            <span class="ml-2 text-sm text-gray-700">Revisada</span>
                        </label>
                        @error('is_reviewed')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content" class="block font-medium text-sm text-gray-700">Contenido</label>
                        <textarea id="content" name="content" rows="8" class="mt-1 block w-full rounded-md border-gray-300">{{ old('content', $note->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="observations" class="block font-medium text-sm text-gray-700">Observaciones</label>
                        <textarea id="observations" name="observations" rows="4" class="mt-1 block w-full rounded-md border-gray-300">{{ old('observations', $note->observations) }}</textarea>
                        @error('observations')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Actualizar
                        </button>
                        <a href="{{ route('admin.notes.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-8 text-gray-900">
                    <div>
                        <h3 class="font-semibold text-lg">Cintillos</h3>
                        <p class="mt-1 text-sm text-gray-600">Agregue, edite o elimine los cintillos asociados a esta nota.</p>
                        <p class="mt-1 text-sm text-gray-600">Arrastre los cintillos para cambiar su orden.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        <section class="rounded border border-gray-200 bg-gray-50 p-4">
                            <h4 class="font-medium">Agregar cintillo de nombre/cargo</h4>
                            <p class="mt-1 text-sm text-gray-600">Use este cintillo para identificar a una persona y su cargo.</p>

                            <form action="{{ route('admin.notes.name-strips.store', $note) }}" method="POST" class="mt-4 space-y-4">
                                @csrf

                                <div>
                                    <label for="person_name" class="block font-medium text-sm text-gray-700">Nombre</label>
                                    <input id="person_name" name="person_name" type="text" value="{{ old('person_name') }}" maxlength="150" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    @error('person_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="job_title" class="block font-medium text-sm text-gray-700">Cargo</label>
                                    <input id="job_title" name="job_title" type="text" value="{{ old('job_title') }}" maxlength="180" class="mt-1 block w-full rounded-md border-gray-300">
                                    @error('job_title')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    Agregar
                                </button>
                            </form>
                        </section>

                        <section class="rounded border border-gray-200 bg-gray-50 p-4">
                            <h4 class="font-medium">Agregar cintillo informativo</h4>
                            <p class="mt-1 text-sm text-gray-600">Use este cintillo para información breve que acompañará la nota.</p>

                            <form action="{{ route('admin.notes.info-strips.store', $note) }}" method="POST" class="mt-4 space-y-4">
                                @csrf

                                <div>
                                    <label for="info_text" class="block font-medium text-sm text-gray-700">Texto informativo</label>
                                    <input id="info_text" name="info_text" type="text" value="{{ old('info_text') }}" maxlength="255" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    @error('info_text')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    Agregar
                                </button>
                            </form>
                        </section>
                    </div>

                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        <section>
                            <h4 class="font-medium">Cintillos de nombre/cargo</h4>
                            <p class="mt-1 text-sm text-gray-600">Use este cintillo para identificar a una persona y su cargo.</p>

                            <div id="admin-name-strips-sortable" class="mt-4 space-y-4">
                                @forelse ($note->nameStrips as $strip)
                                    <div class="rounded border border-gray-200 p-4 shadow-sm" data-id="{{ $strip->id }}">
                                        <div class="drag-handle mb-3 cursor-move rounded bg-gray-100 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-600">
                                            Mover
                                        </div>

                                        <form action="{{ route('admin.name-strips.update', $strip) }}" method="POST" class="space-y-3">
                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label for="person_name_{{ $strip->id }}" class="block font-medium text-sm text-gray-700">Nombre</label>
                                                <input id="person_name_{{ $strip->id }}" name="person_name" type="text" value="{{ old('person_name', $strip->person_name) }}" maxlength="150" class="mt-1 block w-full rounded-md border-gray-300" required>
                                            </div>

                                            <div>
                                                <label for="job_title_{{ $strip->id }}" class="block font-medium text-sm text-gray-700">Cargo</label>
                                                <input id="job_title_{{ $strip->id }}" name="job_title" type="text" value="{{ old('job_title', $strip->job_title) }}" maxlength="180" class="mt-1 block w-full rounded-md border-gray-300">
                                            </div>

                                            <button type="submit" class="px-3 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                                Guardar
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.name-strips.destroy', $strip) }}" method="POST" class="mt-3" onsubmit="return confirm('¿Eliminar este cintillo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="rounded border border-dashed border-gray-300 p-4 text-sm text-gray-600">No hay cintillos de nombre/cargo registrados.</p>
                                @endforelse
                            </div>
                        </section>

                        <section>
                            <h4 class="font-medium">Cintillos informativos</h4>
                            <p class="mt-1 text-sm text-gray-600">Use este cintillo para información breve que acompañará la nota.</p>

                            <div id="admin-info-strips-sortable" class="mt-4 space-y-4">
                                @forelse ($note->infoStrips as $strip)
                                    <div class="rounded border border-gray-200 p-4 shadow-sm" data-id="{{ $strip->id }}">
                                        <div class="drag-handle mb-3 cursor-move rounded bg-gray-100 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-600">
                                            Mover
                                        </div>

                                        <form action="{{ route('admin.info-strips.update', $strip) }}" method="POST" class="space-y-3">
                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label for="info_text_{{ $strip->id }}" class="block font-medium text-sm text-gray-700">Texto informativo</label>
                                                <input id="info_text_{{ $strip->id }}" name="info_text" type="text" value="{{ old('info_text', $strip->info_text) }}" maxlength="255" class="mt-1 block w-full rounded-md border-gray-300" required>
                                            </div>

                                            <button type="submit" class="px-3 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                                Guardar
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.info-strips.destroy', $strip) }}" method="POST" class="mt-3" onsubmit="return confirm('¿Eliminar este cintillo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="rounded border border-dashed border-gray-300 p-4 text-sm text-gray-600">No hay cintillos informativos registrados.</p>
                                @endforelse
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <div>
                <a href="{{ route('admin.notes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Volver a notas
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const sendOrder = (container, url) => {
                const order = Array.from(container.querySelectorAll('[data-id]')).map((item) => item.dataset.id);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });
            };

            const setupSortable = (selector, url) => {
                const container = document.querySelector(selector);

                if (! container) {
                    return;
                }

                new Sortable(container, {
                    animation: 150,
                    handle: '.drag-handle',
                    onEnd: () => sendOrder(container, url),
                });
            };

            setupSortable('#admin-name-strips-sortable', '{{ route('admin.name-strips.reorder') }}');
            setupSortable('#admin-info-strips-sortable', '{{ route('admin.info-strips.reorder') }}');
        });
    </script>
</x-app-layout>
