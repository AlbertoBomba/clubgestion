<div x-data="{ uploads: 0 }" x-on:registration-upload-start="uploads++" x-on:registration-upload-end="uploads = Math.max(0, uploads - 1)">
    <style>
        .reg-outer {
            background: linear-gradient(160deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .reg-sheet {
            background: #fff;
            flex: 1;
            overflow-y: auto;
            padding-bottom: 2rem;
        }
        @media (min-width: 640px) {
            .reg-outer { padding: 2rem; align-items: center; justify-content: flex-start; }
            .reg-sheet { flex: none; width: 600px; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding-bottom: 2.5rem; }
        }
    </style>
    <div class="reg-outer">
        <div class="reg-sheet sm:mx-auto">
            <div class="px-5 pt-5 pb-4 flex items-center gap-3 border-b border-gray-100">
                <a href="{{ route('webclubs.panel-player-school') }}" class="flex items-center gap-1.5 text-gray-400 hover:text-gray-700 text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Volver
                </a>
                <div class="flex-1 text-center">
                    <p class="font-black text-sm leading-tight text-gray-900">{{ $school->name }}</p>
                    <p class="text-xs text-gray-400">{{ $season->season }}</p>
                </div>
                <div class="w-8"></div>
            </div>
            @unless ($done)
                <div class="px-6 pt-5 pb-4 border-b border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Inscripción de entrenador</p>
                        <p class="text-xs font-bold" style="color:var(--color-primary)">Paso {{ $step }} de 4</p>
                    </div>
                    <div class="flex gap-1.5">
                        @for ($s = 1; $s <= 4; $s++)
                            <div class="h-1.5 flex-1 rounded-full transition-all duration-300 {{ $s <= $step ? '' : 'bg-gray-100' }}" style="{{ $s <= $step ? 'background:linear-gradient(90deg,var(--color-primary),var(--color-secondary))' : '' }}"></div>
                        @endfor
                    </div>
                    <div class="flex justify-between mt-2">
                        @foreach (['Datos personales', 'Contacto', 'Foto y datos', 'Confirmar y firma'] as $label)
                            <span class="text-[10px] font-bold {{ $step >= $loop->iteration ? 'text-gray-700' : 'text-gray-300' }}">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            @endunless
            <div class="px-6">
                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3" role="alert">
                        <ul class="text-xs text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @unless ($done)
                    <form wire:submit="{{ $step === 4 ? 'submit' : 'nextStep' }}" class="pt-6 space-y-4">
                        @if ($step === 1)
                            <div>
                                <h2 class="text-lg font-black text-gray-900">Datos del Entrenador</h2>
                                <p class="text-sm text-gray-400 mt-0.5">Introduce los datos de identificación</p>
                            </div>
                            <div class="flex gap-3">
                                @foreach (['name' => 'Nombre', 'surname' => 'Apellidos'] as $field => $label)
                                    <div class="w-full">
                                        <label for="cr-{{ $field }}" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ $label }} *</label>
                                        <input id="cr-{{ $field }}" wire:model="{{ $field }}" type="text" placeholder="{{ $label }}" class="w-full px-3 py-3.5 text-sm border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
                                        @error($field)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex gap-3">
                                <div class="w-full">
                                    <label for="cr-birth-date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">F. Nacimiento *</label>
                                    <input id="cr-birth-date" wire:model="birth_date" type="date" max="{{ today()->toDateString() }}" class="w-full px-3 py-3.5 text-sm border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
                                    @error('birth_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div class="w-full">
                                    <label for="cr-dni" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">DNI / NIE *</label>
                                    <input id="cr-dni" wire:model="dni" type="text" placeholder="12345678A" maxlength="20" oninput="this.value=this.value.replace(/\s/g,'').toUpperCase()" class="w-full px-3 py-3.5 text-sm border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all" style="text-transform:uppercase">
                                    @error('dni')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="flex flex-col pt-2 gap-2">
                                <div>
                                    <h2 class="text-lg font-black text-gray-900">Documento de identidad</h2>
                                    <p class="text-sm text-gray-400 mt-0.5">Adjunta las dos caras de tu DNI o NIE</p>
                                </div>
                                @foreach (['docFront' => 'Foto anverso', 'docBack' => 'Foto reverso'] as $field => $label)
                                    <div wire:key="cr-{{ $field }}">
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ $label }} <span class="text-red-400">*</span></label>
                                        <x-public-registration-upload :field="$field" :value="$$field" />
                                        @error($field)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($step === 2)
                            <div>
                                <h2 class="text-lg font-black text-gray-900">Contacto</h2>
                                <p class="text-sm text-gray-400 mt-0.5">Todos los campos son obligatorios</p>
                            </div>
                            @foreach ([
                                'address' => ['Dirección', 'text', 'Escribe tu dirección'],
                                'zip' => ['Código postal', 'text', 'Código postal'],
                                'town' => ['Población', 'text', 'Escribe tu población'],
                                'province' => ['Provincia', 'text', 'Escribe tu provincia'],
                                'phone' => ['Teléfono', 'tel', '6XX XXX XXX'],
                                'email' => ['Email', 'email', 'correo@ejemplo.com'],
                            ] as $field => [$label, $type, $placeholder])
                                <div>
                                    <label for="cr-{{ $field }}" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ $label }} *</label>
                                    <input id="cr-{{ $field }}" wire:model="{{ $field }}" type="{{ $type }}" placeholder="{{ $placeholder }}" class="w-full px-3 py-3.5 text-sm border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
                                    @error($field)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            @endforeach
                        @elseif ($step === 3)
                            <div>
                                <h2 class="text-lg font-black text-gray-900">Datos adicionales</h2>
                                <p class="text-sm text-gray-400 mt-0.5">El club realizará la asignación de equipos</p>
                            </div>
                            <div wire:key="cr-photo">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Foto selfie del entrenador <span class="text-blue-400">(Opcional)</span></label>
                                <x-public-registration-upload field="photo" :value="$photo" :photo="true" />
                                @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="cr-observations" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Observaciones (Opcional)</label>
                                <textarea id="cr-observations" wire:model="observations" rows="3" maxlength="5000" class="w-full px-3 py-3.5 text-sm border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"></textarea>
                                @error('observations')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        @elseif ($step === 4)
                            <div>
                                <h2 class="text-xl font-black text-gray-900 mb-1">¿Los datos son correctos?</h2>
                                <p class="text-sm text-gray-500">Confirma que todos los datos ingresados son correctos antes de proceder.</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600 leading-relaxed space-y-2">
                                    <p class="font-bold text-gray-700 text-sm">Entrenador</p>
                                    <p>Nombre: <span class="font-semibold text-gray-800">{{ $name }} {{ $surname }}</span></p>
                                    <p>Fecha nacimiento: <span class="font-semibold text-gray-800">{{ $birth_date }}</span></p>
                                    <p>Documento: <span class="font-semibold text-gray-800">{{ $dni }}</span></p>
                                    <p>Temporada: <span class="font-semibold text-gray-800">{{ $season->season }}</span></p>
                                </div>
                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600 leading-relaxed space-y-2">
                                    <p class="font-bold text-gray-700 text-sm">Datos de contacto</p>
                                    <p>Dirección: <span class="font-semibold text-gray-800">{{ $address }}, {{ $zip }}, {{ $town }}, {{ $province }}</span></p>
                                    <p>Teléfono: <span class="font-semibold text-gray-800">{{ $phone }}</span></p>
                                    <p>Email: <span class="font-semibold text-gray-800">{{ $email }}</span></p>
                                </div>
                            </div>
                            @if ($observations)
                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600">
                                    <p class="font-bold text-gray-700 text-sm mb-2">Observaciones</p>
                                    <p class="whitespace-pre-line">{{ $observations }}</p>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-xl font-black text-gray-900 mb-1">Firma de inscripción</h2>
                                <p class="text-sm text-gray-500">Lee el siguiente texto y firma en el recuadro para confirmar tu inscripción.</p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600 leading-relaxed space-y-2">
                                <p class="font-bold text-gray-700 text-sm">Declaración de participación y responsabilidad</p>
                                <p class="font-semibold text-gray-800 bg-gray-50 p-3 rounded-lg border border-gray-200">Al firmar y enviar este formulario, confirmo que los datos facilitados son correctos y que he leído y acepto las condiciones que se detallan a continuación para tramitar mi alta como entrenador en {{ $school->name }}.</p>
                                <div class="space-y-2 mt-4">
                                    <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Cláusula de Cesión de Derechos de Imagen</h4>
                                    <p>Autorizo a {{ $school->name }} a utilizar mi imagen de manera gratuita en los elementos publicitarios de las campañas y actividades del club, en los términos indicados en su política de privacidad.</p>
                                </div>
                                <div class="space-y-2 mt-4 pt-4 border-t border-gray-200">
                                    <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Información sobre protección de datos</h4>
                                    <p>{{ $school->name }} es responsable del tratamiento de los datos aportados, que se utilizarán para gestionar el alta y las actuaciones administrativas necesarias para la actividad solicitada, de conformidad con el Reglamento (UE) 2016/679.</p>
                                    <ul class="space-y-1.5 pl-2">
                                        <li><strong class="text-gray-800">Conservación:</strong> Los datos se conservarán mientras sean necesarios para la finalidad indicada y durante los plazos legalmente exigibles.</li>
                                        <li><strong class="text-gray-800">Comunicación a terceros:</strong> Los datos podrán comunicarse a los terceros necesarios para tramitar la actividad solicitada, conforme a la normativa aplicable.</li>
                                        <li><strong class="text-gray-800">Derechos:</strong> Puedes solicitar acceso, rectificación, supresión, portabilidad, limitación u oposición, retirar tu consentimiento y presentar una reclamación ante la Agencia Española de Protección de Datos.</li>
                                        <li><strong class="text-gray-800">Contacto:</strong> {{ $school->name }}@if ($school->address), {{ $school->address }}@endif @if ($school->email) · {{ $school->email }}@endif.</li>
                                    </ul>
                                    <p><a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer" class="underline text-blue-600 hover:text-blue-800">Consultar la política de privacidad</a></p>
                                </div>
                            </div>
                            <x-public-registration-signature :value="$signature" />
                            @error('signature')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        @endif
                        <div class="flex gap-3 pt-2">
                            @if ($step > 1)
                                <button wire:click="prevStep" wire:loading.attr="disabled" x-bind:disabled="uploads > 0" type="button" class="flex-1 py-4 rounded-2xl border border-gray-200 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-colors disabled:opacity-50">← Anterior</button>
                            @endif
                            <button wire:loading.attr="disabled" x-bind:disabled="uploads > 0" type="submit" class="{{ $step > 1 ? 'flex-[2]' : 'w-full' }} py-4 rounded-2xl text-white text-base font-black shadow-lg hover:opacity-90 active:scale-[0.98] transition-all disabled:opacity-50" style="background:linear-gradient(135deg,var(--color-primary),var(--color-secondary))">
                                <span wire:loading.remove wire:target="nextStep,submit">{{ $step === 4 ? '✓ Confirmar inscripción' : 'Siguiente →' }}</span>
                                <span wire:loading wire:target="nextStep,submit">{{ $step === 4 ? 'Enviando...' : 'Verificando...' }}</span>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="pt-10 pb-8 text-center flex flex-col items-center gap-4">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center shadow-lg" style="background:linear-gradient(135deg,var(--color-primary),var(--color-secondary))">
                            <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900">¡Listo!</h2>
                        <p class="text-gray-500 text-sm max-w-xs mx-auto leading-relaxed">{{ $doneMessage }}</p>
                        <div class="flex flex-col gap-3 w-full mt-4">
                            <a href="{{ route('webclubs.coach.registration') }}" class="w-full py-3.5 rounded-2xl border-2 text-sm font-bold text-center transition-colors hover:bg-gray-50" style="border-color:var(--color-primary);color:var(--color-primary)">+ Inscribir otro entrenador</a>
                            <a href="{{ route('webclubs.home') }}" class="w-full py-3.5 rounded-2xl text-white text-sm font-bold shadow text-center transition-opacity hover:opacity-90" style="background:linear-gradient(135deg,var(--color-primary),var(--color-secondary))">Volver a la home</a>
                        </div>
                    </div>
                @endunless
            </div>
        </div>
    </div>
</div>
