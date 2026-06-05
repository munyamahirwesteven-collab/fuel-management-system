<?php

use App\Models\FuelStation;
use App\Models\FuelStock;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Stocks')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $date_from = '';
    public string $date_to = '';
    public string $station_id = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStationId(): void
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

    public function clearFilters(): void
    {
        $this->reset(['search', 'station_id', 'date_from', 'date_to']);
    }

    public function with(): array
    {
        $stations = FuelStation::with(['fuelStocks' => function ($query) {
            $query->with('fuelType')
                ->when($this->date_from, fn($q) => $q->whereDate('stock_date', '>=', $this->date_from))
                ->when($this->date_to, fn($q) => $q->whereDate('stock_date', '<=', $this->date_to))
                ->when($this->search, fn($q) => $q->whereHas('fuelType', fn($sq) => $sq->where('name', 'like', "%{$this->search}%")))
                ->latest();
        }])
            ->when($this->station_id, fn($q) => $q->where('id', $this->station_id))
            ->when($this->search, fn($q) => $q->where(function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhereHas('fuelStocks.fuelType', fn($sq) => $sq->where('name', 'like', "%{$this->search}%"));
            }))
            ->get();

        return [
            'stations' => $stations,
            'allStations' => FuelStation::where('is_active', true)->get(),
        ];
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Fuel Stocks') }}</flux:heading>
    <flux:subheading>{{ __('Current stock levels by station.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center gap-3 mb-6">
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('Search station or fuel type...')"
            class="max-w-xs"
        />
        <flux:select wire:model.live="station_id" class="max-w-48">
            <option value="">{{ __('All Stations') }}</option>
            @foreach($allStations as $station)
                <option value="{{ $station->id }}">{{ $station->name }}</option>
            @endforeach
        </flux:select>
        <flux:input wire:model.live="date_from" type="date" class="max-w-40" />
        <flux:input wire:model.live="date_to" type="date" class="max-w-40" />
        @if($search || $station_id || $date_from || $date_to)
            <flux:button variant="ghost" wire:click="clearFilters" size="sm">
                {{ __('Clear') }}
            </flux:button>
        @endif
    </div>

    <div class="space-y-6">
        @forelse($stations as $station)
            <flux:card>
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading>{{ $station->name }}</flux:heading>
                        <flux:text class="text-sm">{{ $station->location }}</flux:text>
                    </div>
                    <flux:badge :color="$station->is_active ? 'emerald' : 'red'" size="sm">
                        {{ $station->is_active ? __('Active') : __('Inactive') }}
                    </flux:badge>
                </div>

                <flux:separator class="my-4" />

                @if($station->fuelStocks->isNotEmpty())
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
                            <flux:table.column>{{ __('Opening Stock') }}</flux:table.column>
                            <flux:table.column>{{ __('Received') }}</flux:table.column>
                            <flux:table.column>{{ __('Issued') }}</flux:table.column>
                            <flux:table.column>{{ __('Closing Stock') }}</flux:table.column>
                            <flux:table.column>{{ __('Date') }}</flux:table.column>
                            <flux:table.column>{{ __('Status') }}</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @foreach($station->fuelStocks as $stock)
                                @php
                                    $closing = ($stock->opening_stock + $stock->received_stock) - $stock->issued_stock;
                                    $isLow = $closing <= 100;
                                @endphp
                                <flux:table.row>
                                    <flux:table.cell class="font-medium">{{ $stock->fuelType?->name }}</flux:table.cell>
                                    <flux:table.cell>{{ number_format($stock->opening_stock, 2) }}</flux:table.cell>
                                    <flux:table.cell>{{ number_format($stock->received_stock, 2) }}</flux:table.cell>
                                    <flux:table.cell>{{ number_format($stock->issued_stock, 2) }}</flux:table.cell>
                                    <flux:table.cell class="font-medium">{{ number_format($closing, 2) }}</flux:table.cell>
                                    <flux:table.cell>{{ $stock->stock_date?->format('Y-m-d') }}</flux:table.cell>
                                    <flux:table.cell>
                                        @if($isLow)
                                            <flux:badge size="sm" color="amber">
                                                {{ __('Low Stock') }}
                                            </flux:badge>
                                        @else
                                            <flux:badge size="sm" color="emerald">
                                                {{ __('In Stock') }}
                                            </flux:badge>
                                        @endif
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    <flux:text class="py-6 text-center">{{ __('No stock records for this station.') }}</flux:text>
                @endif
            </flux:card>
        @empty
            <flux:text class="py-12 text-center">{{ __('No stations or stock records found.') }}</flux:text>
        @endforelse
    </div>
</div>
