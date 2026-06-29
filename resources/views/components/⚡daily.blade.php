<?php

use App\Models\DailyTask;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Native\Mobile\Facades\Device;
use Native\Mobile\Facades\Dialog;

new #[Layout('components.layouts.app', ['active' => 'daily'])] class extends Component
{
    #[Validate('required|string|max:80')]
    public string $newTitle = '';

    public string $newIcon = 'check';

    public string $newColor = 'indigo';

    public bool $showAdd = false;

    public array $iconChoices = ['check', 'water_drop', 'fitness_center', 'menu_book', 'self_improvement', 'clock'];

    public array $colorChoices = ['indigo', 'sky', 'rose', 'amber', 'emerald'];

    #[Computed]
    public function routines()
    {
        return DailyTask::orderBy('position')->orderBy('id')->get();
    }

    #[Computed]
    public function summary(): array
    {
        $all = $this->routines;
        $done = $all->filter(fn ($r) => $r->done_today)->count();
        $bestStreak = (int) ($all->max('streak') ?? 0);

        return [
            'done' => $done,
            'total' => $all->count(),
            'bestStreak' => $bestStreak,
        ];
    }

    public function toggle(int $id): void
    {
        $routine = DailyTask::find($id);
        if (! $routine) {
            return;
        }

        $routine->toggleToday();
        Device::vibrate();

        if ($routine->done_today) {
            $msg = $routine->streak > 1
                ? "🔥 {$routine->streak} day streak — keep it going!"
                : 'Done for today! 💪';
            Dialog::toast($msg);
        }

        unset($this->routines, $this->summary);
    }

    public function addRoutine(): void
    {
        $this->validate();

        DailyTask::create([
            'title' => trim($this->newTitle),
            'icon' => $this->newIcon,
            'color' => $this->newColor,
            'position' => (int) (DailyTask::max('position') ?? 0) + 1,
        ]);

        $this->reset('newTitle', 'showAdd');
        $this->newIcon = 'check';
        $this->newColor = 'indigo';

        Device::vibrate();
        unset($this->routines, $this->summary);
    }

    public function deleteRoutine(int $id): void
    {
        DailyTask::whereKey($id)->delete();
        Device::vibrate();
        unset($this->routines, $this->summary);
    }
}; ?>

<div wire:key="daily-page" class="space-y-5">

    {{-- Header --}}
    <header class="flex items-start justify-between pt-3">
        <div>
            <p class="text-sm font-medium text-[var(--color-muted)]">Daily routine</p>
            <h1 class="mt-0.5 text-3xl font-semibold tracking-tight">Habits</h1>
        </div>
        <button wire:click="$toggle('showAdd')"
                class="pressable flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--color-brand)] text-white">
            <x-icon :name="$showAdd ? 'x' : 'plus'" class="h-6 w-6" />
        </button>
    </header>

    {{-- Summary --}}
    @php $summary = $this->summary; @endphp
    <section class="grid grid-cols-2 gap-3">
        <div class="card flex flex-col gap-1 p-4">
            <span class="text-sm text-[var(--color-muted)]">Completed today</span>
            <span class="text-2xl font-semibold">{{ $summary['done'] }}<span class="text-base text-[var(--color-muted)]">/{{ $summary['total'] }}</span></span>
        </div>
        <div class="card flex flex-col gap-1 p-4">
            <span class="text-sm text-[var(--color-muted)]">Best streak</span>
            <span class="inline-flex items-center gap-1.5 text-2xl font-semibold">
                <x-icon name="flame" class="h-6 w-6 text-orange-500" /> {{ $summary['bestStreak'] }}
            </span>
        </div>
    </section>

    {{-- Add form --}}
    @if ($showAdd)
        <form wire:submit="addRoutine" class="card animate-pop space-y-4 p-4">
            <input type="text" wire:model="newTitle" placeholder="New habit name…"
                   class="w-full bg-transparent text-base outline-none placeholder:text-[var(--color-muted)]"
                   autocomplete="off" autofocus />
            @error('newTitle') <p class="text-xs text-rose-500">{{ $message }}</p> @enderror

            <div>
                <p class="mb-2 text-xs font-medium text-[var(--color-muted)]">Icon</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($iconChoices as $icon)
                        <button type="button" wire:click="$set('newIcon', '{{ $icon }}')"
                                class="pressable flex h-11 w-11 items-center justify-center rounded-xl ring-1 {{ $newIcon === $icon ? 'bg-[var(--color-brand-soft)] text-[var(--color-brand)] ring-[var(--color-brand)]' : 'text-[var(--color-muted)] ring-[var(--color-line)]' }}">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="mb-2 text-xs font-medium text-[var(--color-muted)]">Color</p>
                <div class="flex gap-2.5">
                    @php $swatch = ['indigo' => 'bg-indigo-500', 'sky' => 'bg-sky-500', 'rose' => 'bg-rose-500', 'amber' => 'bg-amber-500', 'emerald' => 'bg-emerald-500']; @endphp
                    @foreach ($colorChoices as $color)
                        <button type="button" wire:click="$set('newColor', '{{ $color }}')"
                                class="pressable h-9 w-9 rounded-full {{ $swatch[$color] }} {{ $newColor === $color ? 'ring-2 ring-offset-2 ring-offset-[var(--color-surface)] ring-[var(--color-ink)]' : '' }}"></button>
                    @endforeach
                </div>
            </div>

            <button type="submit"
                    class="pressable w-full rounded-xl bg-[var(--color-brand)] py-3 text-center text-sm font-semibold text-white disabled:opacity-40"
                    @disabled(trim($newTitle) === '')>
                Add habit
            </button>
        </form>
    @endif

    {{-- Routine list --}}
    <div class="space-y-2.5">
        @php
            $accent = [
                'indigo' => ['bg' => 'bg-indigo-500/10', 'text' => 'text-indigo-500', 'fill' => 'bg-indigo-500'],
                'sky' => ['bg' => 'bg-sky-500/10', 'text' => 'text-sky-500', 'fill' => 'bg-sky-500'],
                'rose' => ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-500', 'fill' => 'bg-rose-500'],
                'amber' => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-600', 'fill' => 'bg-amber-500'],
                'emerald' => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-600', 'fill' => 'bg-emerald-500'],
            ];
        @endphp
        @forelse ($this->routines as $routine)
            @php $a = $accent[$routine->color] ?? $accent['indigo']; @endphp
            <div wire:key="routine-{{ $routine->id }}"
                 x-data="swipeRow(() => $wire.deleteRoutine({{ $routine->id }}))"
                 class="relative overflow-hidden rounded-2xl">
                <div class="absolute inset-y-0 right-0 flex w-full items-center justify-end rounded-2xl bg-rose-500 pr-5 text-white"
                     :style="`opacity:${x < -4 ? 1 : 0}`" style="transition:opacity .15s">
                    <x-icon name="trash" class="h-5 w-5" />
                </div>
                <div x-ref="card"
                     @touchstart="start($event)" @touchmove="move($event)" @touchend="end()"
                     :style="`transform: translateX(${x}px)`"
                     class="card animate-pop flex items-center gap-3.5 p-3.5"
                     style="transition: transform .18s ease">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $a['bg'] }} {{ $a['text'] }}">
                        <x-icon :name="$routine->icon" class="h-6 w-6" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[15px] font-medium {{ $routine->done_today ? 'text-[var(--color-muted)]' : '' }}">
                            {{ $routine->title }}
                        </p>
                        <div class="mt-0.5 flex items-center gap-2 text-xs text-[var(--color-muted)]">
                            @if ($routine->scheduled_time)
                                <span class="inline-flex items-center gap-1">
                                    <x-icon name="clock" class="h-3.5 w-3.5" />
                                    {{ \Illuminate\Support\Carbon::parse($routine->scheduled_time)->format('g:i A') }}
                                </span>
                            @endif
                            @if ($routine->streak > 0)
                                <span class="inline-flex items-center gap-1 font-medium text-orange-500">
                                    <x-icon name="flame" class="h-3.5 w-3.5" /> {{ $routine->streak }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <button wire:click="toggle({{ $routine->id }})"
                            class="pressable flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 {{ $routine->done_today ? $a['fill'].' border-transparent text-white' : 'border-[var(--color-line)] text-transparent' }}">
                        <x-icon name="check" class="h-5 w-5" />
                    </button>
                </div>
            </div>
        @empty
            <div class="card flex flex-col items-center gap-2 px-6 py-12 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--color-brand-soft)] text-[var(--color-brand)]">
                    <x-icon name="repeat" class="h-7 w-7" />
                </div>
                <p class="mt-1 text-base font-semibold">No habits yet</p>
                <p class="text-sm text-[var(--color-muted)]">Tap + to build a daily routine.</p>
            </div>
        @endforelse
    </div>
</div>
