<?php

use App\Models\FuelPurchase;
use App\Models\FuelStation;
use App\Models\FuelType;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit Fuel Purchase')] class extends Component {
    public FuelPurchase $fuelPurchase;

    public string $fuel_station_id = '';
    public string $fuel_type_id = '';
    public string $quantity = '0';
    public string $unit_price = '0';
    public string $total_cost = '0';
    public string $invoice_number = '';
    public string $purchase_date = '';
    public string $notes = '';

    public function mount(): void
    {
        $this->fuel_station_id = (string) $this->fuelPurchase->fuel_station_id;
        $this->fuel_type_id = (string) $this->fuelPurchase->fuel_type_id;
        $this->quantity = (string) $this->fuelPurchase->quantity;
        $this->unit_price = (string) $this->fuelPurchase->unit_price;
        $this->total_cost = (string) $this->fuelPurchase->total_cost;
        $this->invoice_number = $this->fuelPurchase->invoice_number;
        $this->purchase_date = $this->fuelPurchase->purchase_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->notes = $this->fuelPurchase->notes;
    }

    public function updatedQuantity(): void
    {
        $this->recalculateTotal();
    }

    public function updatedUnitPrice(): void
    {
        $this->recalculateTotal();
    }

    private function recalculateTotal(): void
    {
        $qty = (float) $this->quantity;
        $price = (float) $this->unit_price;
        $this->total_cost = number_format($qty * $price, 2, '.', '');
    }

    public function save(): void
    {
        $validated = $this->validate([
            'fuel_station_id' => ['required', 'exists:fuel_stations,id'],
            'fuel_type_id' => ['required', 'exists:fuel_types,id'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_cost' => ['required', 'numeric', 'min:0'],
            'invoice_number' => ['required', 'string', 'max:255', "unique:fuel_purchases,invoice_number,{$this->fuelPurchase->id}"],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->fuelPurchase->update($validated);

        Flux::toast(variant: 'success', text: __('Fuel purchase updated.'));

        $this->redirectRoute('fuel-purchases.index', navigate: true);
    }

    public function with(): array
    {
        return [
            'stations' => FuelStation::where('is_active', true)->get(),
            'fuelTypes' => FuelType::where('is_active', true)->get(),
        ];
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Edit Fuel Purchase') }}</flux:heading>
    <flux:subheading>{{ __('Update fuel purchase details.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <flux:select wire:model="fuel_station_id" :label="__('Station')" required>
                <option value="">{{ __('Select station...') }}</option>
                @foreach($stations as $station)
                    <option value="{{ $station->id }}">{{ $station->name }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model="fuel_type_id" :label="__('Fuel Type')" required>
                <option value="">{{ __('Select fuel type...') }}</option>
                @foreach($fuelTypes as $fuelType)
                    <option value="{{ $fuelType->id }}">{{ $fuelType->name }}</option>
                @endforeach
            </flux:select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <flux:input wire:model="quantity" :label="__('Quantity')" type="number" step="0.01" min="0" required />
            <flux:input wire:model="unit_price" :label="__('Unit Price')" type="number" step="0.01" min="0" required />
            <flux:input wire:model="total_cost" :label="__('Total Cost')" type="number" step="0.01" min="0" required readonly />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <flux:input wire:model="invoice_number" :label="__('Invoice #')" type="text" required />
            <flux:input wire:model="purchase_date" :label="__('Purchase Date')" type="date" required />
        </div>

        <flux:textarea wire:model="notes" :label="__('Notes')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Save') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('fuel-purchases.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
