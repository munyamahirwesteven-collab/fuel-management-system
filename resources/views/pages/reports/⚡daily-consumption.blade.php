<?php

use App\Models\Driver;
use App\Models\FuelIssue;
use App\Models\FuelType;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Daily Consumption Report')] class extends Component {
    public string $reportDate;

    public function mount(): void
    {
        $this->reportDate = now()->format('Y-m-d');
    }

    #[Computed]
    public function summary(): array
    {
        return FuelIssue::query()
            ->whereDate('issue_date', $this->reportDate)
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->selectRaw('COUNT(DISTINCT vehicle_id) as vehicles_count')
            ->first()
            ->toArray();
    }

    #[Computed]
    public function issues()
    {
        return FuelIssue::query()
            ->whereDate('issue_date', $this->reportDate)
            ->with(['vehicle', 'driver', 'fuelType'])
            ->orderBy('fuel_type_id')
            ->orderBy('created_at')
            ->get();
    }

    #[Computed]
    public function subtotalsByType()
    {
        return FuelIssue::query()
            ->whereDate('issue_date', $this->reportDate)
            ->selectRaw('fuel_type_id')
            ->selectRaw('COUNT(*) as transaction_count')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_quantity')
            ->selectRaw('COALESCE(SUM(total_cost), 0) as total_cost')
            ->groupBy('fuel_type_id')
            ->with('fuelType')
            ->get();
    }

    #[Computed]
    public function fuelTypes()
    {
        return FuelType::where('is_active', true)->get();
    }

    public function updatedReportDate(): void
    {
        $this->dispatch('$refresh');
    }
};

?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Daily Consumption Report</flux:heading>
            <flux:text class="mt-1">Fuel issues and consumption for a specific date.</flux:text>
        </div>
        <div class="flex items-center gap-3">
            <flux:input type="date" wire:model.live="reportDate" class="w-48" />
            <flux:button icon="printer" onclick="window.print()">Print</flux:button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <flux:card>
            <flux:text class="text-sm">Total Fuel Issued</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_quantity'], 2) }} L</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Total Cost</flux:text>
            <flux:heading class="text-2xl">{{ number_format($this->summary['total_cost'], 2) }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text class="text-sm">Vehicles Refueled</flux:text>
            <flux:heading class="text-2xl">{{ $this->summary['vehicles_count'] }}</flux:heading>
        </flux:card>
    </div>

    @if ($this->issues->isNotEmpty())
        <flux:card>
            <flux:heading size="lg">Fuel Type Subtotals</flux:heading>
            <flux:table class="mt-4">
                <flux:table.columns>
                    <flux:table.column>Fuel Type</flux:table.column>
                    <flux:table.column>Transactions</flux:table.column>
                    <flux:table.column sortable>Total Quantity</flux:table.column>
                    <flux:table.column sortable>Total Cost</flux:table.column>
                    <flux:table.column sortable>Avg Unit Price</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($this->subtotalsByType as $subtotal)
                        <flux:table.row>
                            <flux:table.cell>{{ $subtotal->fuelType?->name ?? 'N/A' }}</flux:table.cell>
                            <flux:table.cell>{{ $subtotal->transaction_count }}</flux:table.cell>
                            <flux:table.cell>{{ number_format($subtotal->total_quantity, 2) }} L</flux:table.cell>
                            <flux:table.cell>{{ number_format($subtotal->total_cost, 2) }}</flux:table.cell>
                            <flux:table.cell>{{ number_format($subtotal->total_quantity > 0 ? $subtotal->total_cost / $subtotal->total_quantity : 0, 2) }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </flux:card>

        <flux:card>
            <flux:heading size="lg">Detailed Transactions</flux:heading>
            <flux:table class="mt-4">
                <flux:table.columns>
                    <flux:table.column sortable>Vehicle</flux:table.column>
                    <flux:table.column sortable>Driver</flux:table.column>
                    <flux:table.column sortable>Fuel Type</flux:table.column>
                    <flux:table.column sortable>Quantity</flux:table.column>
                    <flux:table.column sortable>Unit Price</flux:table.column>
                    <flux:table.column sortable>Cost</flux:table.column>
                    <flux:table.column sortable>Mileage</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($this->issues as $issue)
                        <flux:table.row>
                            <flux:table.cell>{{ $issue->vehicle?->registration_number ?? 'N/A' }}</flux:table.cell>
                            <flux:table.cell>{{ $issue->driver?->name ?? 'N/A' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge>{{ $issue->fuelType?->name ?? 'N/A' }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ number_format($issue->quantity, 2) }} L</flux:table.cell>
                            <flux:table.cell>{{ number_format($issue->unit_price, 2) }}</flux:table.cell>
                            <flux:table.cell>{{ number_format($issue->total_cost, 2) }}</flux:table.cell>
                            <flux:table.cell>{{ number_format($issue->current_mileage, 0) }} km</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </flux:card>
    @else
        <flux:card>
            <div class="flex flex-col items-center gap-2 py-8 text-center">
                <flux:icon name="document-text" class="size-12 text-zinc-300 dark:text-zinc-600" />
                <flux:heading>No Transactions Found</flux:heading>
                <flux:text>No fuel issues recorded for {{ \Carbon\Carbon::parse($this->reportDate)->format('F j, Y') }}.</flux:text>
            </div>
        </flux:card>
    @endif
</div>
