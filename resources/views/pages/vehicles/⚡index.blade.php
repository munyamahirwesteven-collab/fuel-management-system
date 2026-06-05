<?php

use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

new #[Title('Vehicles')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function delete(Vehicle $vehicle): void
    {
        $vehicle->delete();

        Flux::toast(variant: 'success', text: __('Vehicle deleted.'));
    }

    public function with(): array
    {
        return [
            'vehicles' => Vehicle::query()
                ->with('assignedDriver')
                ->when($this->search, fn($q) => $q->where(function($q) {
                    $q->where('registration_number', 'like', "%{$this->search}%")
                      ->orWhere('make', 'like', "%{$this->search}%")
                      ->orWhere('model', 'like', "%{$this->search}%");
                }))
                ->when($this->status, fn($q) => $q->where('status', $this->status))
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Vehicles') }}</flux:heading>
    <flux:subheading>{{ __('Manage fleet vehicles.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Search by reg#, make, model...')" class="max-w-sm" />
            <flux:select wire:model.live="status" class="max-w-44">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="active">{{ __('Active') }}</option>
                <option value="inactive">{{ __('Inactive') }}</option>
                <option value="maintenance">{{ __('Maintenance') }}</option>
            </flux:select>
        </div>
        <flux:button variant="primary" :href="route('vehicles.create')" wire:navigate>
            {{ __('Add Vehicle') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Registration #') }}</flux:table.column>
            <flux:table.column>{{ __('Make') }}</flux:table.column>
            <flux:table.column>{{ __('Model') }}</flux:table.column>
            <flux:table.column>{{ __('Year') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Capacity') }}</flux:table.column>
            <flux:table.column>{{ __('Current Mileage') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Assigned Driver') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($vehicles as $vehicle)
                <flux:table.row wire:key="{{ $vehicle->id }}">
                    <flux:table.cell class="font-medium">{{ $vehicle->registration_number }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->make }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->model }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->year }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->fuel_type }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->fuel_capacity }}</flux:table.cell>
                    <flux:table.cell>{{ $vehicle->current_mileage }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge
                            :color="$vehicle->status === 'active' ? 'emerald' : ($vehicle->status === 'maintenance' ? 'amber' : 'zinc')"
                            size="sm"
                        >
                            {{ ucfirst($vehicle->status) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $vehicle->assignedDriver?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('vehicles.edit', $vehicle)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $vehicle->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this vehicle?') }}"
                            variant="ghost"
                            size="sm"
                            icon="trash"
                            class="text-red-500 hover:text-red-700"
                        />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="10" class="text-center py-8 text-zinc-500">
                        {{ __('No vehicles found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $vehicles->links() }}
    </div>
</div>
