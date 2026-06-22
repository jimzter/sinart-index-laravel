<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de notas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('admin.notes.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Crear nota
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Título</th>
                                <th class="px-4 py-2 text-left">Periodista asignado</th>
                                <th class="px-4 py-2 text-left">Creado por</th>
                                <th class="px-4 py-2 text-left">Fecha</th>
                                <th class="px-4 py-2 text-left">Estado</th>
                                <th class="px-4 py-2 text-left">Revisada</th>
                                <th class="px-4 py-2 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($notes as $note)
                                <tr>
                                    <td class="px-4 py-2">{{ $note->title }}</td>
                                    <td class="px-4 py-2">{{ $note->assignedUser?->name ?? 'Sin asignar' }}</td>
                                    <td class="px-4 py-2">{{ $note->creator?->name ?? 'Sin usuario' }}</td>
                                    <td class="px-4 py-2">{{ $note->note_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $statusLabels[$note->status] ?? $note->status }}</td>
                                    <td class="px-4 py-2">{{ $note->is_reviewed ? 'Sí' : 'No' }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('admin.notes.edit', $note) }}" class="text-blue-600 hover:underline">Editar</a>

                                        <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" class="inline-block ml-3" onsubmit="return confirm('¿Eliminar esta nota?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-2">No hay notas registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
