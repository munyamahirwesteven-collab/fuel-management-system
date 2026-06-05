<?php

use App\Models\Driver;
use Flux\Flux;
use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Edit Driver')] class extends Component {
    public Driver $driver;

    public string $name = '';
    public string $license_number = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $license_expiry = '';
    public string $status = 'available';
    public string $notes = '';

    public function mount(): void
    {
        $this->name = $this->driver->name;
        $this->license_number = $this->driver->license_number;
        $this->phone = $this->driver->phone;
        $this->email = $this->driver->email ?? '';
        $this->address = $this->driver->address ?? '';
        $this->license_expiry = $this->driver->license_expiry?->format('Y-m-d') ?? '';
        $this->status = $this->driver->status;
        $this->notes = $this->driver->notes ?? '';
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'license_number' => ['required', 'string', 'max:255', 'unique:drivers,license_number,' . $this->driver->id],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:drivers,email,' . $this->driver->id],
            'address' => ['nullable', 'string', 'max:65535'],
            'license_expiry' => ['required', 'date'],
            'status' => ['required', 'in:available,assigned,on_leave,terminated'],
            'notes' => ['nullable', 'string', 'max:65535'],
        ]);

        $this->driver->update($validated);

        Flux::toast(variant: 'success', text: __('Driver updated.'));

        $this->redirectRoute('drivers.index', navigate: true);
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Edit Driver') }}</flux:heading>
    <flux:subheading>{{ __('Update driver information.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus />
            <flux:input wire:model="license_number" :label="__('License Number')" type="text" required />
            <flux:input wire:model="phone" :label="__('Phone')" type="tel" required />
            <flux:input wire:model="email" :label="__('Email')" type="email" />
            <flux:input wire:model="license_expiry" :label="__('License Expiry')" type="date" required />
            <flux:select wire:model="status" :label="__('Status')" required>
                <option value="available">{{ __('Available') }}</option>
                <option value="assigned">{{ __('Assigned') }}</option>
                <option value="on_leave">{{ __('On Leave') }}</option>
                <option value="terminated">{{ __('Terminated') }}</option>
            </flux:select>
        </div>

        <flux:textarea wire:model="address" :label="__('Address')" />
        <flux:textarea wire:model="notes" :label="__('Notes')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Update') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('drivers.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
