<?php

use App\Enums\PersonColor;
use App\Models\Person;
use App\Services\UnbirthdayCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Alert\ButtonPressed;
use Native\Mobile\Facades\Dialog;

new class extends Component {
    public Person $person;

    public bool $editing = false;

    public string $editName = '';

    public string $editBirthDate = '';

    public string $editEmoji = '';

    public string $editColor = '';

    /** @var list<string> */
    public array $availableEmojis = [
        '☕', '🐰', '🎩', '⏰', '🌹', '🍰', '🫖', '✨',
        '🌙', '🐈', '🎂', '🎈', '🌸', '🦋', '⭐', '🌻',
        '🎁', '🔮', '🌈', '🍀', '🦊', '🐝', '🎵', '🧁',
    ];

    public function startEditing(): void
    {
        $this->editName = $this->person->name;
        $this->editBirthDate = $this->person->birth_date->format('Y-m-d');
        $this->editEmoji = $this->person->emoji;
        $this->editColor = $this->person->color->value;
        $this->editing = true;
    }

    public function saveEdit(): void
    {
        $validated = $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editBirthDate' => ['required', 'date', 'before:today'],
            'editEmoji' => ['required', 'string'],
            'editColor' => ['required', 'string'],
        ]);

        $this->person->update([
            'name' => $validated['editName'],
            'birth_date' => $validated['editBirthDate'],
            'emoji' => $validated['editEmoji'],
            'color' => $validated['editColor'],
        ]);

        $this->editing = false;
    }

    public function cancelEdit(): void
    {
        $this->editing = false;
        $this->resetValidation();
    }

    #[Computed]
    public function unbirthdayCount(): int
    {
        return app(UnbirthdayCalculator::class)->calculate($this->person->birth_date);
    }

    #[Computed]
    public function totalDays(): int
    {
        return (int) $this->person->birth_date->diffInDays(now());
    }

    #[Computed]
    public function birthdayCount(): int
    {
        return (int) $this->person->birth_date->diffInYears(now());
    }

    /** @return \Illuminate\Support\Collection<int, array{number: int, date: \Carbon\CarbonInterface, type: string}> */
    #[Computed]
    public function nextInteresting(): \Illuminate\Support\Collection
    {
        return app(UnbirthdayCalculator::class)->getNextInteresting($this->person->birth_date, 10);
    }

    public function confirmDelete(): void
    {
        Dialog::alert(
            __('Delete person'),
            __('Are you sure you want to delete this person?'),
            [__('Cancel'), __('Yes, delete')]
        );
    }

    #[OnNative(ButtonPressed::class)]
    public function handleDialogButton(int $index): void
    {
        if ($index === 1) {
            $this->person->delete();
            $this->redirect(route('home'));
        }
    }
};
?>

@php
$typeInfo = [
    'palindrome'  => ['glyph' => 'P',  'label' => 'palindromo',   'bg' => 'var(--color-plum)',    'color' => '#fff'],
    'round'       => ['glyph' => '◯',  'label' => 'tondo',         'bg' => 'var(--color-tea)',     'color' => '#fff'],
    'power_of_two'=> ['glyph' => '²',  'label' => 'potenza di 2',  'bg' => 'var(--color-sky)',     'color' => '#fff'],
    'repdigit'    => ['glyph' => '=',  'label' => 'cifre uguali',  'bg' => 'var(--color-sun)',     'color' => '#3a2a07'],
    'sequence'    => ['glyph' => '↗',  'label' => 'sequenza',      'bg' => 'var(--color-mint)',    'color' => '#fff'],
    'prime'       => ['glyph' => '#',  'label' => 'numero primo',  'bg' => 'var(--color-lavender)','color' => '#fff'],
];
@endphp

<div class="flex flex-col pb-4 min-h-full">

    @if($editing)

        {{-- Edit form — same layout as create page --}}
        <div class="flex items-center justify-between px-5 pt-2 pb-1">
            <button wire:click="cancelEdit"
                    class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
                    style="background: var(--button-ghost);">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <button wire:click="saveEdit"
                    class="w-10 h-10 rounded-[14px] flex items-center justify-center text-white"
                    style="background: var(--color-ink);">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
            </button>
        </div>

        <div class="flex flex-col gap-4 px-5 pt-2">

            <h1 class="font-display font-medium text-[32px] leading-[1.02] tracking-[-0.02em] text-ink m-0" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
                Modifica<br><em class="italic text-tea">{{ $person->name }}</em>
            </h1>

            {{-- Name --}}
            <div>
                <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Nome') }}</div>
                <div class="rounded-2xl px-4 py-3.5 flex items-center gap-2"
                     style="background: var(--surface); border: 1.5px solid var(--surface-border);">
                    <input wire:model="editName" type="text"
                           class="flex-1 bg-transparent font-display text-[20px] text-ink focus:outline-none placeholder:text-ink-faint"
                           placeholder="Nome della persona..." />
                </div>
                @error('editName')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Date --}}
            <div>
                <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Data di nascita') }}</div>
                <div class="rounded-2xl px-4 py-3.5"
                     style="background: var(--surface); border: 1.5px solid var(--surface-border);">
                    <input wire:model="editBirthDate" type="date"
                           class="w-full bg-transparent font-display text-[20px] text-ink focus:outline-none" />
                </div>
                @error('editBirthDate')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Emoji picker --}}
            <div>
                <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Avatar') }}</div>
                <div class="grid grid-cols-6 gap-2">
                    @foreach($availableEmojis as $e)
                        <button type="button" wire:click="$set('editEmoji', '{{ $e }}')"
                                class="aspect-square rounded-[14px] flex items-center justify-center text-2xl transition-all"
                                style="{{ $editEmoji === $e
                                    ? 'background: var(--color-tea); box-shadow: 0 6px 14px rgba(209,90,58,.35);'
                                    : 'background: var(--surface); border: 1.5px solid var(--surface-border); box-shadow: inset 0 -3px 0 rgba(0,0,0,.04);' }}">
                            {{ $e }}
                        </button>
                    @endforeach
                </div>
                @error('editEmoji')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Color picker --}}
            <div>
                <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Colore') }}</div>
                <div class="grid grid-cols-6 gap-2">
                    @foreach(PersonColor::cases() as $colorCase)
                        <button type="button" wire:click="$set('editColor', '{{ $colorCase->value }}')"
                                class="aspect-square rounded-[14px] transition-all"
                                style="{{ $editColor === $colorCase->value
                                    ? 'background: ' . $colorCase->cardBg() . '; box-shadow: 0 0 0 2.5px ' . $colorCase->avatarBg() . ', 0 6px 14px rgba(0,0,0,.12);'
                                    : 'background: ' . $colorCase->cardBg() . '; border: 1.5px solid var(--surface-divider-heavy);' }}">
                        </button>
                    @endforeach
                </div>
                @error('editColor')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2 pb-4">
                <button wire:click="cancelEdit"
                        class="flex-1 py-4 rounded-[18px] text-center font-display italic text-lg text-ink-soft"
                        style="border: 1.5px solid var(--border-subtle);">
                    {{ __('Annulla') }}
                </button>
                <button wire:click="saveEdit"
                        class="flex-1 py-4 rounded-[18px] font-display italic text-lg text-white"
                        style="background: var(--color-tea); box-shadow: 0 10px 24px rgba(209,90,58,.35);">
                    {{ __('Salva') }}
                </button>
            </div>

        </div>

    @else

        {{-- Top row: back + actions --}}
        <div class="flex items-center justify-between px-5 pt-2 pb-0">
            <a href="{{ route('people.index') }}" wire:navigate
               class="w-10 h-10 rounded-[14px] flex items-center justify-center"
               style="background: var(--button-ghost);">
                <svg class="w-5 h-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <div class="flex gap-2" x-data="{ open: false }">
                {{-- Share button --}}
                <a href="{{ route('person.share', $person) }}" wire:navigate
                   class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
                   style="background: var(--button-ghost);">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.6M8.2 13.2l7.6 4.6"/></svg>
                </a>
                {{-- More actions --}}
                <div class="relative">
                    <button @click="open = !open"
                            class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
                            style="background: var(--button-ghost);">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition.opacity
                         class="absolute right-0 mt-1 w-44 rounded-2xl shadow-lg overflow-hidden z-10"
                         style="background: var(--surface); border: 1px solid var(--surface-border);">
                        <button wire:click="startEditing" @click="open = false"
                                class="w-full px-4 py-3 text-left text-sm font-medium text-ink-soft flex items-center gap-2 hover:bg-black/5">
                            <span>✏️</span> {{ __('Modifica') }}
                        </button>
                        <button wire:click="confirmDelete" @click="open = false"
                                class="w-full px-4 py-3 text-left text-sm font-medium text-red-600 flex items-center gap-2 hover:bg-red-50">
                            <span>🗑</span> {{ __('Elimina') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hero card --}}
        <div class="mx-4 my-3 p-5 rounded-4xl relative overflow-hidden text-white"
             style="background: linear-gradient(160deg, #9c6fc2 0%, #5e2a55 100%); box-shadow: 0 20px 50px rgba(94,42,85,.35);">
            <div class="absolute w-40 h-40 rounded-full opacity-25 -top-10 -right-10"
                 style="background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.7), transparent 60%)"></div>
            <div class="absolute w-24 h-24 rounded-full opacity-15 -bottom-8 -left-8"
                 style="background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.7), transparent 60%)"></div>

            <div class="flex items-center gap-3 relative z-10">
                <div class="w-14 h-14 rounded-[18px] flex items-center justify-center text-3xl"
                     style="background: #fbd7c0; color: #5d1f0c; box-shadow: inset 0 -4px 0 rgba(0,0,0,.1);">
                    {{ $person->emoji }}
                </div>
                <div>
                    <h2 class="font-display font-medium text-[26px] leading-none tracking-[-0.01em] m-0" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">{{ $person->name }}</h2>
                    <div class="font-mono text-[10px] tracking-[.08em] uppercase opacity-75 mt-0.5">{{ $person->birth_date->translatedFormat('j M Y') }} · {{ $this->birthdayCount }} {{ __('anni') }}</div>
                </div>
            </div>
            <div class="font-display font-medium text-[68px] leading-[.94] tracking-[-0.03em] mt-4 relative z-10" style="font-variation-settings: 'SOFT' 100, 'opsz' 144; font-feature-settings: 'tnum' 1;">
                {{ number_format($this->unbirthdayCount, 0, ',', '.') }}
            </div>
            <div class="font-display italic text-xl opacity-92 relative z-10">non-compleanni, e contando</div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-2.5 mx-4 mb-4">
            <div class="rounded-[18px] px-3.5 py-3" style="background: var(--surface); border: 1px solid var(--surface-border);">
                <div class="font-mono text-[9px] tracking-[.12em] uppercase text-ink-faint">giorni vissuti</div>
                <div class="font-display font-medium text-[22px] mt-0.5 text-ink" style="font-feature-settings: 'tnum' 1;">{{ number_format($this->totalDays, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-[18px] px-3.5 py-3" style="background: var(--surface); border: 1px solid var(--surface-border);">
                <div class="font-mono text-[9px] tracking-[.12em] uppercase text-ink-faint">compleanni</div>
                <div class="font-display font-medium text-[22px] mt-0.5 text-ink">{{ $this->birthdayCount }}</div>
            </div>
        </div>

        {{-- Next interesting --}}
        <div class="flex justify-between items-baseline px-5 pb-2">
            <h3 class="font-display font-medium text-[19px] text-ink m-0">Prossimi interessanti</h3>
        </div>

        <div class="flex flex-col gap-2 px-4">
            @foreach($this->nextInteresting as $item)
                @php $info = $typeInfo[$item['type']] ?? $typeInfo['round']; @endphp
                @php $isPast = $item['date']->isPast(); @endphp
                <div class="grid gap-3 items-center p-3 rounded-[18px] {{ $isPast ? 'opacity-55' : '' }}"
                     style="grid-template-columns: 48px 1fr auto; background: var(--surface-alt); border: 1px solid var(--surface-divider);">
                    <div class="w-10 h-10 rounded-[14px] flex items-center justify-center font-display font-medium text-lg"
                         style="background: {{ $info['bg'] }}; color: {{ $info['color'] }};">
                        {{ $info['glyph'] }}
                    </div>
                    <div>
                        <div class="font-display font-medium text-[20px] leading-none text-ink" style="font-feature-settings: 'tnum' 1;">
                            {{ number_format($item['number'], 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-ink-soft mt-0.5">{{ $info['label'] }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-display font-medium text-[15px] text-ink leading-none">
                            {{ $isPast ? __('passato') : __('tra') . ' ' . (int) ceil(now()->diffInDays($item['date'])) . 'g' }}
                        </div>
                        <div class="font-mono text-[10px] text-ink-soft mt-0.5">
                            {{ $item['date']->translatedFormat('j M Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @endif

</div>
