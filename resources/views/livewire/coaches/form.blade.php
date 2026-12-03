<div>
    <div class="space-y-6 bg-white-pure rounded-2xl shadow-xl border border-primary/10 overflow-hidden p-3 sm:p-6">
        <form wire:submit="save" class="space-y-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-gray-100 pb-4">
                <div class="flex items-center gap-2 overflow-hidden">
                    <a href="{{ route('coaches.index') }}" class="font-bold text-lg sm:text-2xl text-primary hover:text-night-blue transition-colors leading-tight whitespace-nowrap">Entrenadores</a>
                    <span class="text-lg sm:text-2xl text-gray-400 font-bold">/</span>
                    <h2 class="font-bold text-lg sm:text-2xl text-titanium leading-tight truncate">{{ $coach ? 'Ficha del entrenador' : 'Nuevo entrenador' }}</h2>
                </div>
                <div class="flex gap-2 sm:gap-3 flex-wrap sm:flex-nowrap">
                    <a href="{{ route('coaches.index') }}" class="inline-flex items-center px-3 py-2 sm:px-4 bg-silver/30 text-titanium rounded-xl font-semibold text-xs sm:text-sm hover:bg-silver/50 transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Volver
                    </a>
                    <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center px-3 py-2 sm:px-4 rounded-xl text-white font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-70 disabled:cursor-not-allowed whitespace-nowrap">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Guardar ficha
                    </button>
                </div>
            </div>

            @if (session()->has('message'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 p-4 bg-neon-green/10 border-l-4 border-neon-green rounded-lg">
                    <p class="text-sm text-neon-green font-medium">{{ session('message') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-lg" role="alert">
                    <ul class="text-sm text-red-700 list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="{{ $coach ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-8">
                    <section>
                        <h3 class="text-lg font-semibold text-titanium flex items-center border-b border-silver/30 pb-3 mb-4">
                            <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Datos personales
                        </h3>
                        <p class="text-sm text-titanium mb-4">
                            Temporada: <strong>{{ $season?->season ?? 'Sin temporada en curso' }}</strong>
                            @if (!$season) — La ficha se guardará sin temporada hasta que exista una temporada en curso. @endif
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ([
                                'name' => ['Nombre *', 'text'], 'surname' => ['Apellidos *', 'text'],
                                'dni' => ['DNI / NIE / Pasaporte', 'text'], 'birth_date' => ['Fecha de nacimiento', 'date'],
                                'email' => ['Email', 'email'], 'phone' => ['Teléfono', 'tel'],
                                'address' => ['Dirección', 'text'], 'town' => ['Localidad', 'text'],
                                'province' => ['Provincia', 'text'], 'zip' => ['Código postal', 'text'],
                            ] as $field => [$label, $type])
                                <div class="form-group">
                                    <label for="coach-{{ $field }}" class="block text-sm font-semibold text-titanium mb-2">{{ $label }}</label>
                                    <input id="coach-{{ $field }}" wire:model="{{ $field }}" type="{{ $type }}" class="w-full px-3 py-2 border border-silver rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black-deep text-sm">
                                    @error($field) <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            @endforeach
                            <div class="form-group">
                                <label for="coach-user" class="block text-sm font-semibold text-titanium mb-2">Usuario vinculado (opcional)</label>
                                <select id="coach-user" wire:model="user_id" class="block w-full px-3 py-2 border border-silver rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black-deep text-sm">
                                    <option value="">Sin usuario</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl">
                                <input id="coach-active" wire:model="active" type="checkbox" class="w-5 h-5 text-primary border-silver rounded focus:ring-2 focus:ring-primary">
                                <label for="coach-active" class="text-sm font-semibold text-titanium cursor-pointer">Entrenador activo</label>
                            </div>
                            <div class="form-group sm:col-span-2">
                                <label for="coach-observations" class="block text-sm font-semibold text-titanium mb-2">Observaciones</label>
                                <textarea id="coach-observations" wire:model="observations" rows="3" class="w-full px-3 py-2 border border-silver rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black-deep text-sm"></textarea>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h3 class="text-lg font-semibold text-titanium flex items-center border-b border-silver/30 pb-3 mb-4">
                            <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2a5 5 0 00-10 0v2m8-13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Equipos de la ficha
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">Estas asignaciones son independientes de los entrenadores usuarios asignados desde los equipos.</p>
                        <p class="text-sm text-gray-600 mb-4">Solo se pueden asignar equipos de la temporada de la ficha.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse ($teams as $team)
                                <label class="relative flex items-center p-4 border-2 border-silver rounded-xl cursor-pointer hover:border-primary/30 transition-all duration-200">
                                    <input type="checkbox" wire:model="team_ids" value="{{ $team->id }}" class="w-5 h-5 text-primary border-silver rounded focus:ring-primary">
                                    <span class="ml-3 text-sm font-semibold text-titanium">{{ $team->team }} — {{ $team->season->season }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">No hay equipos disponibles.</p>
                            @endforelse
                        </div>
                        @if ($otherTeams->isNotEmpty())
                            <div class="mt-4 text-sm text-titanium">
                                <p class="font-semibold">Asignaciones anteriores de otras temporadas (conservadas):</p>
                                <ul class="list-disc list-inside">
                                    @foreach ($otherTeams as $team)
                                        <li>{{ $team->team }} — {{ $team->season?->season ?? 'Sin temporada' }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </section>
                </div>

                @if ($coach)
                <section>
                    <h3 class="text-lg font-semibold text-titanium flex items-center border-b border-silver/30 pb-3 mb-4">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Foto del Entrenador
                    </h3>
                    <div class="space-y-6">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-titanium mb-2">Foto selfie del entrenador</label>
                            @if ($photo && in_array($photo->guessExtension(), ['jpg', 'jpeg', 'png'], true))
                                <p class="text-sm text-titanium mb-2">Vista previa:</p>
                                <img src="{{ $photo->temporaryUrl() }}" alt="Vista previa de la foto" class="h-32 w-32 object-cover rounded-xl border-2 border-primary shadow-md mb-3">
                            @elseif ($coach && $coach->photo)
                                <div class="relative inline-block mb-3">
                                    <img src="{{ route('coaches.files', [$coach->id, 'photo']) }}" alt="Foto del entrenador" class="h-32 w-32 object-cover rounded-xl border-2 border-silver shadow-md">
                                    <button type="button" wire:click="deleteFile('photo')" wire:confirm="¿Estás seguro de eliminar la foto actual?" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1.5 hover:bg-red-600 shadow-lg" aria-label="Eliminar foto">✕</button>
                                </div>
                                <div class="mb-3"><a href="{{ route('coaches.files', [$coach->id, 'photo']) }}" download class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-500 hover:bg-indigo-600 shadow-sm">Descargar Foto</a></div>
                            @else
                                <div class="h-32 w-32 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center mb-3"><p class="text-xs text-gray-500">Sin imagen</p></div>
                            @endif
                            <x-coach-image-input field="photo" ratio="1" width="400" height="400" max-size="2" />
                            <p class="text-xs text-gray-500 mt-1">Máximo 2 MB. Formatos: JPG, PNG. La foto se guarda al guardar la ficha.</p>
                            @error('photo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="coach-signature" class="block text-sm font-semibold text-titanium mb-2">Firma</label>
                            @if ($coach && $coach->signature)
                                <div class="p-3 bg-gray-50 border border-silver rounded-xl mb-2">
                                    <img src="{{ route('coaches.files', [$coach->id, 'signature']) }}" alt="Firma del entrenador" class="max-h-40 max-w-full object-contain">
                                </div>
                                <div class="flex gap-2 mb-3">
                                    <a href="{{ route('coaches.files', [$coach->id, 'signature']) }}" download class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-500 hover:bg-indigo-600">Descargar Firma</a>
                                    <button type="button" wire:click="deleteFile('signature')" wire:confirm="¿Eliminar la firma?" class="text-red-500 hover:text-red-600 text-xs font-semibold">Eliminar</button>
                                </div>
                            @endif
                            <input id="coach-signature" type="file" wire:model="signature" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                            <p class="text-xs text-gray-500 mt-1">Imagen, máximo 2 MB. La firma se guarda al guardar la ficha.</p>
                            @error('signature') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        @if ($coach)
                            <div>
                                <p class="text-sm font-semibold text-titanium mb-2">Agregar nuevo documento:</p>
                                <div class="p-3 border border-silver rounded-xl bg-gray-50/50">
                                    <label for="coach-document-type" class="block text-sm font-semibold text-titanium mb-2">Tipo de documento *</label>
                                    <select id="coach-document-type" wire:model.live="documentType" wire:loading.attr="disabled" wire:target="document" class="block w-full px-3 py-2 mb-3 border border-silver rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-black-deep text-sm">
                                        <option value="">Selecciona el tipo</option>
                                        <option value="dni_frontal">DNI Frontal</option>
                                        <option value="dni_trasero">DNI Trasero</option>
                                        <option value="ficha_medica">Ficha Médica</option>
                                        <option value="autorizacion">Autorización</option>
                                        <option value="otros">Otros documentos</option>
                                    </select>
                                    @error('documentType') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    @if ($documentType === 'otros')
                                        <label for="coach-document-label" class="block text-sm font-semibold text-titanium mb-2">Descripción del documento</label>
                                        <input id="coach-document-label" type="text" wire:model="documentLabel" placeholder="Ej: Certificado médico, Autorización..." class="block w-full px-3 py-2 mb-3 border border-silver rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-black-deep text-sm">
                                        @error('documentLabel') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    @endif
                                    @if ($documentType)
                                        <label class="block text-sm font-semibold text-titanium mb-2">Archivo</label>
                                        @if (in_array($documentType, ['dni_frontal', 'dni_trasero'], true))
                                            <x-coach-image-input wire:key="coach-{{ $documentType }}" field="document" ratio="1.586" width="1920" height="1210" max-size="5" :camera="true" />
                                        @else
                                            <input type="file" wire:model="document" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                                        @endif
                                        <div wire:loading wire:target="document" class="text-xs text-primary mt-1">Subiendo...</div>
                                        @if ($document)
                                            <div class="mt-2 p-2 bg-green-50 border border-green-200 rounded-lg"><p class="text-xs text-green-700">✓ Archivo seleccionado: {{ $document->getClientOriginalName() }}</p></div>
                                            <button type="button" wire:click="uploadDocument" wire:loading.attr="disabled" class="mt-3 w-full px-4 py-2 bg-primary text-white rounded-xl font-semibold text-sm hover:bg-primary/90 transition-colors shadow-md hover:shadow-lg">📤 Subir Documento</button>
                                        @endif
                                        @error('document') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        <p class="text-xs text-gray-500 mt-1">Máximo 5 MB. {{ in_array($documentType, ['dni_frontal', 'dni_trasero'], true) ? 'Solo imágenes JPG, PNG.' : 'Formatos: PDF, JPG, PNG.' }}</p>
                                    @endif
                                </div>
                            </div>

                            @if ($coach->documents->isNotEmpty())
                                <div>
                                    <p class="text-sm font-semibold text-titanium mb-2">Documentos actuales:</p>
                                    @foreach ($coach->documents as $storedDocument)
                                        <div wire:key="document-{{ $storedDocument->id }}" class="flex items-center justify-between gap-2 p-3 mb-2 border border-silver rounded-xl bg-gray-50">
                                            <div class="flex items-center space-x-3 min-w-0">
                                                @if (in_array(strtolower(pathinfo($storedDocument->name, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true))
                                                    <img src="{{ route('coaches.files', [$coach->id, 'document-preview', $storedDocument->id]) }}" alt="{{ $storedDocument->label ?? $storedDocument->name }}" class="w-16 h-16 object-cover rounded-lg border-2 border-primary/20">
                                                @else
                                                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="text-sm font-medium text-titanium break-words">{{ $storedDocument->label ?? $storedDocument->name }}</p>
                                                    @if ($storedDocument->label)<p class="text-xs text-gray-500 break-words">{{ $storedDocument->name }}</p>@endif
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('coaches.files', [$coach->id, 'document', $storedDocument->id]) }}" class="text-primary hover:text-primary/70 text-sm" aria-label="Descargar documento">Descargar</a>
                                                <button type="button" wire:click="deleteDocument({{ $storedDocument->id }})" wire:confirm="¿Eliminar este documento?" class="text-red-500 hover:text-red-600 text-sm">Eliminar</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        <div class="form-group">
                            <label for="coach-documents" class="block text-sm font-semibold text-titanium mb-2">Añadir varios documentos</label>
                            <input id="coach-documents" type="file" wire:model="documents" multiple accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                            <p class="text-xs text-gray-500 mt-1">PDF, JPG o PNG; máximo 10 MB por archivo y 10 archivos por envío. Se guardan al guardar la ficha.</p>
                        </div>
                    </div>
                </section>
                @endif
            </div>
        </form>
    </div>
    @if ($coach)
    @assets
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    @endassets
    @endif
</div>
