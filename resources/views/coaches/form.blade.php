<x-app-layout>
    <div class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
        @livewire('coaches.form', ['coachId' => $coachId ?? null])
    </div>
</x-app-layout>
