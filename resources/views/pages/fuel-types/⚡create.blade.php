<?php

use App\Models\FuelType;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Create Fuel Type')] class extends Component {
    public string $name = '';
    public string $slug = '';
    public string $unit = 'liters';
    public string $price_per_unit = '';
    public string $description = '';
    public bool $is_active = true;

    public function updatedName(): void
    {
        $this->slug = Str::slug($this->name);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:fuel_types,name'],
            'slug' => ['required', 'string', 'max:255', 'unique:fuel_types,slug'],
            'unit' => ['required', 'string', 'in:liters,gallons'],
            'price_per_unit' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        FuelType::create($validated);

        Flux::toast(variant: 'success', text: __('Fuel type created.'));

        $this->redirectRoute('fuel-types.index', navigate: true);
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Create Fuel Type') }}</flux:heading>
    <flux:subheading>{{ __('Add a new fuel type.') }}</flux:subheading>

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
