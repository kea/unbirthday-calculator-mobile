<?php

use App\Models\Person;
use App\Services\UnbirthdayCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $filterType = 'all';

    /** @return \Illuminate\Support\Collection<int, array{number: int, date: \Carbon\CarbonInterface, type: string, person: \App\Models\Person}> */
    #[Computed]
    public function allMilestones(): \Illuminate\Support\Collection
    {
        $people = Person::query()->orderBy('sort_order')->orderBy('id')->get();

        $milestones = app(UnbirthdayCalculator::class)->getAllNextInteresting($people, 5);

        if ($this->filterType !== 'all') {
            $milestones = $milestones->filter(fn ($m) => $m['type'] === $this->filterType)->values();
        }

        return $milestones->take(20);
    }

    #[Computed]
    public function nearest(): ?array
    {
        return $this->allMilestones->first();
    }

    /** @return array<string, list<array{number: int, date: \Carbon\CarbonInterface, type: string, person: \App\Models\Person}>> */
    #[Computed]
    public function grouped(): array
    {
        $now = now();
        $groups = [];

        foreach ($this->allMilestones as $m) {
            $days = $now->diffInDays($m['date'], false);
            if ($days <= 60) {
                $key = strtoupper($m['date']->locale('it')->translatedFormat('F Y'));
            } elseif ($days <= 365) {
                $key = strtoupper($m['date']->locale('it')->translatedFormat('F Y'));
            } else {
                $key = 'PIÙ LONTANI';
            }
            $groups[$key][] = $m;
        }

        return $groups;
    }

    public function setFilter(string $type): void
    {
        $this->filterType = $type;
    }
};
?>

@php
$typeInfo = [
    'palindrome'  => ['css' => 'palin',  'glyph' => 'P',  'label' => 'palindromo',   'bg' => 'var(--color-plum)',    'color' => '#fff'],
    'round'       => ['css' => 'round',  'glyph' => '◯',  'label' => 'tondo',         'bg' => 'var(--color-tea)',     'color' => '#fff'],
    'power_of_two'=> ['css' => 'pow',    'glyph' => '²',  'label' => 'potenza di 2',  'bg' => 'var(--color-sky)',     'color' => '#fff'],
    'repdigit'    => ['css' => 'same',   'glyph' => '=',  'label' => 'cifre uguali',  'bg' => 'var(--color-sun)',     'color' => '#3a2a07'],
    'sequence'    => ['css' => 'seq',    'glyph' => '↗',  'label' => 'sequenza',      'bg' => 'var(--color-mint)',    'color' => '#fff'],
    'prime'       => ['css' => 'prime',  'glyph' => '#',  'label' => 'numero primo',  'bg' => 'var(--color-lavender)','color' => '#fff'],
];
@endphp

<div class="flex flex-col pb-4">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-1">
        <a href="{{ route('home') }}" wire:navigate
           class="w-10 h-10 rounded-[14px] flex items-center justify-center"
           style="background: var(--button-ghost);">
            <svg class="w-5 h-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
        </a>
        <div class="w-10 h-10"></div>
    </div>

    {{-- Title --}}
    <div class="px-5 pb-3">
        <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint">{{ $this->allMilestones->count() }} {{ __('prossimi interessanti') }}</div>
        <h1 class="font-display font-medium text-[34px] leading-none tracking-[-0.02em] mt-1 text-ink" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
            <em class="italic text-tea" style="font-style: italic;">Numeri</em> che contano
        </h1>
    </div>

    @if($this->nearest)
        @php $n = $this->nearest; $ni = $typeInfo[$n['type']] ?? $typeInfo['round']; @endphp
        {{-- Nearest hero --}}
        <div class="mx-4 mb-3 p-5 rounded-[26px] relative overflow-hidden text-white"
             style="background: linear-gradient(160deg, #8b5fb7 0%, #5e2a55 100%); box-shadow: 0 20px 40px rgba(94,42,85,.35);">
            <div class="absolute w-44 h-44 rounded-full opacity-50 -top-14 -right-12"
                 style="background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.4), transparent 60%)"></div>
            <div class="font-mono text-[10px] tracking-[.14em] uppercase opacity-80 relative">{{ __('il più vicino · ') }}{{ $n['person']->name }}</div>
            <div class="font-display font-medium text-[60px] leading-none tracking-[-0.03em] mt-1 relative" style="font-variation-settings: 'SOFT' 100, 'opsz' 144; font-feature-settings: 'tnum' 1;">
                {{ number_format($n['number'], 0, ',', '.') }}
            </div>
            <div class="font-display italic text-[18px] mt-0.5 relative">{{ __('un') }} {{ $ni['label'] }}, {{ __('tra') }} {{ (int) ceil(now()->diffInDays($n['date'])) }} {{ __('giorni') }}</div>
            <div class="mt-3 pt-3 border-t border-white/25 flex justify-between relative">
                <span class="font-mono text-[11px] opacity-90">{{ $n['date']->translatedFormat('l j F') }}</span>
                <span class="font-mono text-[11px] opacity-90">{{ $n['person']->emoji }} {{ $ni['label'] }}</span>
            </div>
        </div>
    @endif

    {{-- Filter chips --}}
    <div class="flex gap-2 px-4 mb-3 overflow-x-auto" style="scrollbar-width: none; -webkit-overflow-scrolling: touch;">
        <button wire:click="setFilter('all')"
                class="flex-shrink-0 px-3 py-2 rounded-full text-xs font-medium transition-colors"
                style="{{ $filterType === 'all' ? 'background: var(--color-ink); color: #fff3d9;' : 'background: var(--surface-chip); border: 1px solid var(--surface-divider-heavy); color: var(--color-ink-soft);' }}">
            Tutti
        </button>
        @foreach($typeInfo as $type => $info)
            <button wire:click="setFilter('{{ $type }}')"
                    class="flex-shrink-0 px-3 py-2 rounded-full text-xs font-medium transition-colors"
                    style="{{ $filterType === $type ? 'background: '.$info['bg'].'; color: '.$info['color'].';' : 'background: var(--surface-chip); border: 1px solid var(--surface-divider-heavy); color: var(--color-ink-soft);' }}">
                {{ $info['glyph'] }} {{ ucfirst($info['label']) }}
            </button>
        @endforeach
    </div>

    {{-- Grouped list --}}
    @if($this->allMilestones->isEmpty())
        <div class="text-center py-12 px-8">
            <div class="text-5xl mb-4">🫖</div>
            <p class="font-display italic text-lg text-ink-soft">{{ __('Nessun milestone trovato') }}</p>
        </div>
    @else
        <div class="flex flex-col gap-1 px-4">
            @foreach($this->grouped as $period => $items)
                <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint pt-3 pb-1 px-1">{{ $period }}</div>
                <div class="flex flex-col gap-2">
                    @foreach($items as $m)
                        @php $info = $typeInfo[$m['type']] ?? $typeInfo['round']; @endphp
                        <a href="{{ route('person.show', $m['person']) }}" wire:navigate
                           class="grid gap-3 items-center p-3 rounded-[18px]"
                           style="grid-template-columns: 44px 1fr auto; background: var(--surface-alt); border: 1px solid var(--surface-divider);">

                            {{-- Type badge --}}
                            <div class="w-10 h-10 rounded-[14px] flex items-center justify-center font-display font-medium text-lg"
                                 style="background: {{ $info['bg'] }}; color: {{ $info['color'] }};">
                                {{ $info['glyph'] }}
                            </div>

                            {{-- Number + label --}}
                            <div>
                                <div class="font-display font-medium text-[20px] leading-none text-ink" style="font-feature-settings: 'tnum' 1;">
                                    {{ number_format($m['number'], 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-ink-soft mt-0.5">
                                    <strong class="font-medium text-ink">{{ $info['label'] }}</strong> · {{ $m['person']->name }}
                                </div>
                            </div>

                            {{-- When --}}
                            <div class="text-right">
                                <div class="font-display font-medium text-[15px] text-ink leading-none">
                                    {{ __('tra') }} {{ (int) ceil(now()->diffInDays($m['date'])) }}{{ __('g') }}
                                </div>
                                <div class="font-mono text-[10px] text-ink-soft mt-0.5">
                                    {{ $m['date']->translatedFormat('j M') }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif

</div>
