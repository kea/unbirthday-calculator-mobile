<?php

use App\Enums\PersonColor;
use App\Models\Person;
use Livewire\Component;

new class extends Component {
    public string $name = '';
    public string $birth_date = '';
    public string $emoji = '🌹';
    public string $color = '';

    /** @var list<string> */
    public array $availableEmojis = [
        '☕', '🐰', '🎩', '⏰', '🌹', '🍰', '🫖', '✨',
        '🌙', '🐈', '🎂', '🎈', '🌸', '🦋', '⭐', '🌻',
        '🎁', '🔮', '🌈', '🍀', '🦊', '🐝', '🎵', '🧁',
    ];

    public function mount(): void
    {
        $this->color = PersonColor::random()->value;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'emoji' => ['required', 'string'],
            'color' => ['required', 'string'],
        ]);

        Person::create($validated);

        $this->redirect(route('people.index'));
    }
};
?>

<div class="flex flex-col pb-4 min-h-full">

    {{-- Top row --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-1">
        <a href="{{ route('people.index') }}" wire:navigate
           class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
           style="background: var(--button-ghost);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </a>
        <button wire:click="save"
                class="w-10 h-10 rounded-[14px] flex items-center justify-center text-white"
                style="background: var(--color-ink);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
        </button>
    </div>

    <form wire:submit="save" class="flex flex-col gap-4 px-5 pt-2">

        <h1 class="font-display font-medium text-[32px] leading-[1.02] tracking-[-0.02em] text-ink m-0" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
            Aggiungi una<br><em class="italic text-tea">persona cara</em>
        </h1>

        {{-- Name --}}
        <div>
            <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Nome') }}</div>
            <div class="rounded-2xl px-4 py-3.5 flex items-center gap-2"
                 style="background: var(--surface); border: 1.5px solid var(--surface-border);">
                <input wire:model="name" type="text"
                       class="flex-1 bg-transparent font-display text-[20px] text-ink focus:outline-none placeholder:text-ink-faint"
                       placeholder="Nome della persona..." />
            </div>
            @error('name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- Date --}}
        <div>
            <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Data di nascita') }}</div>
            <div class="rounded-2xl px-4 py-3.5"
                 style="background: var(--surface); border: 1.5px solid var(--surface-border);">
                <input wire:model="birth_date" type="date"
                       class="w-full bg-transparent font-display text-[20px] text-ink focus:outline-none" />
            </div>
            @error('birth_date')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- Emoji picker --}}
        <div>
            <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Avatar') }}</div>
            <div class="grid grid-cols-6 gap-2">
                @foreach($availableEmojis as $e)
                    <button type="button" wire:click="$set('emoji', '{{ $e }}')"
                            class="aspect-square rounded-[14px] flex items-center justify-center text-2xl transition-all"
                            style="{{ $emoji === $e
                                ? 'background: var(--color-tea); box-shadow: 0 6px 14px rgba(209,90,58,.35);'
                                : 'background: var(--surface); border: 1.5px solid var(--surface-border); box-shadow: inset 0 -3px 0 rgba(0,0,0,.04);' }}">
                        {{ $e }}
                    </button>
                @endforeach
            </div>
            @error('emoji')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- Color picker --}}
        <div>
            <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint mb-1.5">{{ __('Colore') }}</div>
            <div class="grid grid-cols-6 gap-2">
                @foreach(\App\Enums\PersonColor::cases() as $colorCase)
                    <button type="button" wire:click="$set('color', '{{ $colorCase->value }}')"
                            class="aspect-square rounded-[14px] transition-all"
                            style="{{ $color === $colorCase->value
                                ? 'background: ' . $colorCase->cardBg() . '; box-shadow: 0 0 0 2.5px ' . $colorCase->avatarBg() . ', 0 6px 14px rgba(0,0,0,.12);'
                                : 'background: ' . $colorCase->cardBg() . '; border: 1.5px solid var(--surface-divider-heavy);' }}">
                    </button>
                @endforeach
            </div>
            @error('color')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- Submit --}}
        <div class="flex gap-3 pt-2 pb-4">
            <a href="{{ route('people.index') }}" wire:navigate
               class="flex-1 py-4 rounded-[18px] text-center font-display italic text-lg text-ink-soft"
               style="border: 1.5px solid var(--border-subtle);">
                {{ __('Annulla') }}
            </a>
            <button type="submit"
                    class="flex-1 py-4 rounded-[18px] font-display italic text-lg text-white"
                    style="background: var(--color-tea); box-shadow: 0 10px 24px rgba(209,90,58,.35);">
                {{ __('Salva') }} {{ $name ?: __('persona') }}
            </button>
        </div>

    </form>

</div>
