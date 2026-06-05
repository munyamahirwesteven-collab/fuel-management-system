<?php

use App\Models\Driver;
use App\Models\FuelRequest;
use App\Models\FuelType;
use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('New Fuel Request')] class extends Component {
    public ?int $vehicle_id = null;
    public ?int $driver_id = null;
    public ?int $fuel_type_id = null;
    public ?string $quantity_requested = '';
    public ?string $purpose = '';

    public function save(): void
    {
        $validated = $this->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'fuel_type_id' => ['required', 'exists:fuel_types,id'],
            'quantity_requested' => ['required', 'numeric', 'min:0.01'],
            'purpose' => ['required', 'string', 'max:500'],
        ]);

        FuelRequest::create([
            'vehicle_id' => $validated['vehicle_id'],
            'driver_id' => $validated['driver_id'],
            'fuel_type_id' => $validated['fuel_type_id'],
            'quantity_requested' => $validated['quantity_requested'],
            'purpose' => $validated['purpose'],
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        Flux::toast(variant: 'success', text: __('Fuel request created.'));

        $this->redirectRoute('fuel-requests.index', navigate: true);
    }

    public function getVehiclesProperty()
    {
        return Vehicle::where('is_active', true)->orderBy('registration_number')->get();
    }

    public function getDriversProperty()
    {
        return Driver::where('is_active', true)->orderBy('name')->get();
    }

    public function getFuelTypesProperty()
    {
        return FuelType::where('is_active', true)->orderBy('name')->get();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('New Fuel Request') }}</flux:heading>
    <flux:subheading>{{ __('Submit a fuel refill request') }}</flux:subheading>

    <flux:separator class="mt-6 mb-6" />

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:select wire:model="vehicle_id" :label="__('Vehicle')" placeholder="{{ __('Select a vehicle...') }}" required>
            @foreach ($this->vehicles as $vehicle)
                <option :value="$vehicle->id">{{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}</option>
            @endforeach
        </flux:select>

        <flux:select wire:model="driver_id" :label="__('Driver')" placeholder="{{ __('Select a driver...') }}" required>
            @foreach ($this->drivers as $driver)
                <option :value="$driver->id">{{ $driver->name }}</option>
            @endforeach
        </flux:select>

        <flux:select wire:model="fuel_type_id" :label="__('Fuel Type')" placeholder="{{ __('Select fuel type...') }}" required>
            @foreach ($this->fuelTypes as $fuelType)
                <option :value="$fuelType->id">{{ $fuelType->name }} ({{ $fuelType->unit }})</option>
            @endforeach
        </flux:select>

        <flux:input wire:model="quantity_requested" :label="__('Quantity Requested')" type="number" step="0.01" min="0.01" required placeholder="0.00" />

        <flux:textarea wire:model="purpose" :label="__('Purpose')" required :placeholder="__('Describe the purpose of this fuel request...')" rows="3" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">
                {{ __('Submit Request') }}
            </flux:button>

            <flux:button variant="ghost" :href="route('fuel-requests.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
