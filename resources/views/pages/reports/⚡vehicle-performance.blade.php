<?php

use App\Models\Vehicle;
use App\Models\VehicleFuelLog;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Vehicle Performance Report')] class extends Component {
    public string $selectedVehicle = '';
    public string $dateFrom;
    public string $dateTo;

    public function mount(): void
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    #[Computed]
    public function vehicles()
    {
        return Vehicle::where('is_active', true)->orderBy('registration_number')->get();
    }

    #[Computed]
    public function summary(): array
    {
        if (blank($this->selectedVehicle)) {
            return ['total_quantity' => 0, 'total_distance' => 0, 'avg_consumption' => 0, 'total_cost' => 0];
        }

        $data = VehicleFuelLog::query()
            ->where('vehicle_id', $this->selectedVehicle)
            ->whereBetween('log_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(distance_traveled), 0) as total_distance')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->first();

        $avgConsumption = $data->total_distance > 0
            ? ($data->total_quantity / $data->total_distance) * 100
            : 0;

        return [
            'total_quantity' => (float) $data->total_quantity,
            'total_distance' => (float) $data->total_distance,
            'avg_consumption' => $avgConsumption,
            'total_cost' => (float) $data->total_cost,
        ];
    }

    #[Computed]
    public function logs()
    {
        if (blank($this->selectedVehicle)) {
            return collect();
        }

        return VehicleFuelLog::query()
            ->where('vehicle_id', $this->selectedVehicle)
            ->whereBetween('log_date', [$this->dateFrom, $this->dateTo])
            ->with(['fuelType', 'driver'])
            ->orderBy('log_date', 'desc')
            ->get();
    }

    #[Computed]
    public function monthlyComparison()
    {
        if (blank($this->selectedVehicle)) {
            return collect();
        }

        return VehicleFuelLog::query()
            ->where('vehicle_id', $this->selectedVehicle)
            ->whereBetween('log_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw("strftime('%Y-%m', log_date) as month")
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(distance_traveled), 0) as total_distance')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COUNT(*) as entries')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    #[Computed]
    public function selectedVehicleName(): string
    {
        if (blank($this->selectedVehicle)) {
            return '';
        }
        $vehicle = Vehicle::find($this->selectedVehicle);
        return $vehicle ? "{$vehicle->registration_number} ({$vehicle->make} {$vehicle->model})" : '';
    }

    public function updatedSelectedVehicle(): void
    {
        $this->dispatch('$refresh');
    }

    public function updatedDateFrom(): void
    {
        $this->dispatch('$refresh');
    }

    public function updatedDateTo(): void
    {
        $this->dispatch('$refresh');
    }
};

?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Vehicle Performance Report</flux:heading>
            <flux:text class="mt-1">Analyze fuel efficiency and consumption per vehicle.</flux:text>
        </div>
        <div class="flex items-center gap-3">
            <flux:button icon="printer" onclick="window.print()">Print</flux:button>
        </div>
    </div>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
        <div class="w-full sm:w-64">
            <flux:select wire:model.live="selectedVehicle" placeholder="Select a vehicle...">
                @foreach ($this->vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}</option>
                @endforeach
            </flux:select>
            <flux:error name="selectedVehicle" />
        </div>
        <div class="w-full sm:w-44">
            <flux:input type="date" wire:model.live="dateFrom" label="From" />
        </div>
        <div class="w-full sm:w-44">
            <flux:input type="date" wire:model.live="dateTo" label="To" />
        </div>
    </div>

    @if (blank($this->selectedVehicle))
        <flux:card>
            <div class="flex flex-col items-center gap-2 py-8 text-center">
                <flux:icon name="truck" class="size-12 text-zinc-300 dark:text-zinc-600" />
                <flux:heading>Select a Vehicle</flux:heading>
                <flux:text>Choose a vehicle from the dropdown to view its performance report.</flux:text>
            </div>
        </flux:card>
    @else
        <div>
            <flux:heading size="sm" class="mb-4">{{ $this->selectedVehicleName }}</flux:heading>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <flux:card>
                    <flux:text class="text-sm">Fuel Consumed</flux:text>
                    <flux:heading class="text-2xl">{{ number_format($this->summary['total_quantity'], 2) }} L</flux:heading>
                </flux:card>
                <flux:card>
                    <flux:text class="text-sm">Distance Traveled</flux:text>
                    <flux:heading class="text-2xl">{{ number_format($this->summary['total_distance'], 0) }} km</flux:heading>
                </flux:card>
                <flux:card>
                    <flux:text class="text-sm">Avg Consumption</flux:text>
                    <flux:heading class="text-2xl">{{ number_format($this->summary['avg_consumption'], 2) }} L/100km</flux:heading>
                </flux:card>
                <flux:card>
                    <flux:text class="text-sm">Total Cost</flux:text>
                    <flux:heading class="text-2xl">{{ number_format($this->summary['total_cost'], 2) }}</flux:heading>
                </flux:card>
            </div>
        </div>

        @if ($this->monthlyComparison->isNotEmpty())
            <flux:card>
                <flux:heading size="lg">Month-by-Month Comparison</flux:heading>
                <flux:table class="mt-4">
                    <flux:table.columns>
                        <flux:table.column sortable>Month</flux:table.column>
                        <flux:table.column sortable>Entries</flux:table.column>
                        <flux:table.column sortable>Fuel (L)</flux:table.column>
                        <flux:table.column sortable>Distance (km)</flux:table.column>
                        <flux:table.column sortable>Consumption (L/100km)</flux:table.column>
                        <flux:table.column sortable>Cost</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->monthlyComparison as $month)
                            @php
                                $consumption = $month->total_distance > 0
                                    ? ($month->total_quantity / $month->total_distance) * 100
                                    : 0;
                            @endphp
                            <flux:table.row>
                                <flux:table.cell>{{ \Carbon\Carbon::createFromFormat('Y-m', $month->month)->format('M Y') }}</flux:table.cell>
                                <flux:table.cell>{{ $month->entries }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($month->total_quantity, 2) }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($month->total_distance, 0) }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge color="{{ $consumption > 15 ? 'red' : ($consumption > 10 ? 'amber' : 'green') }}">
                                        {{ number_format($consumption, 2) }}
                                    </flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>{{ number_format($month->total_cost, 2) }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        @endif

        @if ($this->logs->isNotEmpty())
            <flux:card>
                <flux:heading size="lg">Fuel Logs</flux:heading>
                <flux:table class="mt-4">
                    <flux:table.columns>
                        <flux:table.column sortable>Date</flux:table.column>
                        <flux:table.column sortable>Driver</flux:table.column>
                        <flux:table.column sortable>Fuel Type</flux:table.column>
                        <flux:table.column sortable>Quantity</flux:table.column>
                        <flux:table.column sortable>Unit Price</flux:table.column>
                        <flux:table.column sortable>Cost</flux:table.column>
                        <flux:table.column sortable>Mileage</flux:table.column>
                        <flux:table.column sortable>Distance</flux:table.column>
                        <flux:table.column sortable>Consumption</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->logs as $log)
                            <flux:table.row>
                                <flux:table.cell>{{ \Carbon\Carbon::parse($log->log_date)->format('M j, Y') }}</flux:table.cell>
                                <flux:table.cell>{{ $log->driver?->name ?? 'N/A' }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge>{{ $log->fuelType?->name ?? 'N/A' }}</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>{{ number_format($log->quantity, 2) }} L</flux:table.cell>
                                <flux:table.cell>{{ number_format($log->unit_price, 2) }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($log->total_cost, 2) }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($log->mileage, 0) }} km</flux:table.cell>
                                <flux:table.cell>{{ number_format($log->distance_traveled, 0) }} km</flux:table.cell>
                                <flux:table.cell>{{ number_format($log->fuel_consumption, 2) }} L/100km</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        @else
            <flux:card>
                <div class="flex flex-col items-center gap-2 py-8 text-center">
                    <flux:icon name="document-text" class="size-12 text-zinc-300 dark:text-zinc-600" />
                    <flux:heading>No Fuel Logs Found</flux:heading>
                    <flux:text>No records found for the selected vehicle and date range.</flux:text>
                </div>
            </flux:card>
        @endif
    @endif
</div>
