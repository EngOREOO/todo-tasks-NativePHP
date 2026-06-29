<?php

use Livewire\Attributes\Layout;
use Livewire\Component;
use Native\Mobile\Facades\Browser;
use Native\Mobile\Facades\Device;

new #[Layout('components.layouts.app', ['active' => 'about'])] class extends Component
{
    public string $linkedin = 'https://www.linkedin.com/in/codebyoreoo/';

    public function openLinkedin(): void
    {
        Device::vibrate();
        // Opens in the native in-app browser on device; no-op in plain web preview.
        Browser::inApp($this->linkedin);
    }
}; ?>

<div wire:key="about-page" class="space-y-5">
    <header class="pt-3">
        <p class="text-sm font-medium text-[var(--color-muted)]">About</p>
        <h1 class="mt-0.5 text-3xl font-semibold tracking-tight">The maker</h1>
    </header>

    {{-- Profile card --}}
    <section class="card relative overflow-hidden p-6 text-center">
        <div class="absolute -right-10 -top-12 h-40 w-40 rounded-full bg-[var(--color-brand)] opacity-10 blur-2xl"></div>

        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-[28px] bg-[var(--color-brand)] text-3xl font-semibold text-white shadow-lg">
            AH
        </div>

        <h2 class="mt-4 text-2xl font-semibold tracking-tight">Ahmed Hany</h2>
        <p class="mt-1 text-sm text-[var(--color-muted)]">Developer · NativePHP Mobile</p>

        <button wire:click="openLinkedin"
                class="pressable mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0a66c2] py-3 text-sm font-semibold text-white">
            <x-icon name="linkedin" class="h-5 w-5" />
            Connect on LinkedIn
        </button>

        <p class="mt-3 break-all text-xs text-[var(--color-muted)]">
            linkedin.com/in/codebyoreoo
        </p>
    </section>

    {{-- App meta --}}
    <section class="card divide-y divide-[var(--color-line)] overflow-hidden">
        <div class="flex items-center justify-between p-4">
            <span class="text-sm text-[var(--color-muted)]">App</span>
            <span class="text-sm font-medium">Daily Tasks</span>
        </div>
        <div class="flex items-center justify-between p-4">
            <span class="text-sm text-[var(--color-muted)]">Built with</span>
            <span class="text-sm font-medium">Laravel · Livewire · NativePHP</span>
        </div>
        <div class="flex items-center justify-between p-4">
            <span class="text-sm text-[var(--color-muted)]">Version</span>
            <span class="text-sm font-medium">{{ config('nativephp.version', '1.0.0') }}</span>
        </div>
    </section>

    <p class="flex items-center justify-center gap-1.5 pt-1 text-center text-xs text-[var(--color-muted)]">
        Made with <x-icon name="heart" class="h-3.5 w-3.5 text-rose-500" /> by Ahmed Hany
    </p>
</div>
