<?php

use Livewire\Component;

new class extends Component {
    public function start(): void
    {
        session(['onboarding_seen' => true]);
        $this->redirect(route('person.create'));
    }
};
?>

<div class="flex flex-col min-h-screen text-white"
     style="background: linear-gradient(178deg, #f2865f 0%, #d15a3a 45%, #a43a25 100%);">

    <div class="flex flex-col flex-1 justify-between px-7 pt-8 pb-6">

        {{-- Top spacer --}}
        <div></div>

        {{-- Cake illustration + copy --}}
        <div class="flex flex-col items-center gap-7">

            {{-- Cake circle --}}
            <div class="relative w-52 h-52 rounded-full flex items-center justify-center"
                 style="background: radial-gradient(circle at 35% 35%, rgba(255,255,255,.35), transparent 60%), radial-gradient(circle, #ffe3c8 0%, #fbc5a4 60%, #ec8b6b 100%); box-shadow: 0 20px 60px rgba(0,0,0,.25), inset 0 -20px 40px rgba(94,20,10,.3);">

                {{-- Dashed rings --}}
                <div class="absolute inset-[-18px] rounded-full border border-dashed border-white/40 pointer-events-none"></div>
                <div class="absolute inset-[-38px] rounded-full border border-dashed border-white/25 pointer-events-none"></div>

                {{-- Cake SVG --}}
                <svg viewBox="0 0 140 140" width="155" height="155" style="overflow:visible">
                    {{-- Plate --}}
                    <ellipse cx="70" cy="122" rx="54" ry="5" fill="#7a220c" opacity=".3"/>
                    <ellipse cx="70" cy="118" rx="56" ry="7" fill="#fff7ed" stroke="#5d1f0c" stroke-width="1.2"/>
                    {{-- Cake base --}}
                    <path d="M20 114 Q20 104 24 102 L116 102 Q120 104 120 114 L120 116 Q70 126 20 116 Z" fill="#fbd6ae" stroke="#5d1f0c" stroke-width="1.4"/>
                    {{-- Middle layer --}}
                    <rect x="22" y="86" width="96" height="16" fill="#ffe3c8" stroke="#5d1f0c" stroke-width="1.2"/>
                    {{-- Dripping icing --}}
                    <path d="M20 86 Q26 82 30 86 Q34 92 38 86 Q42 82 46 86 Q50 92 54 86 Q58 82 62 86 Q66 92 70 86 Q74 82 78 86 Q82 92 86 86 Q90 82 94 86 Q98 92 102 86 Q106 82 110 86 Q114 92 118 86 L120 86 L120 72 Q120 66 116 64 L24 64 Q20 66 20 72 Z" fill="#fff7ed" stroke="#5d1f0c" stroke-width="1.4"/>
                    {{-- Sugar dots --}}
                    <circle cx="32" cy="74" r="1.2" fill="#a43a25"/>
                    <circle cx="46" cy="71" r="1.2" fill="#6fb89a"/>
                    <circle cx="60" cy="74" r="1.2" fill="#f2b94e"/>
                    <circle cx="78" cy="72" r="1.2" fill="#a43a25"/>
                    <circle cx="92" cy="75" r="1.2" fill="#6fb89a"/>
                    <circle cx="106" cy="73" r="1.2" fill="#f2b94e"/>
                    {{-- Candles --}}
                    @foreach([['x'=>28,'h'=>22,'c'=>'#fbe1a4'],['x'=>44,'h'=>24,'c'=>'#cfe2ee'],['x'=>60,'h'=>21,'c'=>'#bfe6d1'],['x'=>80,'h'=>23,'c'=>'#f3bca8'],['x'=>96,'h'=>22,'c'=>'#e1d9f0'],['x'=>112,'h'=>20,'c'=>'#fff7ed']] as $c)
                        <rect x="{{ $c['x']-2 }}" y="{{ 64-$c['h'] }}" width="4" height="{{ $c['h'] }}" rx=".8" fill="{{ $c['c'] }}" stroke="#5d1f0c" stroke-width="1"/>
                        <path d="M{{ $c['x']-2 }} {{ 64-$c['h']+4 }} h4 M{{ $c['x']-2 }} {{ 64-$c['h']+12 }} h4" stroke="#5d1f0c" stroke-width=".5" opacity=".4"/>
                        <path d="M{{ $c['x'] }} {{ 64-$c['h'] }} v-3" stroke="#3a1a0a" stroke-width=".8" stroke-linecap="round"/>
                        <path d="M{{ $c['x']-2.2 }} {{ 64-$c['h']-3 }} Q{{ $c['x']-4 }} {{ 64-$c['h']-7 }} {{ $c['x']-2.2 }} {{ 64-$c['h']-11 }} Q{{ $c['x'] }} {{ 64-$c['h']-7 }} {{ $c['x']-2.2 }} {{ 64-$c['h']-3 }}Z" fill="#f2b94e" stroke="#5d1f0c" stroke-width=".9"/>
                        <circle cx="{{ $c['x']-2.2 }}" cy="{{ 64-$c['h']-7 }}" r=".7" fill="#fff7ed" opacity=".9"/>
                    @endforeach
                    {{-- Tall centre candle --}}
                    <rect x="66" y="32" width="6" height="30" rx="1" fill="#fff7ed" stroke="#5d1f0c" stroke-width="1.2"/>
                    <path d="M66 40 h6 M66 48 h6 M66 56 h6" stroke="#a43a25" stroke-width=".8" opacity=".5"/>
                    <path d="M69 32 v-4" stroke="#3a1a0a" stroke-width="1" stroke-linecap="round"/>
                    <path d="M66.6 28 Q64 23 66.6 18 Q69.4 23 66.6 28Z" fill="#f2b94e" stroke="#5d1f0c" stroke-width="1.1"/>
                    <circle cx="66.6" cy="22" r="1.1" fill="#fff7ed" opacity=".9"/>
                    {{-- Cherries --}}
                    <circle cx="36" cy="96" r="3" fill="#a43a25" stroke="#5d1f0c" stroke-width="1"/>
                    <circle cx="70" cy="94" r="3.2" fill="#a43a25" stroke="#5d1f0c" stroke-width="1"/>
                    <circle cx="104" cy="96" r="3" fill="#a43a25" stroke="#5d1f0c" stroke-width="1"/>
                    <path d="M36 93 q2-3 4-4 M70 91 q2-3 4-4 M104 93 q2-3 4-4" stroke="#3a1a0a" stroke-width="1" fill="none" stroke-linecap="round"/>
                </svg>

                {{-- Sparkles --}}
                <span class="absolute font-display italic opacity-70 select-none" style="top:-4px; right:-6px; font-size:20px;">✦</span>
                <span class="absolute font-display italic opacity-70 select-none" style="bottom:22px; left:-16px; font-size:22px;">✧</span>
            </div>

            {{-- Text --}}
            <div class="text-center">
                <h1 class="font-display font-medium text-[44px] leading-[1.02] tracking-[-0.02em]" style="font-variation-settings: 'SOFT' 100, 'opsz' 144;">
                    A very <em class="italic" style="color: #ffe0c2;">merry</em><br>unbirthday
                </h1>
                <p class="font-display italic text-[19px] leading-[1.4] opacity-92 mt-3 px-2">
                    Ogni giorno che non è il tuo compleanno, ne è uno speciale. Scopriamo quanti ne hai già.
                </p>
            </div>
        </div>

        {{-- Bottom CTA --}}
        <div class="flex flex-col items-center gap-4">
            {{-- Page dots --}}
            <div class="flex gap-2">
                <div class="w-2 h-2 rounded-full" style="background: rgba(255,255,255,.35);"></div>
                <div class="rounded-full" style="width:24px; height:7px; background: #fff7ed; border-radius:4px;"></div>
                <div class="w-2 h-2 rounded-full" style="background: rgba(255,255,255,.35);"></div>
            </div>

            <button wire:click="start"
                    class="flex items-center gap-2 font-display italic font-medium text-[19px] rounded-2xl px-7 py-3.5"
                    style="background: #fff7ed; color: #5d1f0c; box-shadow: 0 8px 20px rgba(0,0,0,.18); min-width: 180px; justify-content: center;">
                Iniziamo
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
            </button>
        </div>

    </div>
</div>
