{{-- Hotel illustration, used on the landing and login pages --}}
@php($litWindows = [1, 2, 4, 7, 8, 11, 13, 14])
<svg class="hotel-art" viewBox="0 0 480 400" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
    <rect width="480" height="400" fill="#1f4d41"/>
    <circle cx="358" cy="70" r="30" fill="#f4e6bd"/>
    <path d="M0 330V250h54v-34h46v48h40v66zM340 330v-86h44v-30h52v44h44v72z" fill="#2b6656"/>

    {{-- Building --}}
    <rect x="120" y="96" width="240" height="244" fill="#f5f2e8"/>
    <rect x="108" y="84" width="264" height="14" fill="#d9d3bf"/>
    <rect x="184" y="46" width="112" height="30" fill="#f4c866"/>
    <path d="M200 76v8M280 76v8" stroke="#d9d3bf" stroke-width="4"/>
    <text x="240" y="67" text-anchor="middle" font-size="17" font-weight="700" letter-spacing="4" fill="#1f4d41">HOTEL</text>

    {{-- Three floors with five windows each --}}
    @for ($i = 0; $i < 15; $i++)
        <rect x="{{ 138 + ($i % 5) * 43 }}" y="{{ 116 + intdiv($i, 5) * 50 }}" width="30" height="34"
              fill="{{ in_array($i, $litWindows) ? '#f4c866' : '#8fb0a5' }}"/>
    @endfor

    {{-- Entrance --}}
    <rect x="206" y="278" width="68" height="62" fill="#2b6656"/>
    <path d="M240 278v62" stroke="#f5f2e8" stroke-width="3"/>
    <path d="M194 278h92l-8-14h-76z" fill="#c0533f"/>
    <rect x="138" y="284" width="46" height="34" fill="#f4c866"/>
    <rect x="296" y="284" width="46" height="34" fill="#f4c866"/>

    {{-- Trees and ground --}}
    <path d="M78 340v-34M402 340v-34" stroke="#d9d3bf" stroke-width="5"/>
    <ellipse cx="78" cy="284" rx="22" ry="32" fill="#4c8a77"/>
    <ellipse cx="402" cy="284" rx="22" ry="32" fill="#4c8a77"/>
    <rect y="340" width="480" height="60" fill="#173b32"/>
</svg>
