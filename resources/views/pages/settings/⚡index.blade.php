<?php

use App\Models\Setting;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Settings')] #[Layout('layouts::app')] class extends Component {
    public ?int $editingId = null;

    public string $editingValue = '';

    public function startEdit(int $settingId): void
    {
        $setting = Setting::findOrFail($settingId);
        $this->editingId = $setting->id;
        $this->editingValue = $setting->value;
    }

    public function saveSetting(): void
    {
        $this->validate(['editingValue' => 'required|string']);

        Setting::where('id', $this->editingId)->update(['value' => $this->editingValue]);

        $this->editingId = null;
        $this->editingValue = '';

        Flux::toast(variant: 'success', text: __('Setting updated.'));
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->editingValue = '';
    }

    #[Computed]
    public function settings()
    {
        return Setting::orderBy('group')->orderBy('key')->get();
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:heading size="xl">{{ __('Settings') }}</flux:heading>
        <flux:subheading>{{ __('Manage application settings') }}</flux:subheading>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Key') }}</flux:table.column>
            <flux:table.column>{{ __('Value') }}</flux:table.column>
            <flux:table.column>{{ __('Group') }}</flux:table.column>
            <flux:table.column>{{ __('Actions') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->settings as $setting)
                <flux:table.row wire:key="{{ $setting->id }}">
                    <flux:table.cell class="font-medium">{{ $setting->key }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($editingId === $setting->id)
                            <flux:input wire:model="editingValue" type="text" class="w-full" />
                        @else
                            {{ $setting->value ?? '-' }}
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm">{{ $setting->group }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        @if ($editingId === $setting->id)
                            <div class="flex items-center gap-2">
                                <flux:button wire:click="saveSetting" variant="primary" size="sm" icon="check" />
                                <flux:button wire:click="cancelEdit" variant="ghost" size="sm" icon="x-mark" />
                            </div>
                        @else
                            <flux:button wire:click="startEdit({{ $setting->id }})" variant="ghost" size="sm" icon="pencil" />
                        @endif
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4" class="text-center py-8">{{ __('No settings found.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
