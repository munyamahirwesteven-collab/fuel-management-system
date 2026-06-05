<?php

use App\Models\FuelIssue;
use App\Models\FuelStation;
use App\Models\Vehicle;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Issues')] class extends Component {
    use WithPagination;

    #[Url(as: 'vehicle')]
    public string $vehicleFilter = '';

    #[Url(as: 'station')]
    public string $stationFilter = '';

    #[Url(as: 'from')]
    public string $dateFrom = '';

    #[Url(as: 'to')]
    public string $dateTo = '';

    #[Computed]
    public function fuelIssues()
    {
        return FuelIssue::query()
            ->when($this->vehicleFilter, fn($q) => $q->where('vehicle_id', $this->vehicleFilter))
            ->when($this->stationFilter, fn($q) => $q->where('fuel_station_id', $this->stationFilter))
            ->when($this->dateFrom, fn($q) => $q->whereDate('issue_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('issue_date', '<=', $this->dateTo))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function vehicles()
    {
        return Vehicle::where('is_active', true)->orderBy('registration_number')->get();
    }

    #[Computed]
    public function stations()
    {
        return FuelStation::where('is_active', true)->orderBy('name')->get();
    }

    public function updatedVehicleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStationFilter(): void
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
        $this->reset(['vehicleFilter', 'stationFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('Fuel Issues') }}</flux:heading>
    <flux:subheading>{{ __('Fuel distribution and issuance records') }}</flux:subheading>

    <div class="mt-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-2 flex-wrap">
            <flux:select wire:model.live="vehicleFilter" placeholder="{{ __('All Vehicles') }}" class="max-w-[180px]">
                <option value="">{{ __('All Vehicles') }}</option>
                @foreach ($this->vehicles as $vehicle)
                    <option :value="$vehicle->id">{{ $vehicle->registration_number }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="stationFilter" placeholder="{{ __('All Stations') }}" class="max-w-[180px]">
                <option value="">{{ __('All Stations') }}</option>
                @foreach ($this->stations as $station)
                    <option :value="$station->id">{{ $station->name }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model.live="dateFrom" type="date" :label="__('From')" class="max-w-[160px]" />
            <flux:input wire:model.live="dateTo" type="date" :label="__('To')" class="max-w-[160px]" />

            @if ($vehicleFilter || $stationFilter || $dateFrom || $dateTo)
                <flux:button variant="ghost" wire:click="clearFilters" size="sm">
                    {{ __('Clear') }}
                </flux:button>
            @endif
        </div>

        <flux:button variant="primary" :href="route('fuel-issues.create')" wire:navigate>
            {{ __('New Issue') }}
        </flux:button>
    </div>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>{{ __('Vehicle') }}</flux:table.column>
            <flux:table.column>{{ __('Driver') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
            <flux:table.column>{{ __('Station') }}</flux:table.column>
            <flux:table.column>{{ __('Qty') }}</flux:table.column>
            <flux:table.column>{{ __('Unit Price') }}</flux:table.column>
            <flux:table.column>{{ __('Total Cost') }}</flux:table.column>
            <flux:table.column>{{ __('Mileage') }}</flux:table.column>
            <flux:table.column>{{ __('Issue Date') }}</flux:table.column>
            <flux:table.column>{{ __('Issued By') }}</flux:table.column>
            <flux:table.column>{{ __('Notes') }}</flux:table.column>
            <flux:table.column>{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->fuelIssues as $issue)
                <flux:table.row wire:key="{{ $issue->id }}">
                    <flux:table.cell>{{ $issue->vehicle?->registration_number }}</flux:table.cell>
                    <flux:table.cell>{{ $issue->driver?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $issue->fuelType?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $issue->fuelStation?->name }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($issue->quantity, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($issue->unit_price, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($issue->total_cost, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($issue->current_mileage, 0) }}</flux:table.cell>
                    <flux:table.cell>{{ $issue->issue_date?->format('Y-m-d') }}</flux:table.cell>
                    <flux:table.cell>{{ $issue->issuedBy?->name }}</flux:table.cell>
                    <flux:table.cell class="max-w-[150px] truncate">{{ $issue->notes }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="filled" :href="route('fuel-issues.edit', $issue->id)" wire:navigate icon="pencil" class="!p-1.5" />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="12" class="text-center">{{ __('No fuel issues found.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->fuelIssues->links(data: ['scrollTo' => false]) }}
    </div>
</div>
