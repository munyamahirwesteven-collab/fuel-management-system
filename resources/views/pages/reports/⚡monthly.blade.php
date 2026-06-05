<?php

use App\Models\FuelIssue;
use App\Models\FuelType;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Monthly Report')] class extends Component {
    public string $selectedMonth;
    public string $selectedYear;

    public function mount(): void
    {
        $this->selectedMonth = now()->format('m');
        $this->selectedYear = now()->format('Y');
    }

    #[Computed]
    public function summary(): array
    {
        return FuelIssue::query()
            ->whereYear('issue_date', $this->selectedYear)
            ->whereMonth('issue_date', $this->selectedMonth)
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COUNT(*) as transactions_count')
            ->selectRaw('COALESCE(AVG(unit_price), 0) as avg_price')
            ->first()
            ->toArray();
    }

    #[Computed]
    public function dailyBreakdown()
    {
        return FuelIssue::query()
            ->whereYear('issue_date', $this->selectedYear)
            ->whereMonth('issue_date', $this->selectedMonth)
            ->selectRaw('issue_date')
            ->selectRaw('COUNT(*) as transactions')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->groupBy('issue_date')
            ->orderBy('issue_date')
            ->get();
    }

    #[Computed]
    public function typeBreakdown()
    {
        return FuelIssue::query()
            ->whereYear('issue_date', $this->selectedYear)
            ->whereMonth('issue_date', $this->selectedMonth)
            ->selectRaw('fuel_type_id')
            ->selectRaw('COUNT(*) as transactions')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->groupBy('fuel_type_id')
            ->with('fuelType')
            ->get();
    }

    #[Computed]
    public function maxDailyQuantity(): float
    {
        $max = $this->dailyBreakdown->max('total_quantity');
        return $max > 0 ? (float) $max : 1;
    }

    #[Computed]
    public function fuelTypes()
    {
        return FuelType::where('is_active', true)->get();
    }

    public function updatedSelectedMonth(): void
    {
        $this->dispatch('$refresh');
    }

    public function updatedSelectedYear(): void
    {
        $this->dispatch('$refresh');
    }
};

?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Monthly Report</flux:heading>
            <flux:text class="mt-1">View consolidated monthly fuel consumption data.</flux:text>
        </div>
        <div class="flex items-center gap-3">
            <flux:select wire:model.live="selectedMonth" class="w-36">
                @foreach (range(1, 12) as $m)
                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}">{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="selectedYear" class="w-28">
                @foreach (range(now()->year - 5, now()->year) as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endforeach
            </flux:select>
            <flux:button icon="printer" onclick="window.print()">Print</flux:button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card>
            <flux:text class="text-sm">Total Fuel Used</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_quantity'], 2) }} L</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Total Cost</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_cost'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Avg Price/Liter</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['avg_price'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Transactions</flux:text>
            <flux:heading class="text-2xl">{{ $this->summary['transactions_count'] }}</flux:heading>
        </flux:card>
    </div>

    <flux:card>
        <flux:heading size="lg">By Fuel Type</flux:heading>
        <flux:table class="mt-4">
            <flux:table.columns>
                <flux:table.column>Fuel Type</flux:table.column>
                <flux:table.column sortable>Transactions</flux:table.column>
                <flux:table.column sortable>Total Quantity</flux:table.column>
                <flux:table.column sortable>Total Cost</flux:table.column>
                <flux:table.column sortable>Avg Price/L</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->typeBreakdown as $type)
                    <flux:table.row>
                        <flux:table.cell>
                            <flux:badge>{{ $type->fuelType?->name ?? 'N/A' }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $type->transactions }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($type->total_quantity, 2) }} L</flux:table.cell>
                        <flux:table.cell>{{ number_format($type->total_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($type->total_quantity > 0 ? $type->total_cost / $type->total_quantity : 0, 2) }}</flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:card>
        <flux:heading size="lg">Daily Consumption Chart</flux:heading>
        <div class="mt-4 space-y-1">
            @php $maxQty = $this->maxDailyQuantity; @endphp
            @foreach ($this->dailyBreakdown as $day)
                @php
                    $pct = $maxQty > 0 ? ($day->total_quantity / $maxQty) * 100 : 0;
                    $color = $pct > 75 ? 'bg-red-500' : ($pct > 50 ? 'bg-amber-500' : ($pct > 25 ? 'bg-blue-500' : 'bg-green-500'));
                @endphp
                <div class="flex items-center gap-3">
                    <span class="w-24 shrink-0 text-xs text-zinc-500">
                        {{ \Carbon\Carbon::parse($day->issue_date)->format('M j, D') }}
                    </span>
                    <div class="flex h-6 flex-1 items-center rounded bg-zinc-100 dark:bg-zinc-800">
                        <div class="{{ $color }} h-full rounded transition-all" x-data="{ w: {{ $pct }} }" :style="'width:' + w + '%'"></div>
                    </div>
                    <span class="w-28 text-right text-xs font-medium tabular-nums">{{ number_format($day->total_quantity, 1) }} L</span>
                    <span class="w-24 text-right text-xs text-zinc-500 tabular-nums">{{ number_format($day->total_cost, 0) }}</span>
                </div>
            @endforeach
        </div>
    </flux:card>

    <flux:card>
        <flux:heading size="lg">Daily Breakdown</flux:heading>
        <flux:table class="mt-4">
            <flux:table.columns>
                <flux:table.column sortable>Date</flux:table.column>
                <flux:table.column sortable>Transactions</flux:table.column>
                <flux:table.column sortable>Quantity</flux:table.column>
                <flux:table.column sortable>Cost</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->dailyBreakdown as $day)
                    <flux:table.row>
                        <flux:table.cell>{{ \Carbon\Carbon::parse($day->issue_date)->format('M j, Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $day->transactions }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($day->total_quantity, 2) }} L</flux:table.cell>
                        <flux:table.cell>{{ number_format($day->total_cost, 2) }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="text-center text-zinc-500">No data for this month.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
