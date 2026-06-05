<?php

use App\Models\Vehicle;
use App\Models\VehicleFuelLog;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Consumption')] class extends Component {
    use WithPagination;

    #[Url(as: 'vehicle')]
    public string $vehicleFilter = '';

    #[Url(as: 'from')]
    public string $dateFrom = '';

    #[Url(as: 'to')]
    public string $dateTo = '';

    #[Computed]
    public function summary()
    {
        $query = VehicleFuelLog::query()
            ->when($this->vehicleFilter, fn($q) => $q->where('vehicle_id', $this->vehicleFilter))
            ->when($this->dateFrom, fn($q) => $q->whereDate('log_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('log_date', '<=', $this->dateTo));

        return [
            'total_fuel' => (clone $query)->sum('quantity'),
            'total_cost' => (clone $query)->sum('total_cost'),
            'total_distance' => (clone $query)->sum('distance_traveled'),
            'avg_consumption' => (function () use ($query) {
                $totalDistance = (clone $query)->sum('distance_traveled');
                $totalFuel = (clone $query)->sum('quantity');

                return $totalDistance > 0 ? round(($totalFuel / $totalDistance) * 100, 2) : 0;
            })(),
        ];
    }

    #[Computed]
    public function fuelLogs()
    {
        return VehicleFuelLog::query()
            ->when($this->vehicleFilter, fn($q) => $q->where('vehicle_id', $this->vehicleFilter))
            ->when($this->dateFrom, fn($q) => $q->whereDate('log_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('log_date', '<=', $this->dateTo))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function vehicles()
    {
        return Vehicle::where('is_active', true)->orderBy('registration_number')->get();
    }

    public function updatedVehicleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['vehicleFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('Fuel Consumption') }}</flux:heading>
    <flux:subheading>{{ __('Vehicle fuel consumption tracking') }}</flux:subheading>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card class="p-4">
            <div class="text-sm font-medium text-zinc-500">{{ __('Total Fuel Used') }}</div>
            <div class="mt-1 text-2xl font-bold">{{ number_format($this->summary['total_fuel'], 2) }} <span class="text-sm font-normal text-zinc-500">L</span></div>
        </flux:card>

        <flux:card class="p-4">
            <div class="text-sm font-medium text-zinc-500">{{ __('Avg Consumption') }}</div>
            <div class="mt-1 text-2xl font-bold">{{ number_format($this->summary['avg_consumption'], 2) }} <span class="text-sm font-normal text-zinc-500">L/100km</span></div>
        </flux:card>

        <flux:card class="p-4">
            <div class="text-sm font-medium text-zinc-500">{{ __('Total Cost') }}</div>
            <div class="mt-1 text-2xl font-bold">{{ number_format($this->summary['total_cost'], 2) }} <span class="text-sm font-normal text-zinc-500">RWF</span></div>
        </flux:card>

        <flux:card class="p-4">
            <div class="text-sm font-medium text-zinc-500">{{ __('Total Distance') }}</div>
            <div class="mt-1 text-2xl font-bold">{{ number_format($this->summary['total_distance'], 0) }} <span class="text-sm font-normal text-zinc-500">km</span></div>
        </flux:card>
    </div>

    <div class="mt-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-2 flex-wrap">
            <flux:select wire:model.live="vehicleFilter" placeholder="{{ __('All Vehicles') }}" class="max-w-[180px]">
                <option value="">{{ __('All Vehicles') }}</option>
                @foreach ($this->vehicles as $vehicle)
                    <option :value="$vehicle->id">{{ $vehicle->registration_number }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model.live="dateFrom" type="date" :label="__('From')" class="max-w-[160px]" />
            <flux:input wire:model.live="dateTo" type="date" :label="__('To')" class="max-w-[160px]" />

            @if ($vehicleFilter || $dateFrom || $dateTo)
                <flux:button variant="ghost" wire:click="clearFilters" size="sm">
                    {{ __('Clear') }}
                </flux:button>
            @endif
        </div>

        <flux:button variant="primary" :href="route('fuel-consumption.create')" wire:navigate>
            {{ __('New Log') }}
        </flux:button>
    </div>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>{{ __('Vehicle') }}</flux:table.column>
            <flux:table.column>{{ __('Driver') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
            <flux:table.column>{{ __('Qty') }}</flux:table.column>
            <flux:table.column>{{ __('Mileage') }}</flux:table.column>
            <flux:table.column>{{ __('Prev Mileage') }}</flux:table.column>
            <flux:table.column>{{ __('Distance') }}</flux:table.column>
            <flux:table.column>{{ __('Consumption') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->fuelLogs as $log)
                <flux:table.row wire:key="{{ $log->id }}">
                    <flux:table.cell>{{ $log->vehicle?->registration_number }}</flux:table.cell>
                    <flux:table.cell>{{ $log->driver?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $log->fuelType?->name }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($log->quantity, 2) }} L</flux:table.cell>
                    <flux:table.cell>{{ number_format($log->mileage, 0) }} km</flux:table.cell>
                    <flux:table.cell>{{ number_format($log->previous_mileage, 0) }} km</flux:table.cell>
                    <flux:table.cell>{{ number_format($log->distance_traveled, 0) }} km</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge variant="{{ $log->fuel_consumption > 0 ? ($log->fuel_consumption > 15 ? 'danger' : ($log->fuel_consumption > 10 ? 'warning' : 'success')) : 'warning' }}" size="sm">
                            {{ number_format($log->fuel_consumption, 2) }} L/100km
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $log->log_date?->format('Y-m-d') }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="9" class="text-center">{{ __('No fuel consumption records found.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->fuelLogs->links(data: ['scrollTo' => false]) }}
    </div>
</div>
