{{-- Anneaux entrelacés (stroke-dessin animable) --}}
<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => 'invitation-rings-icon']) }}>
    <ellipse
        class="ring-a"
        cx="30"
        cy="40"
        rx="16"
        ry="24"
        transform="rotate(-18 30 40)"
        stroke="currentColor"
        stroke-width="2.2"
        stroke-linecap="round"
    />
    <ellipse
        class="ring-b"
        cx="50"
        cy="40"
        rx="16"
        ry="24"
        transform="rotate(18 50 40)"
        stroke="currentColor"
        stroke-width="2.2"
        stroke-linecap="round"
    />
</svg>
