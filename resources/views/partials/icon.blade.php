{{-- Inline SVG icons, so no icon library is needed --}}
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('dashboard')
            <path d="M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z"/>
            @break
        @case('room')
            <path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>
            @break
        @case('guest')
            <circle cx="12" cy="8" r="4"/><path d="M4 20c1-4 4-6 8-6s7 2 8 6"/>
            @break
        @case('booking')
            <path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4"/>
            @break
        @case('available')
            <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
            @break
        @case('occupied')
            <circle cx="8" cy="15" r="4"/><path d="m11 12 8-8M16 7l3 3"/>
            @break
        @case('view')
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('edit')
            <path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/>
            @break
        @case('delete')
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>
            @break
    @endswitch
</svg>
