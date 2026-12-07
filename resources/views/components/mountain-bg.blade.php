@props([
    'variant' => 'hero',
])

@if ($variant === 'hero')
    <div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-x-0 bottom-0 z-0 select-none']) }} aria-hidden="true">
        <svg class="w-full h-[clamp(140px,26vw,320px)]" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice" fill="none">
            <path data-parallax="0.04" fill="#8DB7BE" fill-opacity=".55"
                  class="dark:fill-[#12303D] dark:[fill-opacity:.9]"
                  d="M0 220 120 160 240 210 360 120 480 190 600 110 720 180 840 130 960 200 1080 140 1200 190 1320 150 1440 200V320H0Z" />
            <path data-parallax="0.08" fill="#43A47C" fill-opacity=".45"
                  class="dark:fill-[#1A4356] dark:[fill-opacity:.95]"
                  d="M0 260 160 200 280 240 420 170 560 235 700 180 860 245 1000 195 1140 250 1300 205 1440 255V320H0Z" />
            <g data-parallax="0.14" fill="#0F3D2E" fill-opacity=".85" class="dark:fill-[#06141C] dark:[fill-opacity:.95]">
                <path d="M0 300 180 255 340 290 520 240 700 295 880 250 1060 300 1240 260 1440 300V320H0Z" />
                <path d="M120 300h7l6-20 6 20h7l-9-26-7 10-7-10z" />
                <path d="M150 302h6l5-16 5 16h6l-8-21-5 8-6-8z" />
                <path d="M640 300h7l6-20 6 20h7l-9-26-7 10-7-10z" />
                <path d="M678 303h6l5-16 5 16h6l-8-21-5 8-6-8z" />
                <path d="M1150 300h7l6-20 6 20h7l-9-26-7 10-7-10z" />
            </g>
        </svg>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-x-0 bottom-0 z-0 select-none']) }} aria-hidden="true">
        <svg class="w-full h-32 sm:h-44" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice" fill="none">
            <path data-parallax="0.05" fill="#8DB7BE" fill-opacity=".35"
                  class="dark:fill-[#12303D] dark:[fill-opacity:.7]"
                  d="M0 220 160 170 320 220 480 150 640 215 800 160 960 220 1120 165 1280 215 1440 175V320H0Z" />
            <path data-parallax="0.1" fill="#0F3D2E" fill-opacity=".7"
                  class="dark:fill-[#06141C] dark:[fill-opacity:.9]"
                  d="M0 275 200 240 400 280 620 235 820 285 1020 245 1240 290 1440 255V320H0Z" />
        </svg>
    </div>
@endif
