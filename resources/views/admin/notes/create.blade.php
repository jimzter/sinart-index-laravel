<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear nota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.notes.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700">Título</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="180" class="mt-1 block w-full rounded-md border-gray-300" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="assigned_user_id" class="block font-medium text-sm text-gray-700">Periodista asignado</label>
                        <select id="assigned_user_id" name="assigned_user_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">Sin asignar</option>
                            @foreach ($journalists as $journalist)
                                <option value="{{ $journalist->id }}" @selected(old('assigned_user_id') == $journalist->id)>{{ $journalist->name }}</option>
                            @endforeach
                        </select>
                        @error('assigned_user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="note_date" class="block font-medium text-sm text-gray-700">Fecha</label>
                        <input id="note_date" name="note_date" type="date" value="{{ old('note_date') }}" class="mt-1 block w-full rounded-md border-gray-300">
                        @error('note_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block font-medium text-sm text-gray-700">Estado</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', 'draft') === $status)>{{ $statusLabels[$status] }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="inline-flex items-center">
                            <input name="is_reviewed" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('is_reviewed'))>
                            <span class="ml-2 text-sm text-gray-700">Revisada</span>
                        </label>
                        @error('is_reviewed')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content" class="block font-medium text-sm text-gray-700">Contenido</label>
                        <textarea id="content" name="content" rows="8" class="mt-1 block w-full rounded-md border-gray-300">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="observations" class="block font-medium text-sm text-gray-700">Observaciones</label>
                        <textarea id="observations" name="observations" rows="4" class="mt-1 block w-full rounded-md border-gray-300">{{ old('observations') }}</textarea>
                        @error('observations')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Guardar
                        </button>
                        <a href="{{ route('admin.notes.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
