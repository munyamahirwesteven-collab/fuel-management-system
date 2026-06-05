<?php

use App\Models\Driver;
use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Edit Vehicle')] class extends Component {
    public Vehicle $vehicle;

    public string $registration_number = '';
    public string $make = '';
    public string $model = '';
    public string $year = '';
    public string $fuel_type = '';
    public string $fuel_capacity = '';
    public string $current_mileage = '';
    public string $status = 'active';
    public ?int $assigned_driver_id = null;
    public string $notes = '';

    public function mount(): void
    {
        $this->registration_number = $this->vehicle->registration_number;
        $this->make = $this->vehicle->make;
        $this->model = $this->vehicle->model;
        $this->year = (string) $this->vehicle->year;
        $this->fuel_type = $this->vehicle->fuel_type;
        $this->fuel_capacity = (string) $this->vehicle->fuel_capacity;
        $this->current_mileage = (string) $this->vehicle->current_mileage;
        $this->status = $this->vehicle->status;
        $this->assigned_driver_id = $this->vehicle->assigned_driver_id;
        $this->notes = $this->vehicle->notes ?? '';
    }

    public function with(): array
    {
        return [
            'drivers' => Driver::where('is_active', true)
                ->where('status', 'available')
                ->orderBy('name')
                ->get(),
        ];
    }

    public function save(): void
    {
        $validated = $this->validate([
            'registration_number' => ['required', 'string', 'max:255', 'unique:vehicles,registration_number,' . $this->vehicle->id],
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'fuel_type' => ['required', 'string', 'max:255'],
            'fuel_capacity' => ['required', 'numeric', 'min:0'],
            'current_mileage' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive,maintenance'],
            'assigned_driver_id' => ['nullable', 'exists:drivers,id'],
            'notes' => ['nullable', 'string', 'max:65535'],
        ]);

        $this->vehicle->update($validated);

        Flux::toast(variant: 'success', text: __('Vehicle updated.'));

        $this->redirectRoute('vehicles.index', navigate: true);
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Edit Vehicle') }}</flux:heading>
    <flux:subheading>{{ __('Update vehicle information.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <flux:input wire:model="registration_number" :label="__('Registration Number')" type="text" required autofocus />
            <flux:input wire:model="make" :label="__('Make')" type="text" required />
            <flux:input wire:model="model" :label="__('Model')" type="text" required />
            <flux:input wire:model="year" :label="__('Year')" type="number" min="1900" max="{{ now()->year + 1 }}" required />
            <flux:input wire:model="fuel_type" :label="__('Fuel Type')" type="text" required />
            <flux:input wire:model="fuel_capacity" :label="__('Fuel Capacity')" type="number" step="0.01" min="0" required />
            <flux:input wire:model="current_mileage" :label="__('Current Mileage')" type="number" step="0.01" min="0" required />
            <flux:select wire:model="status" :label="__('Status')" required>
                <option value="active">{{ __('Active') }}</option>
                <option value="inactive">{{ __('Inactive') }}</option>
                <option value="maintenance">{{ __('Maintenance') }}</option>
            </flux:select>
            <flux:select wire:model="assigned_driver_id" :label="__('Assigned Driver')">
                <option value="">{{ __('None') }}</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                @endforeach
            </flux:select>
        </div>

        <flux:textarea wire:model="notes" :label="__('Notes')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Update') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('vehicles.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
