<?php

use App\Models\FuelStation;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit Fuel Station')] class extends Component {
    public FuelStation $fuelStation;

    public string $name = '';
    public string $location = '';
    public string $contact_person = '';
    public string $contact_phone = '';
    public string $email = '';
    public bool $is_active = true;

    public function mount(): void
    {
        $this->name = $this->fuelStation->name;
        $this->location = $this->fuelStation->location;
        $this->contact_person = $this->fuelStation->contact_person;
        $this->contact_phone = $this->fuelStation->contact_phone;
        $this->email = $this->fuelStation->email;
        $this->is_active = $this->fuelStation->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $this->fuelStation->update($validated);

        Flux::toast(variant: 'success', text: __('Fuel station updated.'));

        $this->redirectRoute('fuel-stations.index', navigate: true);
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Edit Fuel Station') }}</flux:heading>
    <flux:subheading>{{ __('Update fuel station details.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <flux:input wire:model="name" :label="__('Name')" type="text" required />

        <flux:input wire:model="location" :label="__('Location')" type="text" required />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <flux:input wire:model="contact_person" :label="__('Contact Person')" type="text" required />
            <flux:input wire:model="contact_phone" :label="__('Contact Phone')" type="text" required />
        </div>

        <flux:input wire:model="email" :label="__('Email')" type="email" />

        <flux:switch wire:model="is_active" :label="__('Active')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Save') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('fuel-stations.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
