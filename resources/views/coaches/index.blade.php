<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-titanium">Entrenadores</h2>
            <a href="{{ route('coaches.create') }}" class="btn-primary px-4 py-2 rounded-xl text-white font-semibold text-sm">Nuevo entrenador</a>
        </div>
    </x-slot>
    <div class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
        @livewire('coaches.index')
    </div>
</x-app-layout>
