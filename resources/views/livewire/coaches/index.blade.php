<div>
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-xl">{{ session('message') }}</div>
    @endif
    <div class="bg-white-pure rounded-2xl shadow-xl border border-primary/10 overflow-hidden">
        <div class="flex flex-col sm:flex-row gap-3 p-6">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar por nombre, DNI o email..." aria-label="Buscar entrenadores" class="flex-1 border-silver rounded-xl">
            <select wire:model.live="status" aria-label="Estado" class="border-silver rounded-xl">
                <option value="">Todos los estados</option>
                <option value="active">Activos</option>
                <option value="inactive">Inactivos</option>
            </select>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-silver/30">
                <thead class="bg-primary/5">
                    <tr>
                        @foreach (['Nombre', 'DNI', 'Email', 'Teléfono', 'Estado', ''] as $heading)
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary uppercase">{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-silver/30">
                    @forelse ($coaches as $coach)
                        <tr wire:key="coach-{{ $coach->id }}">
                            <td class="px-6 py-4 text-sm font-semibold">{{ $coach->full_name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $coach->dni ?: '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $coach->email ?: '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $coach->phone ?: '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $coach->active ? 'Activo' : 'Inactivo' }}</td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <a href="{{ route('coaches.edit', $coach->id) }}" class="text-primary font-semibold">Ficha</a>
                                <button type="button" wire:click="deleteCoach({{ $coach->id }})" wire:confirm="¿Eliminar esta ficha de entrenador?" class="ml-4 text-red-600 font-semibold">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">No se encontraron entrenadores.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $coaches->links() }}</div>
    </div>
</div>
