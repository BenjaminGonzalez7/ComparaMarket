@props(['type'])

@switch($type)

    @case('basket')
        <svg {{ $attributes->merge(['class' => 'h-9 w-9']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 10h18l-1.5 10h-15L3 10Z"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M7 10 9 4h6l2 6"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 14h.01M12 14h.01M16 14h.01"/>
        </svg>
        @break

    @case('drink')
        <svg {{ $attributes->merge(['class' => 'h-9 w-9']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M7 4h10l-1 16H8L7 4Z"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 8h6"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M10 2h4"/>
        </svg>
        @break

    @case('milk')
        <svg {{ $attributes->merge(['class' => 'h-9 w-9']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M7 5h10l1 15H6L7 5Z"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 5V3h6v2"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 9h8"/>
        </svg>
        @break

    @case('snacks')
        <svg {{ $attributes->merge(['class' => 'h-9 w-9']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M6 7h12l-1 13H7L6 7Z"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 7c0-2 1-3 4-3s4 1 4 3"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 11v5M12 10v7M15 11v5"/>
        </svg>
        @break

@endswitch