<?php

use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Carbon\Carbon;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

new #[Title('Maintenance Records')] class extends Component {
    use WithPagination;

    #[Url]
    public string $vehicle_id = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $date_from = '';

    #[Url]
    public string $date_to = '';

    public function updatingVehicleId(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function delete(MaintenanceRecord $record): void
    {
        $record->delete();

        Flux::toast(variant: 'success', text: __('Maintenance record deleted.'));
    }

    public function with(): array
    {
        return [
            'records' => MaintenanceRecord::query()
                ->with('vehicle')
                ->when($this->vehicle_id, fn($q) => $q->where('vehicle_id', $this->vehicle_id))
                ->when($this->status, fn($q) => $q->where('status', $this->status))
                ->when($this->date_from, fn($q) => $q->whereDate('maintenance_date', '>=', Carbon::parse($this->date_from)))
                ->when($this->date_to, fn($q) => $q->whereDate('maintenance_date', '<=', Carbon::parse($this->date_to)))
                ->latest('maintenance_date')
                ->paginate(10),
            'vehicles' => Vehicle::orderBy('registration_number')->get(),
        ];
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Maintenance Records') }}</flux:heading>
    <flux:subheading>{{ __('Track vehicle maintenance and service history.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4 flex-wrap">
            <flux:select wire:model.live="vehicle_id" class="max-w-56">
                <option value="">{{ __('All Vehicles') }}</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}</option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="status" class="max-w-40">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="pending">{{ __('Pending') }}</option>
                <option value="in_progress">{{ __('In Progress') }}</option>
                <option value="completed">{{ __('Completed') }}</option>
            </flux:select>
            <flux:input wire:model.live="date_from" type="date" class="max-w-36" :placeholder="__('From date')" />
            <flux:input wire:model.live="date_to" type="date" class="max-w-36" :placeholder="__('To date')" />
        </div>
        <flux:button variant="primary" :href="route('maintenance.create')" wire:navigate>
            {{ __('Add Record') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Vehicle') }}</flux:table.column>
            <flux:table.column>{{ __('Type') }}</flux:table.column>
            <flux:table.column>{{ __('Description') }}</flux:table.column>
            <flux:table.column>{{ __('Cost') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column>{{ __('Next Date') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Vendor') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($records as $record)
                <flux:table.row wire:key="{{ $record->id }}">
                    <flux:table.cell class="font-medium">{{ $record->vehicle->registration_number }}</flux:table.cell>
                    <flux:table.cell>{{ $record->maintenance_type }}</flux:table.cell>
                    <flux:table.cell class="max-w-xs truncate">{{ $record->description }}</flux:table.cell>
                    <flux:table.cell>{{ number_format((float) $record->cost, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ $record->maintenance_date->format('Y-m-d') }}</flux:table.cell>
                    <flux:table.cell>{{ $record->next_maintenance_date?->format('Y-m-d') ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge
                            :color="$record->status === 'completed' ? 'emerald' : ($record->status === 'in_progress' ? 'blue' : 'amber')"
                            size="sm"
                        >
                            {{ str_replace('_', ' ', ucfirst($record->status)) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $record->vendor }}</flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('maintenance.edit', $record)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $record->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this record?') }}"
                            variant="ghost"
                            size="sm"
                            icon="trash"
                            class="text-red-500 hover:text-red-700"
                        />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="9" class="text-center py-8 text-zinc-500">
                        {{ __('No maintenance records found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $records->links() }}
    </div>
</div>
