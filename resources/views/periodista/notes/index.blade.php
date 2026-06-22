<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis notas asignadas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Título</th>
                                <th class="px-4 py-2 text-left">Fecha</th>
                                <th class="px-4 py-2 text-left">Estado</th>
                                <th class="px-4 py-2 text-left">Revisada</th>
                                <th class="px-4 py-2 text-left">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($notes as $note)
                                <tr>
                                    <td class="px-4 py-2">{{ $note->title }}</td>
                                    <td class="px-4 py-2">{{ $note->note_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $statusLabels[$note->status] ?? $note->status }}</td>
                                    <td class="px-4 py-2">{{ $note->is_reviewed ? 'Sí' : 'No' }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('periodista.notes.edit', $note) }}" class="text-blue-600 hover:underline">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-2">No tienes notas asignadas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
