<?php

namespace App\Livewire\Coaches;

use App\Models\CoachProfile;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function deleteCoach(int $id): void
    {
        Gate::authorize('manage-coach-profiles');
        CoachProfile::where('sports_school_id', auth()->user()->sports_school_id)->findOrFail($id)->delete();
        session()->flash('message', 'Ficha de entrenador eliminada.');
    }

    public function render(): \Illuminate\View\View
    {
        Gate::authorize('manage-coach-profiles');
        $coaches = CoachProfile::where('sports_school_id', auth()->user()->sports_school_id)
            ->with('season')
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('surname', 'like', '%'.$this->search.'%')
                        ->orWhere('dni', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->status === 'active', fn ($query) => $query->where('active', true))
            ->when($this->status === 'inactive', fn ($query) => $query->where('active', false))
            ->orderBy('surname')->orderBy('name')->paginate(20);

        return view('livewire.coaches.index', compact('coaches'));
    }
}
