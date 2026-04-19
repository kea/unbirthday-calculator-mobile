<?php

use App\Models\Person;
use App\Services\UnbirthdayCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Native\Mobile\Facades\Share;

new class extends Component {
    public Person $person;

    public string $style = 'poster'; // 'poster' | 'story' | 'ticket'

    #[Computed]
    public function unbirthdayCount(): int
    {
        return app(UnbirthdayCalculator::class)->calculate($this->person->birth_date);
    }

    #[Computed]
    public function birthdayCount(): int
    {
        return (int) $this->person->birth_date->diffInYears(now());
    }

    #[Computed]
    public function totalDays(): int
    {
        return (int) $this->person->birth_date->diffInDays(now());
    }

    public function setStyle(string $style): void
    {
        $this->style = $style;
    }

    public function share(): void
    {
        $count = number_format($this->unbirthdayCount, 0, ',', '.');
        $name = $this->person->name;
        $date = now()->translatedFormat('j M Y');

        Share::url("Oggi è il mio {$count}° non-compleanno! 🫖\n{$name} · {$date} · #UnbirthdayCalculator");
    }
};
?>

<div class="flex flex-col pb-4" style="background: linear-gradient(180deg, var(--parchment-darker) 0%, var(--color-parchment) 120px);">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-1">
        <a href="{{ route('person.show', $person) }}" wire:navigate
           class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
           style="background: var(--button-ghost);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
        </a>
        <div class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
             style="background: var(--button-ghost);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11m0 0-4-4m4 4 4-4M4 18h16"/></svg>
        </div>
    </div>

    {{-- Title --}}
    <div class="px-5 pb-2">
        <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint">
            condividi · {{ ['poster'=>'poster','story'=>'story','ticket'=>'biglietto'][$style] }}
        </div>
        <h1 class="font-display font-medium text-[26px] leading-none tracking-[-0.02em] mt-1 text-ink" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
            Scegli lo <em class="italic text-tea">stile</em>
        </h1>
    </div>

    {{-- Style tabs --}}
    <div class="flex gap-1.5 px-5 pb-3">
        @foreach(['poster'=>'Poster','story'=>'Story','ticket'=>'Ticket'] as $key => $label)
            <button wire:click="setStyle('{{ $key }}')"
                    class="flex-1 py-2 rounded-xl text-xs font-medium transition-colors"
                    style="{{ $style === $key ? 'background: var(--color-ink); color: #fff3d9;' : 'background: var(--button-ghost); color: var(--color-ink-soft);' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Card preview --}}
    <div class="flex items-center justify-center px-4 py-4">

        @if($style === 'poster')
            {{-- Poster card 4:5 --}}
            <div class="w-56 relative overflow-hidden rounded-[18px] flex flex-col justify-between p-5"
                 style="aspect-ratio:4/5; background: radial-gradient(circle at -10% 110%, #ffb49a 0%, transparent 50%), linear-gradient(160deg, #f2865f 0%, #d15a3a 50%, #a43a25 100%); color:#fff7ed; box-shadow: 0 30px 60px rgba(209,90,58,.35), 0 6px 12px rgba(0,0,0,.1);">
                {{-- Ring decoration --}}
                <div class="absolute w-36 h-36 rounded-full" style="border:1px dashed rgba(255,247,237,.3); top:-50px; left:-40px;"></div>
                <div class="font-mono text-[9px] tracking-[.16em] uppercase opacity-85">a very merry</div>
                <div class="text-center">
                    <div class="font-display font-medium text-[54px] leading-none tracking-[-0.03em]" style="font-variation-settings:'SOFT' 100,'opsz' 144; font-feature-settings:'tnum' 1;">
                        {{ number_format($this->unbirthdayCount, 0, ',', '.') }}
                    </div>
                    <div class="font-display italic text-[18px] mt-1" style="color:#ffe0c2;">unbirthday</div>
                </div>
                <div class="flex justify-between font-mono text-[9px] opacity-85">
                    <span>{{ $person->emoji }} {{ strtoupper($person->name) }}</span>
                    <span>{{ now()->format('d · m · Y') }}</span>
                </div>
            </div>

        @elseif($style === 'story')
            {{-- Story card 9:16 --}}
            <div class="w-40 relative overflow-hidden rounded-[14px] flex flex-col justify-between p-4"
                 style="aspect-ratio:9/16; background: linear-gradient(180deg, #8b5fb7 0%, #5e2a55 100%); color:#fff5e7; box-shadow: 0 30px 60px rgba(94,42,85,.4);">
                {{-- Orb --}}
                <div class="absolute w-28 h-28 rounded-full opacity-40" style="background: radial-gradient(circle, rgba(255,255,255,.5), transparent 70%); top:-40px; right:-30px;"></div>
                <div class="font-mono text-[8px] tracking-[.16em] uppercase opacity-85 relative">UNBIRTHDAY · {{ strtoupper($person->name) }}</div>
                <div class="relative">
                    <div class="font-display italic text-xs text-center opacity-90">il mio</div>
                    <div class="font-display font-medium text-[50px] leading-[.95] text-center tracking-[-0.03em]" style="font-feature-settings:'tnum' 1;">
                        {{ number_format($this->unbirthdayCount, 0, ',', '.') }}
                    </div>
                    <div class="font-display italic text-sm text-center mt-0.5">non-compleanno</div>
                </div>
                <div class="flex justify-between font-mono text-[8px] opacity-85 relative">
                    <span>{{ $person->emoji }} {{ number_format($this->totalDays, 0, ',', '.') }}d</span>
                    <span>🎂 {{ $this->birthdayCount }}</span>
                </div>
            </div>

        @else
            {{-- Ticket card --}}
            <div class="w-60 rounded-[14px] overflow-hidden relative"
                 style="background:var(--surface); border:1px solid var(--surface-border); box-shadow: 0 30px 60px rgba(42,31,26,.15); display:grid; grid-template-columns: 72px 1fr;">
                {{-- Perforated edge --}}
                <div class="absolute inset-y-0" style="left:72px; width:2px; background-image: radial-gradient(circle at center, rgba(42,31,26,.18) 0 2px, transparent 2.5px); background-size: 2px 8px; background-repeat: repeat-y;"></div>
                {{-- Stub --}}
                <div class="flex flex-col items-center justify-center text-center px-2 py-5"
                     style="background: var(--color-tea); color:#fff;">
                    <div class="font-mono text-[8px] tracking-[.16em] opacity-85">ADMIT</div>
                    <div class="font-display italic text-[32px] leading-none my-0.5">UB</div>
                    <div class="font-mono text-[9px]">nº {{ $this->birthdayCount }}</div>
                </div>
                {{-- Main --}}
                <div class="px-4 py-4 pl-5">
                    <div class="font-mono text-[9px] tracking-[.14em] uppercase text-ink-faint">unbirthday ticket</div>
                    <div class="font-display font-medium text-[26px] leading-none my-1 text-ink" style="font-feature-settings:'tnum' 1;">
                        {{ number_format($this->unbirthdayCount, 0, ',', '.') }}
                    </div>
                    <div class="font-display italic text-sm text-ink-soft leading-tight">a very merry<br>unbirthday to {{ $person->is_me ? 'me' : $person->name }}</div>
                    <div class="font-mono text-[9px] text-ink-faint mt-2">{{ now()->translatedFormat('j M Y') }} · tea time</div>
                </div>
            </div>
        @endif

    </div>

    {{-- Share targets --}}
    <div class="grid grid-cols-4 gap-2 px-5 pb-3">
        @foreach([
            ['icon' => 'M21 12a8 8 0 1 1-3.5-6.6L21 4l-1 4.5A8 8 0 0 1 21 12z', 'label' => 'Messaggi'],
            ['icon' => 'M3 5h18a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm0 0 9 7 9-7', 'label' => 'Mail'],
            ['icon' => 'M8 8h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2zM16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2', 'label' => 'Copia'],
        ] as $target)
            <div class="aspect-[1.1] flex flex-col items-center justify-center gap-1 rounded-[14px] text-[10px] text-ink-soft"
                 style="background: var(--surface-chip);">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $target['icon'] }}"/></svg>
                <span>{{ $target['label'] }}</span>
            </div>
        @endforeach
        <div class="aspect-[1.1] flex flex-col items-center justify-center gap-1 rounded-[14px] text-[10px] text-ink-soft"
             style="background: var(--surface-chip);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>
            <span>Altro</span>
        </div>
    </div>

    {{-- Action buttons --}}
    <div class="flex gap-2.5 px-5">
        <div class="flex-1 py-4 rounded-[18px] text-center font-display italic text-[18px] text-ink-soft"
             style="border: 1.5px solid var(--border-subtle);">
            Salva in galleria
        </div>
        <button wire:click="share"
                class="flex-1 py-4 rounded-[18px] font-display italic text-[18px] text-white flex items-center justify-center gap-2"
                style="background: var(--color-tea); box-shadow: 0 10px 24px rgba(209,90,58,.35);">
            Condividi
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.6M8.2 13.2l7.6 4.6"/></svg>
        </button>
    </div>

</div>
