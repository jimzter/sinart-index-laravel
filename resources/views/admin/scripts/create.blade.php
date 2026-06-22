<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear guion
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.scripts.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700">Título</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="180" class="mt-1 block w-full rounded-md border-gray-300" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="broadcast_date" class="block font-medium text-sm text-gray-700">Fecha</label>
                        <input id="broadcast_date" name="broadcast_date" type="date" value="{{ old('broadcast_date') }}" class="mt-1 block w-full rounded-md border-gray-300">
                        @error('broadcast_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edition" class="block font-medium text-sm text-gray-700">Edición</label>
                        <input id="edition" name="edition" type="text" value="{{ old('edition') }}" maxlength="80" class="mt-1 block w-full rounded-md border-gray-300">
                        @error('edition')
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

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Guardar
                        </button>
                        <a href="{{ route('admin.scripts.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
