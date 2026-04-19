<?php

use App\Models\Person;
use App\Services\UnbirthdayCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public bool $reordering = false;

    /** @return \Illuminate\Database\Eloquent\Collection<int, Person> */
    #[Computed]
    public function people(): \Illuminate\Database\Eloquent\Collection
    {
        return Person::query()->orderBy('sort_order')->orderBy('id')->get();
    }

    public function toggleReorder(): void
    {
        $this->reordering = ! $this->reordering;
    }

    public function reorder(int $sourceId, int $targetId): void
    {
        $orderedIds = Person::query()->orderBy('sort_order')->orderBy('id')->pluck('id')->toArray();

        $sourceIdx = array_search($sourceId, $orderedIds);
        $targetIdx = array_search($targetId, $orderedIds);

        if ($sourceIdx === false || $targetIdx === false || $sourceIdx === $targetIdx) {
            return;
        }

        array_splice($orderedIds, $sourceIdx, 1);
        $newTargetIdx = array_search($targetId, $orderedIds);
        array_splice($orderedIds, $newTargetIdx, 0, [$sourceId]);

        foreach ($orderedIds as $order => $id) {
            Person::where('id', $id)->update(['sort_order' => $order]);
        }
    }

    public function getUnbirthdays(Person $person): int
    {
        return app(UnbirthdayCalculator::class)->calculate($person->birth_date);
    }
};
?>


<div class="flex flex-col pb-4"
     x-data="{
         dragging: null,
         startTouch(event, id) {
             this.dragging = id;
         },
         endTouch(event) {
             if (this.dragging === null) return;
             const touch = event.changedTouches[0];
             const draggedEl = document.querySelector('[data-person-id=\'' + this.dragging + '\']');
             if (draggedEl) draggedEl.style.visibility = 'hidden';
             const el = document.elementFromPoint(touch.clientX, touch.clientY);
             const targetCard = el ? el.closest('[data-person-id]') : null;
             if (draggedEl) draggedEl.style.visibility = '';
             if (targetCard) {
                 const targetId = parseInt(targetCard.getAttribute('data-person-id'));
                 if (targetId !== this.dragging) {
                     $wire.reorder(this.dragging, targetId);
                 }
             }
             this.dragging = null;
         }
     }">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-1">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" wire:navigate
               class="w-10 h-10 rounded-[14px] flex items-center justify-center"
               style="background: var(--button-ghost);">
                <svg class="w-5 h-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
        </div>
        <div class="flex gap-2">
            <button wire:click="toggleReorder"
                    class="w-10 h-10 rounded-[14px] flex items-center justify-center transition-colors"
                    style="{{ $reordering ? 'background: var(--color-tea); color: #fff;' : 'background: var(--button-ghost); color: var(--color-ink);' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h10M4 12h16M4 17h7"/><path d="m17 14 4 3-4 3"/></svg>
            </button>
            <a href="{{ route('person.create') }}" wire:navigate
               class="w-10 h-10 rounded-[14px] flex items-center justify-center"
               style="background: var(--button-ghost);">
                <svg class="w-5 h-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </a>
        </div>
    </div>

    {{-- Title --}}
    <div class="px-5 pt-1 pb-3">
        <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint">{{ $this->people->count() }} {{ __('persone') }} @if($reordering) · {{ __('modalità riordino') }} @endif</div>
        <h1 class="font-display font-medium text-[38px] leading-[1.02] tracking-[-0.02em] mt-0.5 text-ink" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
            Le <em class="italic text-tea not-italic" style="font-style: italic;">persone</em><br>che conti
        </h1>
    </div>

    @if($this->people->isEmpty())
        <div class="text-center py-16 px-8">
            <div class="text-5xl mb-4">🫖</div>
            <p class="font-display italic text-xl text-ink-soft">{{ __('Nessuna persona ancora') }}</p>
            <a href="{{ route('person.create') }}" wire:navigate
               class="inline-block mt-6 px-6 py-3 rounded-2xl font-display italic text-lg text-white"
               style="background: var(--color-tea); box-shadow: 0 10px 24px rgba(209,90,58,.35);">
                {{ __('Aggiungi') }} →
            </a>
        </div>
    @else
        <div class="flex flex-col gap-3 px-4">
            @foreach($this->people as $person)
                <div wire:key="person-{{ $person->id }}"
                     data-person-id="{{ $person->id }}"
                     :class="dragging === {{ $person->id }} ? 'opacity-50 scale-[1.02] rotate-[-0.5deg]' : ''"
                     class="relative rounded-3xl px-4 py-4 grid gap-3 transition-all"
                     style="background: {{ $person->color->cardBg() }}; grid-template-columns: 56px 1fr auto;">

                    {{-- Avatar --}}
                    <div class="w-14 h-14 rounded-[20px] flex items-center justify-center text-3xl"
                         style="background: {{ $person->color->avatarBg() }}; color: #fff; box-shadow: inset 0 -4px 0 rgba(0,0,0,.08);">
                        {{ $person->emoji }}
                    </div>

                    {{-- Info --}}
                    <a href="{{ route('person.show', $person) }}" wire:navigate class="min-w-0">
                        <div class="font-display font-medium text-[22px] leading-none tracking-[-0.01em] text-ink flex items-center gap-2">
                            {{ $person->name }}
                            @if($person->is_me)
                                <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-black/10 tracking-[.1em]">TU</span>
                            @endif
                        </div>
                        <div class="font-mono text-[10px] text-black/50 uppercase tracking-[.08em] mt-1">
                            {{ $person->birth_date->translatedFormat('j M Y') }}
                        </div>
                    </a>

                    {{-- Number + drag handle --}}
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('person.show', $person) }}" wire:navigate class="text-right">
                            <div class="font-display font-medium text-[28px] leading-none text-ink" style="font-variation-settings: 'opsz' 60; font-feature-settings: 'tnum' 1;">
                                {{ number_format($this->getUnbirthdays($person), 0, ',', '.') }}
                            </div>
                            <div class="text-[10px] text-black/50 text-right mt-0.5">non-compleanni</div>
                        </a>
                        @if($reordering)
                            <div class="cursor-grab opacity-50 pl-1"
                                 style="color: rgba(0,0,0,.55); touch-action: none;"
                                 @touchstart.prevent="startTouch($event, {{ $person->id }})"
                                 @touchend="endTouch($event)">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.4"/><circle cx="15" cy="6" r="1.4"/><circle cx="9" cy="12" r="1.4"/><circle cx="15" cy="12" r="1.4"/><circle cx="9" cy="18" r="1.4"/><circle cx="15" cy="18" r="1.4"/></svg>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
