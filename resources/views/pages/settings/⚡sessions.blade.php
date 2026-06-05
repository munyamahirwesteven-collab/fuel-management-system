<?php

use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Sessions')] class extends Component {
    public string $password = '';

    #[Computed]
    public function sessions(): array
    {
        return DB::table('sessions')
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($session) {
                $agent = $session->user_agent ?? 'Unknown';

                return (object) [
                    'id'            => $session->id,
                    'ip_address'    => $session->ip_address ?? 'Unknown',
                    'user_agent'    => $agent,
                    'device'        => $this->parseDevice($agent),
                    'browser'       => $this->parseBrowser($agent),
                    'last_activity' => $session->last_activity,
                    'is_current'    => $session->id === session()->getId(),
                ];
            })
            ->toArray();
    }

    public function revokeSession(string $sessionId): void
    {
        if ($sessionId === session()->getId()) {
            Flux::toast(variant: 'warning', text: __('You cannot revoke your current session.'));
            return;
        }

        DB::table('sessions')
            ->where('user_id', Auth::id())
            ->where('id', $sessionId)
            ->delete();

        unset($this->sessions);

        Flux::toast(variant: 'success', text: __('Session revoked.'));
    }

    public function revokeOtherSessions(): void
    {
        $validated = $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($validated['password'], Auth::user()->password)) {
            $this->addError('password', __('The password you entered is incorrect.'));
            return;
        }

        DB::table('sessions')
            ->where('user_id', Auth::id())
            ->where('id', '!=', session()->getId())
            ->delete();

        $this->password = '';
        unset($this->sessions);

        Flux::toast(variant: 'success', text: __('All other sessions have been revoked.'));
    }

    private function parseDevice(string $agent): string
    {
        if (str_contains($agent, 'Mobile') || str_contains($agent, 'Android') || str_contains($agent, 'iPhone')) {
            return 'mobile';
        }
        if (str_contains($agent, 'Tablet') || str_contains($agent, 'iPad')) {
            return 'tablet';
        }
        return 'desktop';
    }

    private function parseBrowser(string $agent): string
    {
        if (str_contains($agent, 'Edg/')) return 'Microsoft Edge';
        if (str_contains($agent, 'OPR/') || str_contains($agent, 'Opera')) return 'Opera';
        if (str_contains($agent, 'Chrome')) return 'Chrome';
        if (str_contains($agent, 'Firefox')) return 'Firefox';
        if (str_contains($agent, 'Safari')) return 'Safari';
        return 'Unknown Browser';
    }
};
?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-pages::settings.layout
        :heading="__('Browser Sessions')"
        :subheading="__('Manage and log out your active sessions on other browsers and devices.')"
    >
        <div class="mt-5 space-y-6 max-w-xl">

            {{-- Session list --}}
            <div class="space-y-3">
                @foreach ($this->sessions as $session)
                    <div class="flex items-center gap-4 rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        {{-- Device icon --}}
                        <div class="shrink-0 text-zinc-400 dark:text-zinc-500">
                            @if ($session->device === 'mobile')
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 8.25h3" />
                                </svg>
                            @elseif ($session->device === 'tablet')
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5h3m-6.75 2.25h10.5a2.25 2.25 0 002.25-2.25v-15a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 4.5v15a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3" />
                                </svg>
                            @endif
                        </div>

                        {{-- Session info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $session->browser }}
                                </span>
                                @if ($session->is_current)
                                    <flux:badge color="emerald" size="sm">{{ __('This device') }}</flux:badge>
                                @endif
                            </div>
                            <div class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $session->ip_address }}
                                &middot;
                                {{ __('Last active') }}: {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                            </div>
                        </div>

                        {{-- Revoke button --}}
                        @if (! $session->is_current)
                            <flux:button
                                variant="ghost"
                                size="sm"
                                wire:click="revokeSession('{{ $session->id }}')"
                                wire:confirm="{{ __('Revoke this session?') }}"
                                class="text-red-500 hover:text-red-700 shrink-0"
                            >
                                {{ __('Revoke') }}
                            </flux:button>
                        @endif
                    </div>
                @endforeach

                @if (empty($this->sessions))
                    <flux:text class="text-center py-4">{{ __('No active sessions found.') }}</flux:text>
                @endif
            </div>

            {{-- Revoke all other sessions --}}
            @if (count($this->sessions) > 1)
                <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4 space-y-4">
                    <div>
                        <flux:heading size="sm">{{ __('Revoke All Other Sessions') }}</flux:heading>
                        <flux:text class="text-sm mt-1">
                            {{ __('Please enter your password to confirm you wish to log out of all other browser sessions.') }}
                        </flux:text>
                    </div>

                    <flux:input
                        wire:model="password"
                        type="password"
                        :label="__('Password')"
                        :placeholder="__('Enter your password')"
                        viewable
                    />

                    <flux:button
                        variant="danger"
                        wire:click="revokeOtherSessions"
                    >
                        {{ __('Revoke Other Sessions') }}
                    </flux:button>
                </div>
            @endif

        </div>
    </x-pages::settings.layout>
</section>
