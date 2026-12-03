<div class="max-w-5xl">
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-xl">{{ session('message') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-xl" role="alert">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <section class="bg-white-pure rounded-2xl shadow-xl border border-primary/10 p-6">
            <h3 class="text-lg font-bold text-primary mb-4">Datos personales</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ([
                    'name' => ['Nombre *', 'text'], 'surname' => ['Apellidos *', 'text'],
                    'dni' => ['DNI / NIE / Pasaporte', 'text'], 'birth_date' => ['Fecha de nacimiento', 'date'],
                    'email' => ['Email', 'email'], 'phone' => ['Teléfono', 'tel'],
                    'address' => ['Dirección', 'text'], 'town' => ['Localidad', 'text'],
                    'province' => ['Provincia', 'text'], 'zip' => ['Código postal', 'text'],
                ] as $field => [$label, $type])
                    <div>
                        <label for="coach-{{ $field }}" class="block text-sm font-semibold text-titanium mb-1">{{ $label }}</label>
                        <input id="coach-{{ $field }}" wire:model="{{ $field }}" type="{{ $type }}" class="block w-full border-silver rounded-xl">
                        @error($field) <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach
                <div>
                    <label for="coach-user" class="block text-sm font-semibold text-titanium mb-1">Usuario vinculado (opcional)</label>
                    <select id="coach-user" wire:model="user_id" class="block w-full border-silver rounded-xl">
                        <option value="">Sin usuario</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-3">
                    <input id="coach-active" wire:model="active" type="checkbox" class="rounded border-silver text-primary">
                    <label for="coach-active" class="text-sm font-semibold text-titanium">Entrenador activo</label>
                </div>
                <div class="sm:col-span-2">
                    <label for="coach-observations" class="block text-sm font-semibold text-titanium mb-1">Observaciones</label>
                    <textarea id="coach-observations" wire:model="observations" rows="3" class="block w-full border-silver rounded-xl"></textarea>
                </div>
            </div>
        </section>

        <section class="bg-white-pure rounded-2xl shadow-xl border border-primary/10 p-6">
            <h3 class="text-lg font-bold text-primary mb-2">Equipos de la ficha</h3>
            <p class="text-sm text-titanium mb-4">Estas asignaciones son independientes de los entrenadores usuarios asignados desde los equipos.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($teams as $team)
                    <label class="flex items-center gap-2 text-sm text-titanium">
                        <input type="checkbox" wire:model="team_ids" value="{{ $team->id }}" class="rounded border-silver text-primary">
                        {{ $team->team }} — {{ $team->season->season }}
                    </label>
                @empty
                    <p class="text-sm text-gray-500">No hay equipos disponibles.</p>
                @endforelse
            </div>
        </section>

        <section class="bg-white-pure rounded-2xl shadow-xl border border-primary/10 p-6 space-y-4">
            <h3 class="text-lg font-bold text-primary">Archivos</h3>
            @foreach (['photo' => 'Fotografía', 'signature' => 'Firma'] as $field => $label)
                <div>
                    <label for="coach-{{ $field }}" class="block text-sm font-semibold text-titanium mb-1">{{ $label }} (imagen, máximo 2 MB)</label>
                    @if ($coach && $coach->$field)
                        <div class="flex items-center gap-4 mb-2">
                            <img src="{{ route('coaches.files', [$coach->id, $field]) }}" alt="{{ $label }}" class="max-h-24 max-w-48 object-contain">
                            <button type="button" wire:click="deleteFile('{{ $field }}')" wire:confirm="¿Eliminar este archivo?" class="text-sm text-red-600">Eliminar</button>
                        </div>
                    @endif
                    <input id="coach-{{ $field }}" type="file" wire:model="{{ $field }}" accept="image/*" class="block w-full text-sm">
                </div>
            @endforeach
            <div>
                <label for="coach-documents" class="block text-sm font-semibold text-titanium mb-1">Documentación (PDF, JPG o PNG; máximo 10 MB por archivo y 10 archivos por envío)</label>
                <input id="coach-documents" type="file" wire:model="documents" multiple accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm">
                @if ($coach)
                    <ul class="mt-3 space-y-2">
                        @foreach ($coach->documents as $document)
                            <li wire:key="document-{{ $document->id }}" class="text-sm">
                                <a class="text-primary underline" href="{{ route('coaches.files', [$coach->id, 'document', $document->id]) }}">{{ $document->name }}</a>
                                <button type="button" wire:click="deleteDocument({{ $document->id }})" wire:confirm="¿Eliminar este documento?" class="ml-3 text-red-600">Eliminar</button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
        <div class="flex justify-between gap-4">
            <a href="{{ route('coaches.index') }}" class="px-5 py-3 bg-gray-100 rounded-xl font-semibold text-sm">Volver</a>
            <button type="submit" wire:loading.attr="disabled" class="px-6 py-3 bg-primary text-white rounded-xl font-semibold text-sm disabled:opacity-50">Guardar ficha</button>
        </div>
    </form>
</div>
