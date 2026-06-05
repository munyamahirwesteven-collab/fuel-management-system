<?php

use App\Models\Driver;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

new #[Title('Drivers')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(Driver $driver): void
    {
        $driver->delete();

        Flux::toast(variant: 'success', text: __('Driver deleted.'));
    }

    public function with(): array
    {
        return [
            'drivers' => Driver::query()
                ->when($this->search, fn($q) => $q->where(function($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('license_number', 'like', "%{$this->search}%")
                      ->orWhere('phone', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
                }))
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div>
    <flux:heading size="xl">{{ __('Drivers') }}</flux:heading>
    <flux:subheading>{{ __('Manage driver records.') }}</flux:subheading>

    <flux:separator class="my-6" />

    <div class="flex items-center justify-between mb-6">
        <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Search by name, license, phone...')" class="max-w-sm" />
        <flux:button variant="primary" :href="route('drivers.create')" wire:navigate>
            {{ __('Add Driver') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('License #') }}</flux:table.column>
            <flux:table.column>{{ __('Phone') }}</flux:table.column>
            <flux:table.column>{{ __('Email') }}</flux:table.column>
            <flux:table.column>{{ __('License Expiry') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column class="w-32">{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($drivers as $driver)
                <flux:table.row wire:key="{{ $driver->id }}">
                    <flux:table.cell class="font-medium">{{ $driver->name }}</flux:table.cell>
                    <flux:table.cell>{{ $driver->license_number }}</flux:table.cell>
                    <flux:table.cell>{{ $driver->phone }}</flux:table.cell>
                    <flux:table.cell>{{ $driver->email ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $driver->license_expiry?->format('Y-m-d') ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge
                            :color="$driver->status === 'available' ? 'emerald' : ($driver->status === 'assigned' ? 'blue' : ($driver->status === 'on_leave' ? 'amber' : 'red'))"
                            size="sm"
                        >
                            {{ str_replace('_', ' ', ucfirst($driver->status)) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="flex items-center gap-1">
                        <flux:button
                            :href="route('drivers.edit', $driver)"
                            wire:navigate
                            variant="ghost"
                            size="sm"
                            icon="pencil"
                        />
                        <flux:button
                            wire:click="delete({{ $driver->id }})"
                            wire:confirm="{{ __('Are you sure you want to delete this driver?') }}"
                            variant="ghost"
                            size="sm"
                            icon="trash"
                            class="text-red-500 hover:text-red-700"
                        />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center py-8 text-zinc-500">
                        {{ __('No drivers found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-6">
        {{ $drivers->links() }}
    </div>
</div>
