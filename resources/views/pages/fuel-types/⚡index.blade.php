<?php

use App\Models\FuelType;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Types')] class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(FuelType $fuelType): void
    {
        $fuelType->delete();

        Flux::toast(variant: 'success', text: __('Fuel type deleted.'));
    }

    public function with(): array
    {
        return [
            'fuelTypes' => FuelType::where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('slug', 'like', "%{$this->search}%");
                })
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
    <flux:heading size="xl">{{ __('Fuel Types') }}</flux:heading>
    <flux:subheading>{{ __('Manage fuel types and pricing.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('Search fuel types...')"
            class="max-w-sm"
        />
        <flux:button variant="primary" :href="route('fuel-types.create')" wire:navigate>
            {{ __('Create Fuel Type') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Slug') }}</flux:table.column>
            <flux:table.column>{{ __('Unit') }}</flux:table.column>
            <flux:table.column>{{ __('Price / Unit') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($fuelTypes as $fuelType)
                <flux:table.row>
                    <flux:table.cell class="font-medium">{{ $fuelType->name }}</flux:table.cell>
                    <flux:table.cell><code class="text-xs bg-zinc-100 dark:bg-zinc-800 px-1.5 py-0.5 rounded">{{ $fuelType->slug }}</code></flux:table.cell>
                    <flux:table.cell>{{ ucfirst($fuelType->unit) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($fuelType->price_per_unit, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :color="$fuelType->is_active ? 'emerald' : 'red'" size="sm">
                            {{ $fuelType->is_active ? __('Active') : __('Inactive') }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('fuel-types.edit', $fuelType)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $fuelType->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this fuel type?') }}"
                            variant="ghost"
                            size="sm"
                            icon="trash"
                            class="text-red-500 hover:text-red-700"
                        />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center py-8 text-zinc-500">
                        {{ __('No fuel types found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $fuelTypes->links() }}
    </div>
</div>
