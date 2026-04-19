<?php

use App\Models\Person;
use App\Services\UnbirthdayCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public function mount(): void
    {
        app()->setLocale(session('locale', config('app.locale')));

        if (Person::query()->count() === 0 && ! session('onboarding_seen')) {
            $this->redirect(route('onboarding'));
        }
    }

    #[Computed]
    public function mePerson(): ?Person
    {
        return Person::query()
            ->where('is_me', true)
            ->first()
            ?? Person::query()->orderBy('sort_order')->orderBy('id')->first();
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, Person> */
    #[Computed]
    public function otherPeople(): \Illuminate\Database\Eloquent\Collection
    {
        $meId = $this->mePerson?->id;

        return Person::query()
            ->when($meId, fn ($q) => $q->where('id', '!=', $meId))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getUnbirthdays(Person $person): int
    {
        return app(UnbirthdayCalculator::class)->calculate($person->birth_date);
    }

    public function getTotalDays(Person $person): int
    {
        return (int) $person->birth_date->diffInDays(now());
    }

    public function getBirthdayCount(Person $person): int
    {
        return (int) $person->birth_date->diffInYears(now());
    }
};
?>

<div class="flex flex-col pb-4">

    {{-- Greeting header --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-3">
        <div>
            <div class="text-sm text-ink-soft">
                {{ __('Buongiorno,') }} <span class="font-semibold text-ink">{{ $this->mePerson?->name ?? __('amico') }}</span>
            </div>
            <div class="font-mono text-[9px] tracking-widest uppercase text-ink-faint">
                {{ now()->translatedFormat('l · j M') }}
            </div>
        </div>
        <a href="{{ route('person.create') }}" wire:navigate
           class="w-9 h-9 rounded-xl flex items-center justify-center"
           style="background: var(--button-ghost)">
            <svg class="w-5 h-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        </a>
    </div>

    @if($this->mePerson)
        {{-- Hero card --}}
        <div class="mx-4 mb-4 rounded-[28px] p-5 relative overflow-hidden text-white"
             style="background: radial-gradient(120% 120% at 85% -10%, #ffd8b0 0%, transparent 55%), radial-gradient(140% 120% at -10% 110%, #ffb49a 0%, transparent 55%), linear-gradient(155deg, #f2865f 0%, #d15a3a 50%, #a43a25 100%); box-shadow: 0 20px 40px rgba(209,90,58,.35), 0 4px 10px rgba(209,90,58,.2);">

            {{-- Decorative teacup --}}
            <svg class="absolute right-[-8px] top-[-4px] w-24 h-24 opacity-20" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="1.6">
                <path d="M14 34h40v18a10 10 0 0 1-10 10H24a10 10 0 0 1-10-10V34z"/>
                <path d="M54 40h6a6 6 0 0 1 0 12h-6"/>
                <path d="M26 34c0-6 12-6 12-12"/>
                <path d="M36 34c0-5 10-6 10-12"/>
            </svg>
            {{-- Rings --}}
            <div class="absolute w-48 h-48 border border-white/20 rounded-full -bottom-20 -left-16"></div>
            <div class="absolute w-28 h-28 border border-white/20 rounded-full -bottom-8 -left-6"></div>

            <div class="flex items-center gap-2 mb-1 relative">
                <div class="text-2xl">{{ $this->mePerson->emoji }}</div>
                <div class="font-mono text-[10px] tracking-[.14em] uppercase opacity-85">{{ __('il tuo non-compleanno · oggi') }}</div>
            </div>
            <div class="font-display text-[80px] font-medium leading-[.94] tracking-[-0.03em] mt-0.5 relative" style="font-variation-settings: 'SOFT' 100, 'opsz' 144; font-feature-settings: 'tnum' 1;">
                {{ number_format($this->getUnbirthdays($this->mePerson), 0, ',', '.') }}
            </div>
            <div class="font-display italic text-xl mt-0.5 opacity-95 relative">a very merry unbirthday</div>
            <div class="mt-3 pt-3 border-t border-white/30 flex justify-between items-center relative">
                <span class="font-mono text-[11px] opacity-85">
                    {{ number_format($this->getTotalDays($this->mePerson), 0, ',', '.') }} vissuti <strong>−</strong> {{ $this->getBirthdayCount($this->mePerson) }} compleanni
                </span>
                <a href="{{ route('person.share', $this->mePerson) }}" wire:navigate class="font-display italic text-[15px] flex items-center gap-1.5 opacity-85">
                    condividi
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.6M8.2 13.2l7.6 4.6"/></svg>
                </a>
            </div>
        </div>
    @endif

    {{-- People section --}}
    @if($this->otherPeople->isNotEmpty())
        <div class="flex items-baseline justify-between px-5 py-1.5">
            <h2 class="font-display font-medium text-xl text-ink" style="font-variation-settings: 'SOFT' 80, 'opsz' 60;">{{ __('Le persone') }}</h2>
            <a href="{{ route('people.index') }}" wire:navigate
               class="font-mono text-[10px] tracking-[.14em] uppercase text-tea">{{ __('vedi tutto →') }}</a>
        </div>

        <div class="flex flex-col gap-2.5 px-4">
            @foreach($this->otherPeople->take(6) as $person)
                <a href="{{ route('person.show', $person) }}" wire:key="person-{{ $person->id }}" wire:navigate
                   class="flex items-center gap-3 rounded-[20px] px-3.5 py-2.5 active:scale-[0.98] transition-transform"
                   style="background: var(--surface-alt); backdrop-filter: blur(10px); border: 1px solid var(--surface-divider);">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl flex-shrink-0"
                         style="background: {{ $person->color->avatarBg() }}; color: #fff; box-shadow: inset 0 -3px 0 rgba(0,0,0,.06);">
                        {{ $person->emoji }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-display font-medium text-[19px] leading-tight text-ink truncate" style="font-variation-settings: 'opsz' 60;">{{ $person->name }}</div>
                        <div class="font-mono text-[10px] text-ink-faint">{{ $person->birth_date->translatedFormat('j M Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-display font-medium text-[22px] leading-none text-ink" style="font-variation-settings: 'opsz' 60; font-feature-settings: 'tnum' 1;">
                            {{ number_format($this->getUnbirthdays($person), 0, ',', '.') }}
                        </div>
                        <div class="font-mono text-[9px] uppercase tracking-[.1em] text-ink-faint">non-compleanni</div>
                    </div>
                </a>
            @endforeach
        </div>

    @elseif(!$this->mePerson)
        {{-- Full empty state --}}
        <div class="text-center py-16 px-8">
            <div class="text-6xl mb-4">🫖</div>
            <p class="font-display italic text-xl text-ink-soft">{{ __('Nessuna persona ancora') }}</p>
            <p class="font-sans text-sm text-ink-faint mt-2">{{ __('Aggiungiti e aggiungi le persone care!') }}</p>
            <a href="{{ route('person.create') }}" wire:navigate
               class="inline-block mt-6 px-6 py-3 rounded-2xl font-display italic text-lg text-white"
               style="background: var(--color-tea); box-shadow: 0 10px 24px rgba(209,90,58,.35);">
                {{ __('Iniziamo') }} →
            </a>
        </div>
    @endif

</div>
