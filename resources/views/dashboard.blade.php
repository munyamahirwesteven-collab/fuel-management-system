<x-layouts::app :title="__('Dashboard')">
    @php
        $vehicleCount = \App\Models\Vehicle::where('is_active', true)->count();
        $driverCount = \App\Models\Driver::where('is_active', true)->count();
        $fuelTypeCount = \App\Models\FuelType::count();
        $stationCount = \App\Models\FuelStation::where('is_active', true)->count();
        $recentRequests = \App\Models\FuelRequest::with(['vehicle', 'driver', 'fuelType'])->latest()->take(5)->get();
        $lowStock = \App\Models\FuelStock::with(['fuelType', 'fuelStation'])
            ->where('closing_stock', '<', 100)
            ->latest('stock_date')
            ->take(5)
            ->get();
    @endphp

    <flux:heading size="xl">{{ __('Dashboard') }}</flux:heading>
    <flux:subheading>{{ __('Overview of your fuel management operations') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card>
            <flux:text class="text-sm font-medium">{{ __('Vehicles') }}</flux:text>
            <flux:heading class="text-3xl">{{ $vehicleCount }}</flux:heading>
            <flux:text class="text-sm">{{ __('Active vehicles') }}</flux:text>
        </flux:card>

        <flux:card>
            <flux:text class="text-sm font-medium">{{ __('Drivers') }}</flux:text>
            <flux:heading class="text-3xl">{{ $driverCount }}</flux:heading>
            <flux:text class="text-sm">{{ __('Active drivers') }}</flux:text>
        </flux:card>

        <flux:card>
            <flux:text class="text-sm font-medium">{{ __('Fuel Types') }}</flux:text>
            <flux:heading class="text-3xl">{{ $fuelTypeCount }}</flux:heading>
            <flux:text class="text-sm">{{ __('Available fuels') }}</flux:text>
        </flux:card>

        <flux:card>
            <flux:text class="text-sm font-medium">{{ __('Stations') }}</flux:text>
            <flux:heading class="text-3xl">{{ $stationCount }}</flux:heading>
            <flux:text class="text-sm">{{ __('Fuel stations') }}</flux:text>
        </flux:card>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading>{{ __('Recent Fuel Requests') }}</flux:heading>
                    <flux:subheading>{{ __('Latest refill requests') }}</flux:subheading>
                </div>
                <flux:button variant="ghost" size="sm" :href="route('fuel-requests.index')" wire:navigate icon="arrow-right" />
            </div>

            <flux:separator class="my-4" />

            @if($recentRequests->isNotEmpty())
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>{{ __('Vehicle') }}</flux:table.column>
                        <flux:table.column>{{ __('Fuel') }}</flux:table.column>
                        <flux:table.column>{{ __('Qty') }}</flux:table.column>
                        <flux:table.column>{{ __('Status') }}</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach($recentRequests as $request)
                            <flux:table.row>
                                <flux:table.cell>{{ $request->vehicle->registration_number }}</flux:table.cell>
                                <flux:table.cell>{{ $request->fuelType->name }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($request->quantity_requested, 2) }} L</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge :color="$request->status === 'approved' ? 'emerald' : ($request->status === 'pending' ? 'amber' : 'red')">
                                        {{ ucfirst($request->status) }}
                                    </flux:badge>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            @else
                <flux:text class="py-8 text-center">{{ __('No recent requests. Fuel requests will appear here once created.') }}</flux:text>
            @endif
        </flux:card>

        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading>{{ __('Low Stock Alerts') }}</flux:heading>
                    <flux:subheading>{{ __('Stations with critically low fuel') }}</flux:subheading>
                </div>
                <flux:button variant="ghost" size="sm" :href="route('fuel-stocks.index')" wire:navigate icon="arrow-right" />
            </div>

            <flux:separator class="my-4" />

            @if($lowStock->isNotEmpty())
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>{{ __('Station') }}</flux:table.column>
                        <flux:table.column>{{ __('Fuel') }}</flux:table.column>
                        <flux:table.column>{{ __('Stock') }}</flux:table.column>
                        <flux:table.column>{{ __('Status') }}</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach($lowStock as $stock)
                            <flux:table.row>
                                <flux:table.cell>{{ $stock->fuelStation->name }}</flux:table.cell>
                                <flux:table.cell>{{ $stock->fuelType->name }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($stock->closing_stock, 2) }} L</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge color="red">{{ __('Low Stock') }}</flux:badge>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            @else
                <flux:text class="py-8 text-center">{{ __('All stock levels healthy. No low stock alerts at this time.') }}</flux:text>
            @endif
        </flux:card>
    </div>
</x-layouts::app>
