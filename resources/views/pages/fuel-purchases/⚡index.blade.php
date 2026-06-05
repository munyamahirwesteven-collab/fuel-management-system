<?php

use App\Models\FuelPurchase;
use App\Models\FuelStation;
use App\Models\FuelType;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Purchases')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $station_id = '';
    public string $fuel_type_id = '';
    public string $date_from = '';
    public string $date_to = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStationId(): void
    {
        $this->resetPage();
    }

    public function updatingFuelTypeId(): void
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
        $this->reset(['search', 'station_id', 'fuel_type_id', 'date_from', 'date_to']);
    }

    public function delete(FuelPurchase $fuelPurchase): void
    {
        $fuelPurchase->delete();

        Flux::toast(variant: 'success', text: __('Fuel purchase deleted.'));
    }

    public function with(): array
    {
        return [
            'fuelPurchases' => FuelPurchase::with(['fuelStation', 'fuelType', 'recordedBy'])
                ->when($this->search, fn($q) => $q->where(function ($query) {
                    $query->where('invoice_number', 'like', "%{$this->search}%")
                        ->orWhereHas('fuelStation', fn($sq) => $sq->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->station_id, fn($q) => $q->where('fuel_station_id', $this->station_id))
                ->when($this->fuel_type_id, fn($q) => $q->where('fuel_type_id', $this->fuel_type_id))
                ->when($this->date_from, fn($q) => $q->whereDate('purchase_date', '>=', $this->date_from))
                ->when($this->date_to, fn($q) => $q->whereDate('purchase_date', '<=', $this->date_to))
                ->latest()
                ->paginate(10),
            'stations' => FuelStation::where('is_active', true)->get(),
            'fuelTypes' => FuelType::where('is_active', true)->get(),
        ];
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Fuel Purchases') }}</flux:heading>
    <flux:subheading>{{ __('Record and manage fuel purchases.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3 flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                :placeholder="__('Search by invoice or station...')"
                class="max-w-xs"
            />
            <flux:select wire:model.live="station_id" class="max-w-48">
                <option value="">{{ __('All Stations') }}</option>
                @foreach($stations as $station)
                    <option value="{{ $station->id }}">{{ $station->name }}</option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="fuel_type_id" class="max-w-40">
                <option value="">{{ __('All Fuel Types') }}</option>
                @foreach($fuelTypes as $fuelType)
                    <option value="{{ $fuelType->id }}">{{ $fuelType->name }}</option>
                @endforeach
            </flux:select>
            <flux:input wire:model.live="date_from" type="date" class="max-w-40" />
            <flux:input wire:model.live="date_to" type="date" class="max-w-40" />
            @if($search || $station_id || $fuel_type_id || $date_from || $date_to)
                <flux:button variant="ghost" wire:click="clearFilters" size="sm">
                    {{ __('Clear') }}
                </flux:button>
            @endif
        </div>
        <flux:button variant="primary" :href="route('fuel-purchases.create')" wire:navigate>
            {{ __('Record Purchase') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Invoice #') }}</flux:table.column>
            <flux:table.column>{{ __('Station') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
            <flux:table.column>{{ __('Quantity') }}</flux:table.column>
            <flux:table.column>{{ __('Unit Price') }}</flux:table.column>
            <flux:table.column>{{ __('Total Cost') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column>{{ __('Recorded By') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($fuelPurchases as $purchase)
                <flux:table.row>
                    <flux:table.cell class="font-medium">{{ $purchase->invoice_number }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->fuelStation?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->fuelType?->name }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($purchase->quantity, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($purchase->unit_price, 2) }}</flux:table.cell>
                    <flux:table.cell class="font-medium">{{ number_format($purchase->total_cost, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->purchase_date?->format('Y-m-d') }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->recordedBy?->name }}</flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('fuel-purchases.edit', $purchase)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $purchase->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this purchase?') }}"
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
                        {{ __('No fuel purchases found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $fuelPurchases->links() }}
    </div>
</div>
