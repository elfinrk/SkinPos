@props([
    'variant' => 'lockup', // lockup | mark
    'subtitle' => null,
])

@if ($variant === 'lockup')
    <div {{ $attributes->merge(['class' => 'inline-flex flex-col items-center select-none']) }}>
        <svg viewBox="0 0 228 134" class="w-48 h-auto text-[#FF0055]" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="cemamut pos">
            <text
                x="113"
                y="27"
                text-anchor="middle"
                fill="currentColor"
                font-family="Figtree, 'Plus Jakarta Sans', ui-rounded, system-ui, sans-serif"
                font-size="22"
                font-weight="700"
                letter-spacing="0.6"
            >cemamut</text>

            <!-- p -->
            <rect x="34" y="42" width="16" height="72" rx="6" fill="currentColor" />
            <circle cx="60" cy="68" r="18" stroke="currentColor" stroke-width="16" />

            <!-- o -->
            <circle cx="117" cy="68" r="18" stroke="currentColor" stroke-width="16" />

            <!-- s: clean rounded geometric glyph matching p and o weight -->
            <path
                d="M 184 52 C 179 48.5, 159 47.5, 156.5 57 C 154.5 64.5, 169 66.5, 170.5 68 C 172 69.5, 186.5 71.5, 184.5 79 C 182 88.5, 162 87.5, 157 84"
                stroke="currentColor"
                stroke-width="15"
                stroke-linecap="round"
                fill="none"
            />

            <!-- warm yellow smile arc -->
            <path d="M 59 109 Q 93 123 127 109" stroke="#F5CA28" stroke-width="10" stroke-linecap="round" fill="none" />
        </svg>

        @if ($subtitle)
            <p class="text-[#FF0055] text-[10px] font-black uppercase tracking-[0.22em] mt-1">{{ $subtitle }}</p>
        @endif
    </div>
@else
    <div {{ $attributes->merge(['class' => 'w-11 h-11 rounded-2xl bg-[#FF0055] flex items-center justify-center shadow-md shadow-rose-500/25 shrink-0 p-1.5']) }}>
        <svg viewBox="22 30 184 98" class="w-full h-full text-white" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="cemamut pos">
            <!-- p -->
            <rect x="34" y="42" width="16" height="72" rx="6" fill="currentColor" />
            <circle cx="60" cy="68" r="18" stroke="currentColor" stroke-width="16" />

            <!-- o -->
            <circle cx="117" cy="68" r="18" stroke="currentColor" stroke-width="16" />

            <!-- s -->
            <path
                d="M 184 52 C 179 48.5, 159 47.5, 156.5 57 C 154.5 64.5, 169 66.5, 170.5 68 C 172 69.5, 186.5 71.5, 184.5 79 C 182 88.5, 162 87.5, 157 84"
                stroke="currentColor"
                stroke-width="15"
                stroke-linecap="round"
                fill="none"
            />

            <!-- warm yellow smile arc -->
            <path d="M 59 109 Q 93 123 127 109" stroke="#F5CA28" stroke-width="10" stroke-linecap="round" fill="none" />
        </svg>
    </div>
@endif
