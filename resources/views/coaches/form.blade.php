<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('coaches.index') }}" class="text-primary" aria-label="Volver a entrenadores">&larr;</a>
            <h2 class="font-bold text-2xl text-titanium">{{ isset($coachId) ? 'Ficha del entrenador' : 'Nuevo entrenador' }}</h2>
        </div>
    </x-slot>
    <div class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
        @livewire('coaches.form', ['coachId' => $coachId ?? null])
    </div>
</x-app-layout>
