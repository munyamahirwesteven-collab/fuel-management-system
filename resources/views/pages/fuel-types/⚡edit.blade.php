<?php

use App\Models\FuelType;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit Fuel Type')] class extends Component {
    public FuelType $fuelType;

    public string $name = '';
    public string $slug = '';
    public string $unit = 'liters';
    public string $price_per_unit = '';
    public string $description = '';
    public bool $is_active = true;

    public function mount(): void
    {
        $this->name = $this->fuelType->name;
        $this->slug = $this->fuelType->slug;
        $this->unit = $this->fuelType->unit;
        $this->price_per_unit = (string) $this->fuelType->price_per_unit;
        $this->description = $this->fuelType->description;
        $this->is_active = $this->fuelType->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', "unique:fuel_types,name,{$this->fuelType->id}"],
            'slug' => ['required', 'string', 'max:255', "unique:fuel_types,slug,{$this->fuelType->id}"],
            'unit' => ['required', 'string', 'in:liters,gallons'],
            'price_per_unit' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $this->fuelType->update($validated);

        Flux::toast(variant: 'success', text: __('Fuel type updated.'));

        $this->redirectRoute('fuel-types.index', navigate: true);
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Edit Fuel Type') }}</flux:heading>
    <flux:subheading>{{ __('Update fuel type details.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus />

        <flux:input wire:model="slug" :label="__('Slug')" type="text" required />

        <flux:select wire:model="unit" :label="__('Unit')" required>
            <option value="liters">{{ __('Liters') }}</option>
            <option value="gallons">{{ __('Gallons') }}</option>
        </flux:select>

        <flux:input wire:model="price_per_unit" :label="__('Price Per Unit')" type="number" step="0.01" min="0" required />

        <flux:textarea wire:model="description" :label="__('Description')" />

        <flux:switch wire:model="is_active" :label="__('Active')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Save') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('fuel-types.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
