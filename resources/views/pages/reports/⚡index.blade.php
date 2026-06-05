<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Reports')] class extends Component {
    #[Computed]
    public function reportCards(): array
    {
        return [
            ['title' => 'Daily Consumption', 'description' => 'Fuel issues and consumption breakdown by day.', 'icon' => 'calendar-days', 'route' => 'reports.daily-consumption'],
            ['title' => 'Monthly Reports', 'description' => 'Monthly summaries with day-by-day breakdowns.', 'icon' => 'chart-bar', 'route' => 'reports.monthly'],
            ['title' => 'Vehicle Performance', 'description' => 'Fuel consumption per vehicle with efficiency metrics.', 'icon' => 'truck', 'route' => 'reports.vehicle-performance'],
            ['title' => 'Fuel Cost Analysis', 'description' => 'Purchase vs issued costs and variance analysis.', 'icon' => 'currency-dollar', 'route' => 'reports.cost-analysis'],
            ['title' => 'Stock Reports', 'description' => 'Fuel stock levels across stations with low-stock alerts.', 'icon' => 'archive-box', 'route' => 'reports.stock'],
        ];
    }
};

?>

<div>
    <flux:heading size="xl">{{ __('Reports') }}</flux:heading>
    <flux:subheading>{{ __('Select a report type to view detailed analytics.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($this->reportCards as $card)
            <flux:card>
                <a href="{{ route($card['route']) }}" wire:navigate class="flex flex-col gap-3">
                    <flux:icon name="{{ $card['icon'] }}" variant="solid" class="size-6 text-blue-600 dark:text-blue-400" />
                    <div>
                        <flux:heading>{{ $card['title'] }}</flux:heading>
                        <flux:text class="mt-1 text-sm">{{ $card['description'] }}</flux:text>
                    </div>
                </a>
            </flux:card>
        @endforeach
    </div>
</div>
