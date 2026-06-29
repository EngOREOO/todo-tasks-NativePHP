@props(['active' => 'tasks'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, user-scalable=no">
    <meta name="theme-color" content="#6366f1">
    <title>{{ $title ?? 'Daily Tasks' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh antialiased">
    <div class="mx-auto flex min-h-dvh w-full max-w-lg flex-col">
        {{-- Scrollable content --}}
        <main class="no-scrollbar flex-1 overflow-y-auto px-5 pb-28 pt-2">
            {{ $slot }}
        </main>

        {{-- Bottom tab bar (in-webview, works everywhere). On a real device you can
             swap this for the native EDGE <native:bottom-nav> component. --}}
        <nav class="pointer-events-none fixed inset-x-0 bottom-0 z-40 flex justify-center pb-[max(env(safe-area-inset-bottom),0.75rem)]">
            <div class="pointer-events-auto mx-5 flex w-full max-w-lg items-center justify-around rounded-3xl border border-[var(--color-line)] bg-[var(--color-surface)]/85 px-2 py-2 shadow-[0_8px_30px_rgba(0,0,0,0.12)] backdrop-blur-xl">
                @php
                    $tabs = [
                        ['key' => 'tasks', 'label' => 'Tasks', 'icon' => 'checklist', 'url' => route('tasks')],
                        ['key' => 'daily', 'label' => 'Daily', 'icon' => 'repeat', 'url' => route('daily')],
                        ['key' => 'about', 'label' => 'About', 'icon' => 'user', 'url' => route('about')],
                    ];
                @endphp
                @foreach ($tabs as $tab)
                    @php $isActive = $active === $tab['key']; @endphp
                    <a href="{{ $tab['url'] }}" wire:navigate
                       class="pressable flex flex-1 flex-col items-center gap-1 rounded-2xl py-2 text-[11px] font-medium {{ $isActive ? 'text-[var(--color-brand)]' : 'text-[var(--color-muted)]' }}">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $isActive ? 'bg-[var(--color-brand-soft)]' : '' }}">
                            <x-icon :name="$tab['icon']" class="h-[22px] w-[22px]" />
                        </span>
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
    @livewireScripts
</body>
</html>
