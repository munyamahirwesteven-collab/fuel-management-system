<?php

use App\Models\FuelIssue;
use App\Models\FuelPurchase;
use App\Models\FuelType;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Fuel Cost Analysis')] class extends Component {
    public string $dateFrom;
    public string $dateTo;

    public function mount(): void
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    #[Computed]
    public function purchaseSummary(): array
    {
        return FuelPurchase::query()
            ->whereBetween('purchase_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->first()
            ->toArray();
    }

    #[Computed]
    public function issueSummary(): array
    {
        return FuelIssue::query()
            ->whereBetween('issue_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->first()
            ->toArray();
    }

    #[Computed]
    public function variance(): float
    {
        return (float) ($this->purchaseSummary['total_cost'] - $this->issueSummary['total_cost']);
    }

    #[Computed]
    public function avgUnitPrice(): float
    {
        $purchases = $this->purchaseSummary['total_quantity'];

        if ($purchases <= 0) {
            return 0;
        }

        $totalCost = FuelPurchase::query()
            ->whereBetween('purchase_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as weighted_cost')
            ->value('weighted_cost');

        return (float) $totalCost / $purchases;
    }

    #[Computed]
    public function comparisonByType()
    {
        $purchases = FuelPurchase::query()
            ->whereBetween('purchase_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('fuel_type_id')
            ->selectRaw('COALESCE(SUM(quantity), 0) as purchase_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as purchase_cost')
            ->groupBy('fuel_type_id')
            ->with('fuelType')
            ->get()
            ->keyBy('fuel_type_id');

        $issues = FuelIssue::query()
            ->whereBetween('issue_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('fuel_type_id')
            ->selectRaw('COALESCE(SUM(quantity), 0) as issue_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as issue_cost')
            ->groupBy('fuel_type_id')
            ->with('fuelType')
            ->get()
            ->keyBy('fuel_type_id');

        $fuelTypes = FuelType::where('is_active', true)->get();
        $rows = [];

        foreach ($fuelTypes as $type) {
            $p = $purchases->get($type->id);
            $i = $issues->get($type->id);

            $pq = (float) ($p?->purchase_quantity ?? 0);
            $pc = (float) ($p?->purchase_cost ?? 0);
            $iq = (float) ($i?->issue_quantity ?? 0);
            $ic = (float) ($i?->issue_cost ?? 0);

            $rows[] = (object) [
                'fuel_type' => $type,
                'purchase_quantity' => $pq,
                'purchase_cost' => $pc,
                'purchase_avg_price' => $pq > 0 ? $pc / $pq : 0,
                'issue_quantity' => $iq,
                'issue_cost' => $ic,
                'issue_avg_price' => $iq > 0 ? $ic / $iq : 0,
                'variance' => $pc - $ic,
                'quantity_variance' => $pq - $iq,
            ];
        }

        return collect($rows);
    }

    #[Computed]
    public function monthlyBreakdown()
    {
        $purchases = FuelPurchase::query()
            ->whereBetween('purchase_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw("strftime('%Y-%m', purchase_date) as month")
            ->selectRaw('COALESCE(SUM(quantity), 0) as purchase_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as purchase_cost')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $issues = FuelIssue::query()
            ->whereBetween('issue_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw("strftime('%Y-%m', issue_date) as month")
            ->selectRaw('COALESCE(SUM(quantity), 0) as issue_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as issue_cost')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $allMonths = $purchases->keys()->merge($issues->keys())->unique()->sort();

        $rows = [];
        foreach ($allMonths as $month) {
            $p = $purchases->get($month);
            $i = $issues->get($month);

            $pq = (float) ($p?->purchase_quantity ?? 0);
            $pc = (float) ($p?->purchase_cost ?? 0);
            $iq = (float) ($i?->issue_quantity ?? 0);
            $ic = (float) ($i?->issue_cost ?? 0);

            $rows[] = (object) [
                'month' => $month,
                'purchase_quantity' => $pq,
                'purchase_cost' => $pc,
                'issue_quantity' => $iq,
                'issue_cost' => $ic,
                'variance' => $pc - $ic,
            ];
        }

        return collect($rows);
    }

    #[Computed]
    public function costPerVehicle()
    {
        return FuelIssue::query()
            ->whereBetween('issue_date', [$this->dateFrom, $this->dateTo])
            ->selectRaw('vehicle_id')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COUNT(*) as entries')
            ->groupBy('vehicle_id')
            ->with('vehicle')
            ->orderByDesc('total_cost')
            ->get();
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
            <flux:heading size="xl">Fuel Cost Analysis</flux:heading>
            <flux:text class="mt-1">Compare purchase costs versus issued costs and analyze variances.</flux:text>
        </div>
        <div class="flex items-center gap-3">
            <flux:input type="date" wire:model.live="dateFrom" class="w-44" label="From" />
            <flux:input type="date" wire:model.live="dateTo" class="w-44" label="To" />
            <flux:button icon="printer" onclick="window.print()">Print</flux:button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card>
            <flux:text class="text-sm">Total Purchases</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->purchaseSummary['total_cost'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Total Issues</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->issueSummary['total_cost'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Variance</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->variance, 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Avg Unit Price</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->avgUnitPrice, 2) }}</flux:heading>
        </flux:card>
    </div>

    <flux:card>
        <flux:heading size="lg">Purchase vs Issue by Fuel Type</flux:heading>
        <flux:table class="mt-4">
            <flux:table.columns>
                <flux:table.column>Fuel Type</flux:table.column>
                <flux:table.column sortable>Purchased (L)</flux:table.column>
                <flux:table.column sortable>Purchase Cost</flux:table.column>
                <flux:table.column>Avg Purchase Price</flux:table.column>
                <flux:table.column sortable>Issued (L)</flux:table.column>
                <flux:table.column sortable>Issue Cost</flux:table.column>
                <flux:table.column>Avg Issue Price</flux:table.column>
                <flux:table.column sortable>Cost Variance</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->comparisonByType as $row)
                    <flux:table.row>
                        <flux:table.cell>
                            <flux:badge>{{ $row->fuel_type->name }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ number_format($row->purchase_quantity, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->purchase_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->purchase_avg_price, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->issue_quantity, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->issue_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->issue_avg_price, 2) }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge color="{{ $row->variance < 0 ? 'red' : 'green' }}">
                                {{ $row->variance >= 0 ? '+' : '' }}{{ number_format($row->variance, 2) }}
                            </flux:badge>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:card>
        <flux:heading size="lg">Monthly Cost Breakdown</flux:heading>
        <flux:table class="mt-4">
            <flux:table.columns>
                <flux:table.column sortable>Month</flux:table.column>
                <flux:table.column sortable>Purchase (L)</flux:table.column>
                <flux:table.column sortable>Purchase Cost</flux:table.column>
                <flux:table.column sortable>Issued (L)</flux:table.column>
                <flux:table.column sortable>Issue Cost</flux:table.column>
                <flux:table.column sortable>Variance</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->monthlyBreakdown as $row)
                    <flux:table.row>
                        <flux:table.cell>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y') }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->purchase_quantity, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->purchase_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->issue_quantity, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($row->issue_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge color="{{ $row->variance < 0 ? 'red' : 'green' }}">
                                {{ $row->variance >= 0 ? '+' : '' }}{{ number_format($row->variance, 2) }}
                            </flux:badge>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="text-center text-zinc-500">No data for the selected period.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:card>
        <flux:heading size="lg">Cost Per Vehicle</flux:heading>
        <flux:table class="mt-4">
            <flux:table.columns>
                <flux:table.column>Vehicle</flux:table.column>
                <flux:table.column sortable>Entries</flux:table.column>
                <flux:table.column sortable>Total Quantity</flux:table.column>
                <flux:table.column sortable>Total Cost</flux:table.column>
                <flux:table.column>Avg Cost/Entry</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->costPerVehicle as $entry)
                    <flux:table.row>
                        <flux:table.cell>{{ $entry->vehicle?->registration_number ?? 'N/A' }}</flux:table.cell>
                        <flux:table.cell>{{ $entry->entries }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($entry->total_quantity, 2) }} L</flux:table.cell>
                        <flux:table.cell>{{ number_format($entry->total_cost, 2) }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($entry->entries > 0 ? $entry->total_cost / $entry->entries : 0, 2) }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="text-center text-zinc-500">No fuel issues for the selected period.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
