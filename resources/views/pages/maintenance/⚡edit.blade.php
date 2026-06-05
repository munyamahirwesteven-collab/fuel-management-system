<?php

use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Edit Maintenance Record')] class extends Component {
    public MaintenanceRecord $maintenanceRecord;

    public ?int $vehicle_id = null;
    public string $maintenance_type = '';
    public string $description = '';
    public string $cost = '';
    public string $maintenance_date = '';
    public string $next_maintenance_date = '';
    public string $mileage_at_maintenance = '';
    public string $vendor = '';
    public string $status = 'pending';
    public string $notes = '';

    public function mount(): void
    {
        $this->vehicle_id = $this->maintenanceRecord->vehicle_id;
        $this->maintenance_type = $this->maintenanceRecord->maintenance_type;
        $this->description = $this->maintenanceRecord->description;
        $this->cost = (string) $this->maintenanceRecord->cost;
        $this->maintenance_date = $this->maintenanceRecord->maintenance_date->format('Y-m-d');
        $this->next_maintenance_date = $this->maintenanceRecord->next_maintenance_date?->format('Y-m-d') ?? '';
        $this->mileage_at_maintenance = (string) $this->maintenanceRecord->mileage_at_maintenance;
        $this->vendor = $this->maintenanceRecord->vendor;
        $this->status = $this->maintenanceRecord->status;
        $this->notes = $this->maintenanceRecord->notes ?? '';
    }

    public function with(): array
    {
        return [
            'vehicles' => Vehicle::orderBy('registration_number')->get(),
        ];
    }

    public function save(): void
    {
        $validated = $this->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'maintenance_type' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'cost' => ['required', 'numeric', 'min:0'],
            'maintenance_date' => ['required', 'date'],
            'next_maintenance_date' => ['nullable', 'date', 'after:maintenance_date'],
            'mileage_at_maintenance' => ['required', 'numeric', 'min:0'],
            'vendor' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'notes' => ['nullable', 'string', 'max:65535'],
        ]);

        $this->maintenanceRecord->update($validated);

        Flux::toast(variant: 'success', text: __('Maintenance record updated.'));

        $this->redirectRoute('maintenance.index', navigate: true);
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Edit Maintenance Record') }}</flux:heading>
    <flux:subheading>{{ __('Update maintenance record details.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <flux:select wire:model="vehicle_id" :label="__('Vehicle')" required>
                <option value="">{{ __('Select a vehicle...') }}</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}</option>
                @endforeach
            </flux:select>
            <flux:input wire:model="maintenance_type" :label="__('Maintenance Type')" type="text" required />
            <flux:input wire:model="cost" :label="__('Cost')" type="number" step="0.01" min="0" required />
            <flux:input wire:model="maintenance_date" :label="__('Maintenance Date')" type="date" required />
            <flux:input wire:model="next_maintenance_date" :label="__('Next Maintenance Date')" type="date" />
            <flux:input wire:model="mileage_at_maintenance" :label="__('Mileage at Maintenance')" type="number" step="0.01" min="0" required />
            <flux:input wire:model="vendor" :label="__('Vendor')" type="text" required />
            <flux:select wire:model="status" :label="__('Status')" required>
                <option value="pending">{{ __('Pending') }}</option>
                <option value="in_progress">{{ __('In Progress') }}</option>
                <option value="completed">{{ __('Completed') }}</option>
            </flux:select>
        </div>

        <flux:textarea wire:model="description" :label="__('Description')" required />
        <flux:textarea wire:model="notes" :label="__('Notes')" />

        <div class="flex items-center gap-3">
            <flux:button variant="primary" type="submit">
                {{ __('Update') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('maintenance.index')" wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
