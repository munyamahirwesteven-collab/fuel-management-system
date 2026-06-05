<?php

use App\Models\FuelStation;
use App\Models\FuelStock;
use App\Models\FuelType;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Stock Report')] class extends Component {
    public string $stockDate;

    public function mount(): void
    {
        $this->stockDate = now()->format('Y-m-d');
    }

    #[Computed]
    public function stockEntries()
    {
        return FuelStock::query()
            ->whereDate('stock_date', $this->stockDate)
            ->with(['fuelType', 'fuelStation'])
            ->orderBy('fuel_station_id')
            ->orderBy('fuel_type_id')
            ->get();
    }

    #[Computed]
    public function stations()
    {
        return FuelStation::where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function summary(): array
    {
        $entries = $this->stockEntries;

        return [
            'total_value' => $entries->sum(fn ($e) => (float) $e->closing_stock * (float) $e->unit_price),
            'total_liters' => $entries->sum(fn ($e) => (float) $e->closing_stock),
            'stations_count' => $entries->pluck('fuel_station_id')->unique()->count(),
        ];
    }

    public function updatedStockDate(): void
    {
        $this->dispatch('$refresh');
    }
};

?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Stock Report</flux:heading>
            <flux:text class="mt-1">Monitor current fuel stock levels across all stations.</flux:text>
        </div>
        <div class="flex items-center gap-3">
            <flux:input type="date" wire:model.live="stockDate" class="w-48" />
            <flux:button icon="printer" onclick="window.print()">Print</flux:button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <flux:card>
            <flux:text class="text-sm">Total Stock Value</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_value'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Total Liters</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_liters'], 2) }} L</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Stations</flux:text>
            <flux:heading class="text-2xl">{{ $this->summary['stations_count'] }}</flux:heading>
        </flux:card>
    </div>

    @if ($this->stockEntries->isNotEmpty())
        @foreach ($this->stations as $station)
            @php
                $stationEntries = $this->stockEntries->where('fuel_station_id', $station->id);
            @endphp
            @if ($stationEntries->isNotEmpty())
                <flux:card>
                    <flux:heading size="lg">{{ $station->name }}</flux:heading>
                    <flux:text class="text-sm">{{ $station->location }}</flux:text>

                    <flux:table class="mt-4">
                        <flux:table.columns>
                            <flux:table.column>Fuel Type</flux:table.column>
                            <flux:table.column sortable>Opening Stock</flux:table.column>
                            <flux:table.column sortable>Received</flux:table.column>
                            <flux:table.column sortable>Issued</flux:table.column>
                            <flux:table.column sortable>Closing Stock</flux:table.column>
                            <flux:table.column>Unit Price</flux:table.column>
                            <flux:table.column sortable>Value</flux:table.column>
                            <flux:table.column>Status</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @foreach ($stationEntries as $entry)
                                @php
                                    $closing = (float) $entry->closing_stock;
                                    $unitPrice = (float) $entry->unit_price;
                                    $value = $closing * $unitPrice;
                                    $isLow = $closing < 100;
                                    $isCritical = $closing < 50;
                                @endphp
                                <flux:table.row class="{{ $isCritical ? 'bg-red-50 dark:bg-red-950/20' : ($isLow ? 'bg-orange-50 dark:bg-orange-950/20' : '') }}">
                                    <flux:table.cell>
                                        <flux:badge>{{ $entry->fuelType?->name ?? 'N/A' }}</flux:badge>
                                    </flux:table.cell>
                                    <flux:table.cell>{{ number_format($entry->opening_stock, 2) }} L</flux:table.cell>
                                    <flux:table.cell>{{ number_format($entry->received_stock, 2) }} L</flux:table.cell>
                                    <flux:table.cell>{{ number_format($entry->issued_stock, 2) }} L</flux:table.cell>
                                    <flux:table.cell class="font-medium">{{ number_format($closing, 2) }} L</flux:table.cell>
                                    <flux:table.cell>{{ number_format($unitPrice, 2) }}</flux:table.cell>
                                    <flux:table.cell>{{ number_format($value, 2) }}</flux:table.cell>
                                    <flux:table.cell>
                                        @if ($isCritical)
                                            <flux:badge color="red">Critical</flux:badge>
                                        @elseif ($isLow)
                                            <flux:badge color="orange">Low</flux:badge>
                                        @else
                                            <flux:badge color="green">OK</flux:badge>
                                        @endif
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                </flux:card>
            @endif
        @endforeach
    @else
        <flux:card>
            <div class="flex flex-col items-center gap-2 py-8 text-center">
                <flux:icon name="archive-box" class="size-12 text-zinc-300 dark:text-zinc-600" />
                <flux:heading>No Stock Data Found</flux:heading>
                <flux:text>No stock records found for {{ \Carbon\Carbon::parse($this->stockDate)->format('F j, Y') }}.</flux:text>
            </div>
        </flux:card>
    @endif
</div>
