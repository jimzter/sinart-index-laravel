<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar nota asignada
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
                <a href="{{ route('periodista.notes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Volver a mis notas
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('periodista.notes.update', $note) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <p class="text-sm text-gray-500">Título</p>
                        <p class="font-semibold text-gray-900">{{ $note->title }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <p class="text-sm text-gray-500">Fecha</p>
                            <p class="text-gray-900">{{ $note->note_date?->format('Y-m-d') ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Estado</p>
                            <p class="text-gray-900">{{ $statusLabels[$note->status] ?? $note->status }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Revisada</p>
                            <p class="text-gray-900">{{ $note->is_reviewed ? 'Sí' : 'No' }}</p>
                        </div>
                    </div>

                    <div>
                        <label for="content" class="block font-medium text-sm text-gray-700">Contenido</label>
                        <textarea id="content" name="content" rows="10" class="mt-1 block w-full rounded-md border-gray-300">{{ old('content', $note->content) }}</textarea>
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
                            Guardar cambios
                        </button>
                        <a href="{{ route('periodista.notes.index') }}" class="text-gray-600 hover:underline">Volver</a>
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

                            <form action="{{ route('periodista.notes.name-strips.store', $note) }}" method="POST" class="mt-4 space-y-4">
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

                            <form action="{{ route('periodista.notes.info-strips.store', $note) }}" method="POST" class="mt-4 space-y-4">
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

                            <div id="periodista-name-strips-sortable" class="mt-4 space-y-4">
                                @forelse ($note->nameStrips as $strip)
                                    <div class="rounded border border-gray-200 p-4 shadow-sm" data-id="{{ $strip->id }}">
                                        <div class="drag-handle mb-3 cursor-move rounded bg-gray-100 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-600">
                                            Mover
                                        </div>

                                        <form action="{{ route('periodista.name-strips.update', $strip) }}" method="POST" class="space-y-3">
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

                                        <form action="{{ route('periodista.name-strips.destroy', $strip) }}" method="POST" class="mt-3" onsubmit="return confirm('¿Eliminar este cintillo?');">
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

                            <div id="periodista-info-strips-sortable" class="mt-4 space-y-4">
                                @forelse ($note->infoStrips as $strip)
                                    <div class="rounded border border-gray-200 p-4 shadow-sm" data-id="{{ $strip->id }}">
                                        <div class="drag-handle mb-3 cursor-move rounded bg-gray-100 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-600">
                                            Mover
                                        </div>

                                        <form action="{{ route('periodista.info-strips.update', $strip) }}" method="POST" class="space-y-3">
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

                                        <form action="{{ route('periodista.info-strips.destroy', $strip) }}" method="POST" class="mt-3" onsubmit="return confirm('¿Eliminar este cintillo?');">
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
                <a href="{{ route('periodista.notes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Volver a mis notas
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

            setupSortable('#periodista-name-strips-sortable', '{{ route('periodista.name-strips.reorder') }}');
            setupSortable('#periodista-info-strips-sortable', '{{ route('periodista.info-strips.reorder') }}');
        });
    </script>
</x-app-layout>
