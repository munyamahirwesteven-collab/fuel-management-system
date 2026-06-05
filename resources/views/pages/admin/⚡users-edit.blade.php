<?php

use App\Models\Role;
use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit User')] #[Layout('layouts::app')] class extends Component {
    public User $user;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role_id = '';
    public string $phone = '';
    public bool $is_active = true;

    public function mount(): void
    {
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->role_id = (string) $this->user->role_id;
        $this->phone = $this->user->phone ?? '';
        $this->is_active = $this->user->is_active;
    }

    #[Computed]
    public function roles()
    {
        return Role::all();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $this->user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'phone' => $validated['phone'],
            'is_active' => $validated['is_active'],
        ]);

        if (filled($validated['password'])) {
            $this->user->password = $validated['password'];
        }

        $this->user->save();

        Flux::toast(variant: 'success', text: __('User updated successfully.'));

        $this->redirectRoute('admin.users.index', navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:heading size="xl">{{ __('Edit User') }}</flux:heading>
        <flux:subheading>{{ __('Update user information') }}</flux:subheading>
    </div>

    <flux:card class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus />
            <flux:input wire:model="email" :label="__('Email')" type="email" required />

            <flux:separator text="Password" />

            <flux:text variant="subtle" class="mb-2">{{ __('Leave blank to keep current password.') }}</flux:text>
            <flux:input wire:model="password" :label="__('New Password')" type="password" viewable />
            <flux:input wire:model="password_confirmation" :label="__('Confirm New Password')" type="password" viewable />

            <flux:separator />

            <flux:select wire:model="role_id" :label="__('Role')" placeholder="{{ __('Select a role') }}">
                @foreach ($this->roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model="phone" :label="__('Phone')" type="text" />

            <flux:switch wire:model="is_active" :label="__('Active')" />

            <div class="flex items-center gap-3">
                <flux:button variant="primary" type="submit">
                    {{ __('Save') }}
                </flux:button>
                <flux:button href="{{ route('admin.users.index') }}" wire:navigate variant="ghost">
                    {{ __('Cancel') }}
                </flux:button>
            </div>
        </form>
    </flux:card>
</div>
