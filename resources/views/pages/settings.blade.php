<?php

use App\Models\Person;
use Livewire\Component;

new class extends Component {
    public string $locale = '';
    public bool $notifications = true;
    public bool $biometrics = false;

    public function mount(): void
    {
        $this->locale = session('locale', config('app.locale'));
        $this->notifications = (bool) session('notifications', true);
        $this->biometrics = (bool) session('biometrics', false);
    }

    public function setLocale(string $locale): void
    {
        if (in_array($locale, ['en', 'it', 'fr'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
            $this->locale = $locale;
        }
    }

    public function toggleNotifications(): void
    {
        $this->notifications = ! $this->notifications;
        session(['notifications' => $this->notifications]);
    }

    public function toggleBiometrics(): void
    {
        $this->biometrics = ! $this->biometrics;
        session(['biometrics' => $this->biometrics]);
    }

    public function exportData(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $people = Person::all()->map(fn (Person $p) => [
            'name' => $p->name,
            'birth_date' => $p->birth_date->format('Y-m-d'),
            'emoji' => $p->emoji,
            'is_me' => $p->is_me,
            'sort_order' => $p->sort_order,
        ]);

        return response()->streamDownload(
            fn () => print(json_encode(['people' => $people], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)),
            'unbirthday-data.json',
            ['Content-Type' => 'application/json']
        );
    }

    public function nextLocale(): string
    {
        return match ($this->locale) {
            'it' => 'en',
            'en' => 'fr',
            default => 'it',
        };
    }

    public function localeLabel(): string
    {
        return match ($this->locale) {
            'it' => 'Italiano',
            'en' => 'English',
            'fr' => 'Français',
            default => 'Italiano',
        };
    }
};
?>

<div class="flex flex-col pb-8" style="background: linear-gradient(180deg, var(--parchment-darker) 0%, var(--color-parchment) 180px);">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 pt-2 pb-1">
        <a href="{{ route('home') }}" wire:navigate
           class="w-10 h-10 rounded-[14px] flex items-center justify-center text-ink"
           style="background: var(--button-ghost);">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
        </a>
        <div class="w-10"></div>
    </div>

    {{-- Title --}}
    <div class="px-5 pb-5">
        <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint">impostazioni</div>
        <h1 class="font-display font-medium text-[32px] leading-none tracking-[-0.02em] mt-1 text-ink" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
            Le tue <em class="italic text-tea">preferenze</em>
        </h1>
    </div>

    {{-- GENERALI --}}
    <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint px-5 pb-2">Generali</div>
    <div class="mx-4 rounded-[20px] overflow-hidden mb-5" style="background: var(--surface); border: 1px solid var(--surface-border);">

        {{-- Lingua --}}
        <button wire:click="setLocale('{{ $this->nextLocale() }}')"
                class="w-full flex items-center gap-3.5 px-4 py-3.5 text-left"
                style="border-bottom: 1px solid var(--surface-divider);">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-tea-soft); color: #5d1f0c;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Lingua</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">{{ $this->localeLabel() }}</div>
            </div>
            <svg class="w-4 h-4 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
        </button>

        {{-- Tema --}}
        <div class="flex items-center gap-3.5 px-4 py-3.5"
             style="border-bottom: 1px solid var(--surface-divider);"
             x-data="{
                 theme: localStorage.getItem('unbirthday-theme') || 'system',
                 apply(t) {
                     this.theme = t;
                     localStorage.setItem('unbirthday-theme', t);
                     var dark = t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
                     if (dark) {
                         document.documentElement.setAttribute('data-theme', 'dark');
                     } else {
                         document.documentElement.removeAttribute('data-theme');
                     }
                 }
             }">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-sun-soft); color: #5c3c07;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 0 18c1.1 0 2-.9 2-2 0-1.1-.5-1.6-.5-2.5S14 15 15 15h2a4 4 0 0 0 4-4c0-4.4-4-8-9-8z"/><circle cx="7.5" cy="10.5" r="1"/><circle cx="12" cy="7.5" r="1"/><circle cx="16.5" cy="10.5" r="1"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Tema</div>
            </div>
            <div class="flex items-center rounded-[10px] p-0.5 gap-0.5" style="background: var(--toggle-inactive);">
                <button @click="apply('light')"
                        class="px-3 py-1.5 rounded-[8px] font-mono text-[11px] transition-all leading-none"
                        :style="theme === 'light' ? 'background: var(--color-sun); color: #2a1f1a;' : 'color: var(--color-ink-faint);'">
                    ☀
                </button>
                <button @click="apply('dark')"
                        class="px-3 py-1.5 rounded-[8px] font-mono text-[11px] transition-all leading-none"
                        :style="theme === 'dark' ? 'background: var(--color-ink); color: var(--color-cream);' : 'color: var(--color-ink-faint);'">
                    ☾
                </button>
                <button @click="apply('system')"
                        class="px-3 py-1.5 rounded-[8px] font-mono text-[11px] transition-all leading-none"
                        :style="theme === 'system' ? 'background: var(--color-plum); color: #fff;' : 'color: var(--color-ink-faint);'">
                    Auto
                </button>
            </div>
        </div>

        {{-- Notifiche --}}
        <div class="flex items-center gap-3.5 px-4 py-3.5" style="border-bottom: 1px solid var(--surface-divider);">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-lavender-soft); color: #3e2f55;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 10a6 6 0 0 1 12 0c0 4 2 5 2 5H4s2-1 2-5z"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Notifiche</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">prossimi interessanti · 9:00</div>
            </div>
            <button wire:click="toggleNotifications" class="relative flex-shrink-0">
                <div class="w-9 h-[22px] rounded-xl transition-colors"
                     style="{{ $notifications ? 'background: var(--color-tea);' : 'background: var(--toggle-inactive);' }}">
                    <div class="absolute top-[3px] w-4 h-4 rounded-full bg-white transition-all"
                         style="{{ $notifications ? 'right: 3px;' : 'left: 3px;' }}"></div>
                </div>
            </button>
        </div>
    </div>

    {{-- PRIVACY --}}
    <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint px-5 pb-2">Privacy &amp; dati</div>
    <div class="mx-4 rounded-[20px] overflow-hidden mb-5" style="background: var(--surface); border: 1px solid var(--surface-border);">

        {{-- Biometria --}}
        <div class="flex items-center gap-3.5 px-4 py-3.5"
             style="border-bottom: 1px solid var(--surface-divider);">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-plum-soft); color: #3b1134;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Blocco con biometria</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">richiedi all'apertura</div>
            </div>
            <button wire:click="toggleBiometrics" class="relative flex-shrink-0">
                <div class="w-9 h-[22px] rounded-xl transition-colors"
                     style="{{ $biometrics ? 'background: var(--color-tea);' : 'background: var(--toggle-inactive);' }}">
                    <div class="absolute top-[3px] w-4 h-4 rounded-full bg-white transition-all"
                         style="{{ $biometrics ? 'right: 3px;' : 'left: 3px;' }}"></div>
                </div>
            </button>
        </div>

        {{-- Sincronizzazione --}}
        <div class="flex items-center gap-3.5 px-4 py-3.5"
             style="border-bottom: 1px solid var(--surface-divider);">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-sky-soft); color: #223a4e;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 18a4 4 0 0 1 0-8 6 6 0 0 1 11.5 1.5A3.5 3.5 0 1 1 18 18H7z"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Sincronizzazione</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">iCloud · off</div>
            </div>
            <svg class="w-4 h-4 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
        </div>

        {{-- Esporta --}}
        <button wire:click="exportData" class="w-full flex items-center gap-3.5 px-4 py-3.5 text-left">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--color-mint-soft); color: #1d4433;">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11m0 0-4-4m4 4 4-4M4 18h16"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Esporta dati</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">JSON</div>
            </div>
            <svg class="w-4 h-4 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
        </button>
    </div>

    {{-- INFORMAZIONI --}}
    <div class="font-mono text-[10px] tracking-[.14em] uppercase text-ink-faint px-5 pb-2">Informazioni</div>
    <div class="mx-4 rounded-[20px] overflow-hidden mb-6" style="background: var(--surface); border: 1px solid var(--surface-border);">
        <div class="flex items-center gap-3.5 px-4 py-3.5">
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                 style="background: var(--button-ghost); color: var(--color-ink);">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-[15px] font-medium text-ink">Informazioni app</div>
                <div class="font-mono text-[10px] text-ink-faint mt-0.5">Unbirthday Calculator · v1.0</div>
            </div>
            <svg class="w-4 h-4 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
        </div>
    </div>

    {{-- Footer --}}
    <div class="text-center font-display italic text-sm text-ink-faint py-2">made with 🫖 in wonderland</div>

</div>
