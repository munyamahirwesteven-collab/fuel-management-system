<?php

use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Users')] #[Layout('layouts::app')] class extends Component {
    use WithPagination;

    public string $search = '';

    public bool $showDeleteModal = false;

    public ?int $deletingUserId = null;

    protected function queryString(): array
    {
        return [
            'search' => ['except' => ''],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->with('role')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function confirmDelete(int $userId): void
    {
        $this->deletingUserId = $userId;
        $this->showDeleteModal = true;
    }

    public function deleteUser(): void
    {
        $user = User::findOrFail($this->deletingUserId);
        $user->delete();

        $this->deletingUserId = null;
        $this->showDeleteModal = false;

        Flux::toast(variant: 'success', text: __('User deleted.'));
    }

    public function closeDeleteModal(): void
    {
        $this->deletingUserId = null;
        $this->showDeleteModal = false;
    }
}; ?>

<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <flux:heading size="xl">{{ __('Users') }}</flux:heading>
            <flux:subheading>{{ __('Manage system users') }}</flux:subheading>
        </div>
        <flux:button href="{{ route('admin.users.create') }}" wire:navigate variant="primary" icon="plus">
            {{ __('Create User') }}
        </flux:button>
    </div>

    <flux:input wire:model.live="search" placeholder="{{ __('Search by name or email...') }}" icon="magnifying-glass" class="mb-4 max-w-sm" />

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Email') }}</flux:table.column>
            <flux:table.column>{{ __('Role') }}</flux:table.column>
            <flux:table.column>{{ __('Phone') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->users as $user)
                <flux:table.row wire:key="{{ $user->id }}">
                    <flux:table.cell>{{ $user->name }}</flux:table.cell>
                    <flux:table.cell>{{ $user->email }}</flux:table.cell>
                    <flux:table.cell>{{ $user->role?->name ?? '-' }}</flux:table.cell>
                    <flux:table.cell>{{ $user->phone ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge variant="{{ $user->is_active ? 'success' : 'danger' }}" size="sm">
                            {{ $user->is_active ? __('Active') : __('Inactive') }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="flex items-center gap-2">
                        <flux:button href="{{ route('admin.users.edit', $user) }}" wire:navigate variant="ghost" size="sm" icon="pencil" />
                        <flux:button wire:click="confirmDelete({{ $user->id }})" variant="ghost" size="sm" icon="trash" class="text-red-500 hover:text-red-600" />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center py-8">{{ __('No users found.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->users->links() }}
    </div>

    <flux:modal name="delete-user" wire:model="showDeleteModal" class="max-w-md">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete User') }}</flux:heading>
                <flux:text>{{ __('Are you sure you want to delete this user? This action cannot be undone.') }}</flux:text>
            </div>
            <div class="flex gap-3 justify-end">
                <flux:button wire:click="closeDeleteModal" variant="outline">{{ __('Cancel') }}</flux:button>
                <flux:button wire:click="deleteUser" variant="danger">{{ __('Delete') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
