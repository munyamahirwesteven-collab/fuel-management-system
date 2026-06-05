<?php

use App\Models\FuelStation;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Stations')] class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(FuelStation $fuelStation): void
    {
        $fuelStation->delete();

        Flux::toast(variant: 'success', text: __('Fuel station deleted.'));
    }

    public function with(): array
    {
        return [
            'fuelStations' => FuelStation::where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('location', 'like', "%{$this->search}%")
                        ->orWhere('contact_person', 'like', "%{$this->search}%");
                })
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Fuel Stations') }}</flux:heading>
    <flux:subheading>{{ __('Manage all fuel station locations.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('Search stations...')"
            class="max-w-sm"
        />
        <flux:button variant="primary" :href="route('fuel-stations.create')" wire:navigate>
            {{ __('Create Station') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Location') }}</flux:table.column>
            <flux:table.column>{{ __('Contact Person') }}</flux:table.column>
            <flux:table.column>{{ __('Phone') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($fuelStations as $station)
                <flux:table.row>
                    <flux:table.cell class="font-medium">{{ $station->name }}</flux:table.cell>
                    <flux:table.cell>{{ $station->location }}</flux:table.cell>
                    <flux:table.cell>{{ $station->contact_person }}</flux:table.cell>
                    <flux:table.cell>{{ $station->contact_phone }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :color="$station->is_active ? 'emerald' : 'red'" size="sm">
                            {{ $station->is_active ? __('Active') : __('Inactive') }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('fuel-stations.edit', $station)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $station->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this station?') }}"
                            variant="ghost"
                            size="sm"
                            icon="trash"
                            class="text-red-500 hover:text-red-700"
                        />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center py-8 text-zinc-500">
                        {{ __('No fuel stations found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $fuelStations->links() }}
    </div>
</div>
