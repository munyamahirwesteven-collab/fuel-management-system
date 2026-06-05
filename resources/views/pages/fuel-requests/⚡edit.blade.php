<?php

use App\Models\FuelRequest;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit Fuel Request')] class extends Component {
    public FuelRequest $fuelRequest;

    #[Locked]
    public ?int $vehicle_id = null;

    #[Locked]
    public ?int $driver_id = null;

    #[Locked]
    public ?int $fuel_type_id = null;

    public ?string $quantity_requested = '';
    public ?string $purpose = '';

    public function mount(): void
    {
        abort_if($this->fuelRequest->status !== 'pending', 403);

        $this->vehicle_id = $this->fuelRequest->vehicle_id;
        $this->driver_id = $this->fuelRequest->driver_id;
        $this->fuel_type_id = $this->fuelRequest->fuel_type_id;
        $this->quantity_requested = (string) $this->fuelRequest->quantity_requested;
        $this->purpose = $this->fuelRequest->purpose;
    }

    public function save(): void
    {
        abort_if($this->fuelRequest->status !== 'pending', 403);

        $validated = $this->validate([
            'quantity_requested' => ['required', 'numeric', 'min:0.01'],
            'purpose' => ['required', 'string', 'max:500'],
        ]);

        $this->fuelRequest->update([
            'quantity_requested' => $validated['quantity_requested'],
            'purpose' => $validated['purpose'],
        ]);

        Flux::toast(variant: 'success', text: __('Fuel request updated.'));

        $this->redirectRoute('fuel-requests.index', navigate: true);
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('Edit Fuel Request') }}</flux:heading>
    <flux:subheading>{{ __('Update fuel refill request details') }}</flux:subheading>

    <flux:separator class="mt-6 mb-6" />

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:select wire:model="vehicle_id" :label="__('Vehicle')" disabled>
            <option :value="$fuelRequest->vehicle_id">{{ $fuelRequest->vehicle?->registration_number }} - {{ $fuelRequest->vehicle?->make }} {{ $fuelRequest->vehicle?->model }}</option>
        </flux:select>

        <flux:select wire:model="driver_id" :label="__('Driver')" disabled>
            <option :value="$fuelRequest->driver_id">{{ $fuelRequest->driver?->name }}</option>
        </flux:select>

        <flux:select wire:model="fuel_type_id" :label="__('Fuel Type')" disabled>
            <option :value="$fuelRequest->fuel_type_id">{{ $fuelRequest->fuelType?->name }}</option>
        </flux:select>

        <flux:input wire:model="quantity_requested" :label="__('Quantity Requested')" type="number" step="0.01" min="0.01" required placeholder="0.00" />

        <flux:textarea wire:model="purpose" :label="__('Purpose')" required :placeholder="__('Describe the purpose of this fuel request...')" rows="3" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">
                {{ __('Update Request') }}
            </flux:button>

            <flux:button variant="ghost" :href="route('fuel-requests.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
