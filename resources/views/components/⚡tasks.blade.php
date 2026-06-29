<?php

use App\Models\Task;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Native\Mobile\Facades\Device;
use Native\Mobile\Facades\Dialog;

new #[Layout('components.layouts.app', ['active' => 'tasks'])] class extends Component
{
    #[Validate('required|string|max:120')]
    public string $newTitle = '';

    public string $newPriority = 'medium';

    public string $filter = 'all'; // all | active | done

    #[Computed]
    public function tasks()
    {
        return Task::query()
            ->when($this->filter === 'active', fn ($q) => $q->active())
            ->when($this->filter === 'done', fn ($q) => $q->done())
            ->orderByRaw('completed_at is not null')
            ->orderByRaw("case priority when 'high' then 0 when 'medium' then 1 else 2 end")
            ->orderBy('position')
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function stats(): array
    {
        $doneToday = Task::done()->whereDate('completed_at', today())->count();
        $activeTotal = Task::active()->count();
        $denominator = $activeTotal + $doneToday;

        return [
            'active' => $activeTotal,
            'doneToday' => $doneToday,
            'percent' => $denominator > 0 ? (int) round(($doneToday / $denominator) * 100) : 0,
        ];
    }

    public function addTask(): void
    {
        $this->validate();

        Task::create([
            'title' => trim($this->newTitle),
            'priority' => $this->newPriority,
            'due_date' => today(),
            'position' => 0,
        ]);

        $this->reset('newTitle');
        $this->newPriority = 'medium';

        Device::vibrate();
        unset($this->tasks, $this->stats);
    }

    public function toggle(int $id): void
    {
        $task = Task::find($id);
        if (! $task) {
            return;
        }

        $task->toggle();
        Device::vibrate();

        if ($task->is_done) {
            Dialog::toast('Nice work — task completed! ✅');
        }

        unset($this->tasks, $this->stats);
    }

    public function deleteTask(int $id): void
    {
        Task::whereKey($id)->delete();
        Device::vibrate();
        unset($this->tasks, $this->stats);
    }

    public function clearCompleted(): void
    {
        Task::done()->delete();
        Dialog::toast('Cleared completed tasks');
        unset($this->tasks, $this->stats);
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }
}; ?>

<div wire:key="tasks-page" class="space-y-5">

    {{-- Greeting header --}}
    <header class="flex items-start justify-between pt-3">
        <div>
            <p class="text-sm font-medium text-[var(--color-muted)]">{{ now()->format('l, M j') }}</p>
            <h1 class="mt-0.5 text-3xl font-semibold tracking-tight">
                {{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}
            </h1>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--color-brand-soft)] text-[var(--color-brand)]">
            <x-icon name="sparkles" class="h-6 w-6" />
        </div>
    </header>

    {{-- Progress card --}}
    @php $stats = $this->stats; @endphp
    <section class="card relative overflow-hidden p-5">
        <div class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-[var(--color-brand)] opacity-10 blur-2xl"></div>
        <div class="flex items-center gap-5">
            {{-- Ring --}}
            <div class="relative h-20 w-20 shrink-0">
                <svg class="h-20 w-20 -rotate-90" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="var(--color-line)" stroke-width="3.4" />
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="var(--color-brand)" stroke-width="3.4"
                            stroke-linecap="round"
                            stroke-dasharray="100"
                            stroke-dashoffset="{{ 100 - $stats['percent'] }}"
                            style="transition: stroke-dashoffset .5s cubic-bezier(.2,.8,.2,1)" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-lg font-semibold leading-none">{{ $stats['percent'] }}%</span>
                </div>
            </div>
            <div class="flex-1">
                <p class="text-base font-semibold">Today's progress</p>
                <p class="mt-1 text-sm text-[var(--color-muted)]">
                    {{ $stats['doneToday'] }} done · {{ $stats['active'] }} remaining
                </p>
                @if ($stats['percent'] >= 100 && $stats['doneToday'] > 0)
                    <p class="mt-2 text-sm font-medium text-[var(--color-brand)]">All caught up — amazing! 🎉</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Quick add --}}
    <form wire:submit="addTask" class="card flex items-center gap-2 p-2 pl-4">
        <button type="button"
                wire:click="$set('newPriority', '{{ ['low' => 'medium', 'medium' => 'high', 'high' => 'low'][$newPriority] }}')"
                class="pressable flex h-7 w-7 items-center justify-center"
                title="Priority: {{ $newPriority }}">
            <span class="h-3.5 w-3.5 rounded-full {{ ['low' => 'bg-emerald-400', 'medium' => 'bg-amber-400', 'high' => 'bg-rose-500'][$newPriority] }}"></span>
        </button>
        <input type="text" wire:model="newTitle"
               placeholder="Add a task…"
               class="flex-1 bg-transparent py-2.5 text-base outline-none placeholder:text-[var(--color-muted)]"
               autocomplete="off" />
        <button type="submit"
                class="pressable flex h-10 w-10 items-center justify-center rounded-xl bg-[var(--color-brand)] text-white disabled:opacity-40"
                @disabled(trim($newTitle) === '')>
            <x-icon name="plus" class="h-5 w-5" />
        </button>
    </form>
    @error('newTitle') <p class="px-1 text-xs text-rose-500">{{ $message }}</p> @enderror

    {{-- Filter segmented control --}}
    <div class="flex items-center justify-between">
        <div class="inline-flex rounded-xl bg-[var(--color-surface)] p-1 ring-1 ring-[var(--color-line)]">
            @foreach (['all' => 'All', 'active' => 'Active', 'done' => 'Done'] as $key => $label)
                <button wire:click="setFilter('{{ $key }}')"
                        class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ $filter === $key ? 'bg-[var(--color-brand)] text-white shadow-sm' : 'text-[var(--color-muted)]' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        @if (\App\Models\Task::done()->exists())
            <button wire:click="clearCompleted"
                    wire:confirm="Delete all completed tasks?"
                    class="pressable text-sm font-medium text-[var(--color-muted)]">Clear done</button>
        @endif
    </div>

    {{-- Task list --}}
    <div class="space-y-2.5">
        @forelse ($this->tasks as $task)
            <div wire:key="task-{{ $task->id }}"
                 x-data="swipeRow(() => $wire.deleteTask({{ $task->id }}))"
                 class="relative overflow-hidden rounded-2xl">
                {{-- delete backdrop (only visible while swiping) --}}
                <div class="absolute inset-y-0 right-0 flex w-full items-center justify-end rounded-2xl bg-rose-500 pr-5 text-white"
                     :style="`opacity:${x < -4 ? 1 : 0}`" style="transition:opacity .15s">
                    <x-icon name="trash" class="h-5 w-5" />
                </div>
                {{-- row --}}
                <div x-ref="card"
                     @touchstart="start($event)" @touchmove="move($event)" @touchend="end()"
                     :style="`transform: translateX(${x}px)`"
                     class="card animate-pop flex items-center gap-3 p-3.5"
                     style="transition: transform .18s ease">
                    <button wire:click="toggle({{ $task->id }})"
                            class="pressable flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 {{ $task->is_done ? 'border-[var(--color-brand)] bg-[var(--color-brand)] text-white' : 'border-[var(--color-line)]' }}">
                        @if ($task->is_done)
                            <x-icon name="check" class="h-4 w-4" />
                        @endif
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[15px] font-medium {{ $task->is_done ? 'text-[var(--color-muted)] line-through' : '' }}">
                            {{ $task->title }}
                        </p>
                        @if ($task->notes || $task->due_date)
                            <div class="mt-0.5 flex items-center gap-2 text-xs text-[var(--color-muted)]">
                                @if ($task->due_date)
                                    <span class="inline-flex items-center gap-1">
                                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                                        {{ $task->due_date->isToday() ? 'Today' : $task->due_date->format('M j') }}
                                    </span>
                                @endif
                                @if ($task->notes)
                                    <span class="truncate">{{ $task->notes }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ ['low' => 'bg-emerald-400', 'medium' => 'bg-amber-400', 'high' => 'bg-rose-500'][$task->priority] ?? 'bg-amber-400' }}"></span>
                </div>
            </div>
        @empty
            <div class="card flex flex-col items-center gap-2 px-6 py-12 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--color-brand-soft)] text-[var(--color-brand)]">
                    <x-icon name="checklist" class="h-7 w-7" />
                </div>
                <p class="mt-1 text-base font-semibold">
                    {{ $filter === 'done' ? 'Nothing completed yet' : 'All clear!' }}
                </p>
                <p class="text-sm text-[var(--color-muted)]">
                    {{ $filter === 'done' ? 'Completed tasks will appear here.' : 'Add your first task above to get started.' }}
                </p>
            </div>
        @endforelse
    </div>
</div>
