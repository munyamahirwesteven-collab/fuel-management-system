<?php

use App\Models\Role;
use App\Models\User;
use Flux\Flux;
use Illuminate\Auth\Events\Registered;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Create User')] #[Layout('layouts::app')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role_id = '';
    public string $phone = '';
    public bool $is_active = true;

    #[Computed]
    public function roles()
    {
        return Role::all();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $validated['role_id'],
            'phone' => $validated['phone'],
            'is_active' => $validated['is_active'],
        ]);

        Flux::toast(variant: 'success', text: __('User created successfully.'));

        $this->redirectRoute('admin.users.index', navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:heading size="xl">{{ __('Create User') }}</flux:heading>
        <flux:subheading>{{ __('Add a new user to the system') }}</flux:subheading>
    </div>

    <flux:card class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus />
            <flux:input wire:model="email" :label="__('Email')" type="email" required />
            <flux:input wire:model="password" :label="__('Password')" type="password" required viewable />
            <flux:input wire:model="password_confirmation" :label="__('Confirm Password')" type="password" required viewable />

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
