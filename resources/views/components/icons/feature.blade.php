@props(['type'])

@switch($type)

    @case('search')
        <svg {{ $attributes->merge(['class' => 'h-6 w-6']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <circle cx="11" cy="11" r="6"/>
            <path stroke-linecap="round" d="m16 16 4 4"/>
        </svg>
        @break

    @case('clock')
        <svg {{ $attributes->merge(['class' => 'h-6 w-6']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <circle cx="12" cy="12" r="8"/>
            <path stroke-linecap="round" d="M12 8v4l3 2"/>
        </svg>
        @break

    @case('chart')
        <svg {{ $attributes->merge(['class' => 'h-6 w-6']) }}
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M5 19V9M10 19V5M15 19v-7M20 19V3"/>
        </svg>
        @break

@endswitch