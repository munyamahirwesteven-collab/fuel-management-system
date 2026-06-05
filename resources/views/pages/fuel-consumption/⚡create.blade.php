<?php

use App\Models\Driver;
use App\Models\FuelType;
use App\Models\Vehicle;
use App\Models\VehicleFuelLog;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('New Fuel Consumption Log')] class extends Component {
    public ?int $vehicle_id = null;
    public ?int $driver_id = null;
    public ?int $fuel_type_id = null;
    public ?string $quantity = '';
    public ?string $unit_price = '';
    public ?string $total_cost = '';
    public ?string $mileage = '';
    public ?string $previous_mileage = '';
    public ?string $distance_traveled = '';
    public ?string $fuel_consumption = '';
    public ?string $log_date = '';
    public ?string $notes = '';

    public function mount(): void
    {
        $this->log_date = now()->format('Y-m-d');
    }

    public function updatedVehicleId(): void
    {
        $vehicle = Vehicle::find($this->vehicle_id);
        if ($vehicle) {
            $this->previous_mileage = (string) $vehicle->current_mileage;

            if ($vehicle->assignedDriver) {
                $this->driver_id = $vehicle->assignedDriver->id;
            }
        }
        $this->calculateDerived();
    }

    public function updatedMileage(): void
    {
        $this->calculateDerived();
    }

    public function updatedQuantity(): void
    {
        $this->calculateDerived();
        $this->calculateTotalCost();
    }

    public function updatedUnitPrice(): void
    {
        $this->calculateTotalCost();
    }

    public function updatedFuelTypeId(): void
    {
        $fuelType = FuelType::find($this->fuel_type_id);
        if ($fuelType && $fuelType->price_per_unit > 0) {
            $this->unit_price = (string) $fuelType->price_per_unit;
        } else {
            $this->unit_price = '';
        }
        $this->calculateTotalCost();
    }

    private function calculateDerived(): void
    {
        $current = (float) ($this->mileage ?: 0);
        $previous = (float) ($this->previous_mileage ?: 0);

        if ($current > 0 && $previous > 0 && $current > $previous) {
            $this->distance_traveled = (string) round($current - $previous, 2);
        } else {
            $this->distance_traveled = '';
        }

        $qty = (float) ($this->quantity ?: 0);
        $dist = (float) ($this->distance_traveled ?: 0);

        if ($qty > 0 && $dist > 0) {
            $this->fuel_consumption = (string) round(($qty / $dist) * 100, 2);
        } else {
            $this->fuel_consumption = '';
        }
    }

    private function calculateTotalCost(): void
    {
        $qty = (float) ($this->quantity ?: 0);
        $price = (float) ($this->unit_price ?: 0);
        $this->total_cost = $qty > 0 && $price > 0 ? (string) round($qty * $price, 2) : '';
    }

    public function save(): void
    {
        $validated = $this->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'fuel_type_id' => ['required', 'exists:fuel_types,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_cost' => ['required', 'numeric', 'min:0'],
            'mileage' => ['required', 'numeric', 'min:0'],
            'previous_mileage' => ['required', 'numeric', 'min:0'],
            'distance_traveled' => ['nullable', 'numeric', 'min:0'],
            'fuel_consumption' => ['nullable', 'numeric', 'min:0'],
            'log_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        VehicleFuelLog::create([
            'vehicle_id' => $validated['vehicle_id'],
            'driver_id' => $validated['driver_id'],
            'fuel_type_id' => $validated['fuel_type_id'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'total_cost' => $validated['total_cost'],
            'mileage' => $validated['mileage'],
            'previous_mileage' => $validated['previous_mileage'],
            'distance_traveled' => $validated['distance_traveled'] ?: 0,
            'fuel_consumption' => $validated['fuel_consumption'] ?: 0,
            'log_date' => $validated['log_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        Vehicle::where('id', $validated['vehicle_id'])->update([
            'current_mileage' => $validated['mileage'],
        ]);

        Flux::toast(variant: 'success', text: __('Fuel consumption log created.'));

        $this->redirectRoute('fuel-consumption.index', navigate: true);
    }

    #[Computed]
    public function vehicles()
    {
        return Vehicle::where('is_active', true)->orderBy('registration_number')->get();
    }

    #[Computed]
    public function drivers()
    {
        return Driver::where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function fuelTypes()
    {
        return FuelType::where('is_active', true)->orderBy('name')->get();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('New Fuel Consumption Log') }}</flux:heading>
    <flux:subheading>{{ __('Record vehicle fueling and calculate consumption') }}</flux:subheading>

    <flux:separator class="mt-6 mb-6" />

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:select wire:model="vehicle_id" :label="__('Vehicle')" placeholder="{{ __('Select a vehicle...') }}" required>
            @foreach ($this->vehicles as $vehicle)
                <option :value="$vehicle->id">
                    {{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                    ({{ number_format($vehicle->current_mileage, 0) }} km)
                </option>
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

        <div class="grid grid-cols-3 gap-4">
            <flux:input wire:model="quantity" :label="__('Quantity (L)')" type="number" step="0.01" min="0.01" required placeholder="0.00" />
            <flux:input wire:model="unit_price" :label="__('Unit Price')" type="number" step="0.01" min="0" required placeholder="0.00" />
            <flux:input wire:model="total_cost" :label="__('Total Cost')" type="number" step="0.01" min="0" required placeholder="0.00" readonly />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="mileage" :label="__('Current Mileage')" type="number" step="1" min="0" required placeholder="0" />
            <flux:input wire:model="previous_mileage" :label="__('Previous Mileage')" type="number" step="1" min="0" required placeholder="0" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="distance_traveled" :label="__('Distance Traveled')" type="number" step="0.01" min="0" placeholder="Auto-calculated" readonly />
            <flux:input wire:model="fuel_consumption" :label="__('Fuel Consumption (L/100km)')" type="number" step="0.01" min="0" placeholder="Auto-calculated" readonly />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="log_date" :label="__('Log Date')" type="date" required />
        </div>

        <flux:textarea wire:model="notes" :label="__('Notes')" :placeholder="__('Optional notes...')" rows="2" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">
                {{ __('Save Log') }}
            </flux:button>

            <flux:button variant="ghost" :href="route('fuel-consumption.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
