<div class="pt-4 first:pt-0">
    <p class="mb-1.5 px-2.5 text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
        {{ __($groupName) }}
    </p>
    <div class="space-y-0.5">
        @foreach ($links as $link)
            @php $isActive = request()->routeIs($link['route']); @endphp
            <a
                href="{{ route(str_replace('.*', '.index', $link['route'])) }}"
                wire:navigate
                @class([
                    'flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm font-medium transition-colors',
                    'bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-white' => $isActive,
                    'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' => !$isActive,
                ])
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 shrink-0 text-zinc-400 dark:text-zinc-500">
                    <path d="{{ $link['icon'] }}" />
                </svg>
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</div>
