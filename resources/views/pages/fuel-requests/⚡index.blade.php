<?php

use App\Models\FuelRequest;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Fuel Requests')] class extends Component {
    use WithPagination;

    #[Url(as: 'status')]
    public string $statusFilter = 'all';

    #[Url(as: 'q')]
    public string $search = '';

    public function approve(int $id): void
    {
        $request = FuelRequest::findOrFail($id);

        if ($request->status !== 'pending') {
            Flux::toast(variant: 'warning', text: __('Only pending requests can be approved.'));

            return;
        }

        $request->update([
            'status' => 'approved',
            'quantity_approved' => $request->quantity_requested,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Flux::toast(variant: 'success', text: __('Fuel request approved.'));
    }

    public function reject(int $id): void
    {
        $request = FuelRequest::findOrFail($id);

        if ($request->status !== 'pending') {
            Flux::toast(variant: 'warning', text: __('Only pending requests can be rejected.'));

            return;
        }

        $request->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Flux::toast(variant: 'success', text: __('Fuel request rejected.'));
    }

    public function issue(int $id): void
    {
        $request = FuelRequest::findOrFail($id);

        if ($request->status !== 'approved') {
            Flux::toast(variant: 'warning', text: __('Only approved requests can be issued.'));

            return;
        }

        $this->redirectRoute('fuel-issues.create', [
            'fuel_request_id' => $request->id,
        ], navigate: true);
    }

    #[Computed]
    public function fuelRequests()
    {
        return FuelRequest::query()
            ->when($this->statusFilter !== 'all', fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, fn($q) => $q->where(function ($query) {
                $query->whereHas('vehicle', fn($q) => $q->where('registration_number', 'like', "%{$this->search}%"))
                    ->orWhereHas('driver', fn($q) => $q->where('name', 'like', "%{$this->search}%"));
            }))
            ->latest()
            ->paginate(10);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }
}; ?>

<div>
    <flux:heading size="xl" level="1">{{ __('Fuel Requests') }}</flux:heading>
    <flux:subheading>{{ __('Manage fuel refill requests') }}</flux:subheading>

    <div class="mt-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <flux:radio.group wire:model.live="statusFilter" variant="segmented">
                @foreach (['all' => __('All'), 'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected'), 'issued' => __('Issued')] as $value => $label)
                    <flux:radio :value="$value">{{ $label }}</flux:radio>
                @endforeach
            </flux:radio.group>
        </div>

        <div class="flex items-center gap-4">
            <flux:input wire:model.live.debounce="search" placeholder="{{ __('Search vehicle or driver...') }}" icon="magnifying-glass" class="max-w-xs" />

            <flux:button variant="primary" :href="route('fuel-requests.create')" wire:navigate>
                {{ __('New Request') }}
            </flux:button>
        </div>
    </div>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>{{ __('Vehicle') }}</flux:table.column>
            <flux:table.column>{{ __('Driver') }}</flux:table.column>
            <flux:table.column>{{ __('Fuel Type') }}</flux:table.column>
            <flux:table.column>{{ __('Qty Requested') }}</flux:table.column>
            <flux:table.column>{{ __('Qty Approved') }}</flux:table.column>
            <flux:table.column>{{ __('Purpose') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Requested By') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column>{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->fuelRequests as $fuelRequest)
                <flux:table.row wire:key="{{ $fuelRequest->id }}">
                    <flux:table.cell>{{ $fuelRequest->vehicle?->registration_number }}</flux:table.cell>
                    <flux:table.cell>{{ $fuelRequest->driver?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $fuelRequest->fuelType?->name }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($fuelRequest->quantity_requested, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ $fuelRequest->quantity_approved ? number_format($fuelRequest->quantity_approved, 2) : '-' }}</flux:table.cell>
                    <flux:table.cell class="max-w-[200px] truncate">{{ $fuelRequest->purpose }}</flux:table.cell>
                    <flux:table.cell>
                        @php
                            $colors = [
                                'pending' => 'amber',
                                'approved' => 'emerald',
                                'rejected' => 'red',
                                'issued' => 'blue',
                            ];
                        @endphp
                        <flux:badge :color="$colors[$fuelRequest->status] ?? 'amber'" size="sm" inset="top bottom">
                            {{ ucfirst($fuelRequest->status) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $fuelRequest->requestedBy?->name }}</flux:table.cell>
                    <flux:table.cell>{{ $fuelRequest->created_at->format('Y-m-d') }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-1">
                            @if ($fuelRequest->status === 'pending')
                                <flux:button size="sm" variant="success" wire:click="approve({{ $fuelRequest->id }})" icon="check" class="!p-1.5" />
                                <flux:button size="sm" variant="danger" wire:click="reject({{ $fuelRequest->id }})" icon="x-mark" class="!p-1.5" />
                                <flux:button size="sm" variant="filled" :href="route('fuel-requests.edit', $fuelRequest->id)" wire:navigate icon="pencil" class="!p-1.5" />
                            @endif
                            @if ($fuelRequest->status === 'approved')
                                <flux:button size="sm" variant="primary" wire:click="issue({{ $fuelRequest->id }})">
                                    {{ __('Issue') }}
                                </flux:button>
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="10" class="text-center">{{ __('No fuel requests found.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->fuelRequests->links(data: ['scrollTo' => false]) }}
    </div>
</div>
