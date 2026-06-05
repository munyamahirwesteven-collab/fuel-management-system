<?php

use App\Models\Driver;
use App\Models\FuelIssue;
use App\Models\FuelRequest;
use App\Models\FuelStation;
use App\Models\FuelType;
use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('New Fuel Issue')] class extends Component {
    public ?int $vehicle_id = null;
    public ?int $driver_id = null;
    public ?int $fuel_type_id = null;
    public ?int $fuel_station_id = null;
    public ?string $quantity = '';
    public ?string $unit_price = '';
    public ?string $total_cost = '';
    public ?string $current_mileage = '';
    public ?string $issue_date = '';
    public ?string $notes = '';

    public ?int $fuel_request_id = null;

    public function mount(): void
    {
        $this->issue_date = now()->format('Y-m-d');

        if ($fuelRequestId = request()->query('fuel_request_id')) {
            $this->fuel_request_id = $fuelRequestId;
            $request = FuelRequest::find($fuelRequestId);

            if ($request) {
                $this->vehicle_id = $request->vehicle_id;
                $this->driver_id = $request->driver_id;
                $this->fuel_type_id = $request->fuel_type_id;
                $this->quantity = (string) $request->quantity_approved;
                $this->fillFromVehicle();
                $this->calculateTotalCost();
            }
        }
    }

    public function updatedVehicleId(): void
    {
        $this->fillFromVehicle();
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

    public function updatedQuantity(): void
    {
        $this->calculateTotalCost();
    }

    public function updatedUnitPrice(): void
    {
        $this->calculateTotalCost();
    }

    private function fillFromVehicle(): void
    {
        $vehicle = Vehicle::find($this->vehicle_id);
        if ($vehicle) {
            if ($vehicle->assignedDriver) {
                $this->driver_id = $vehicle->assignedDriver->id;
            }
            $this->current_mileage = (string) $vehicle->current_mileage;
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
            'fuel_station_id' => ['required', 'exists:fuel_stations,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_cost' => ['required', 'numeric', 'min:0'],
            'current_mileage' => ['nullable', 'numeric', 'min:0'],
            'issue_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $issue = FuelIssue::create([
            'fuel_request_id' => $this->fuel_request_id,
            'vehicle_id' => $validated['vehicle_id'],
            'driver_id' => $validated['driver_id'],
            'fuel_type_id' => $validated['fuel_type_id'],
            'fuel_station_id' => $validated['fuel_station_id'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'total_cost' => $validated['total_cost'],
            'current_mileage' => $validated['current_mileage'] ?: 0,
            'issue_date' => $validated['issue_date'],
            'issued_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($this->fuel_request_id) {
            FuelRequest::where('id', $this->fuel_request_id)->update([
                'status' => 'issued',
                'quantity_approved' => $validated['quantity'],
            ]);
        }

        Flux::toast(variant: 'success', text: __('Fuel issue recorded.'));

        $this->redirectRoute('fuel-issues.index', navigate: true);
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

    #[Computed]
    public function stations()
    {
        return FuelStation::where('is_active', true)->orderBy('name')->get();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('New Fuel Issue') }}</flux:heading>
    <flux:subheading>{{ __('Record a fuel distribution/issuance') }}</flux:subheading>

    <flux:separator class="mt-6 mb-6" />

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:select wire:model="vehicle_id" :label="__('Vehicle')" placeholder="{{ __('Select a vehicle...') }}" required>
            @foreach ($this->vehicles as $vehicle)
                <option :value="$vehicle->id">{{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }} ({{ number_format($vehicle->current_mileage, 0) }} km)</option>
            @endforeach
        </flux:select>

        <flux:select wire:model="driver_id" :label="__('Driver')" placeholder="{{ __('Select a driver...') }}" required>
            @foreach ($this->drivers as $driver)
                <option :value="$driver->id">{{ $driver->name }}</option>
            @endforeach
        </flux:select>

        <div class="grid grid-cols-2 gap-4">
            <flux:select wire:model="fuel_type_id" :label="__('Fuel Type')" placeholder="{{ __('Select fuel type...') }}" required>
                @foreach ($this->fuelTypes as $fuelType)
                    <option :value="$fuelType->id">{{ $fuelType->name }} ({{ $fuelType->unit }})</option>
                @endforeach
            </flux:select>

            <flux:select wire:model="fuel_station_id" :label="__('Fuel Station')" placeholder="{{ __('Select station...') }}" required>
                @foreach ($this->stations as $station)
                    <option :value="$station->id">{{ $station->name }}</option>
                @endforeach
            </flux:select>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <flux:input wire:model="quantity" :label="__('Quantity')" type="number" step="0.01" min="0.01" required placeholder="0.00" />
            <flux:input wire:model="unit_price" :label="__('Unit Price')" type="number" step="0.01" min="0" required placeholder="0.00" />
            <flux:input wire:model="total_cost" :label="__('Total Cost')" type="number" step="0.01" min="0" required placeholder="0.00" readonly />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="current_mileage" :label="__('Current Mileage')" type="number" step="1" min="0" placeholder="0" />
            <flux:input wire:model="issue_date" :label="__('Issue Date')" type="date" required />
        </div>

        <flux:textarea wire:model="notes" :label="__('Notes')" :placeholder="__('Optional notes...')" rows="2" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">
                {{ __('Record Issue') }}
            </flux:button>

            <flux:button variant="ghost" :href="route('fuel-issues.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
