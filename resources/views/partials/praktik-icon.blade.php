@php
    $cls = $cls ?? 'ic';
    $riMap = [
        'buzzer' => 'img/praktik/ri-buzzer.jpg',
        'btn'    => 'img/praktik/ri-btn.jpg',
        'relay'  => 'img/praktik/ri-relay.jpg',
        'pir'    => 'img/praktik/ri-pir.jpg',
        'tilt'   => 'img/praktik/ri-tilt.jpg',
        'touch'  => 'img/praktik/ri-touch.jpg',
        'vib'    => 'img/praktik/ri-vib.jpg',
        'led'    => 'img/praktik/ri-led.jpg',
        'mic'    => 'img/praktik/ri-mic.jpg',
        'res'    => 'img/praktik/ri-res.png',
        'crow'   => 'img/praktik/ri-crow.jpg',
    ];
    $imgSrc = $foto ?? ($riMap[$k] ?? null);
@endphp

@if ($k === 'button' && empty($foto))
    <span class="{{ $cls }} pair">
        <img src="{{ asset($riMap['btn']) }}" alt="{{ $alt ?? 'Tombol' }}">
        <img src="{{ asset($riMap['buzzer']) }}" alt="Buzzer">
    </span>
@elseif ($imgSrc)
    <img class="{{ $cls }}" src="{{ asset($imgSrc) }}" alt="{{ $alt ?? '' }}">
@elseif ($k === 'drv')
    <svg class="{{ $cls }}" viewBox="0 0 64 64" fill="none" stroke="#29285F" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
        <g transform="rotate(45 32 32)">
            <rect x="23" y="3" width="18" height="26" rx="9" fill="#FFBD61"/>
            <rect x="29" y="29" width="6" height="28" fill="#D5E0F8"/>
        </g>
    </svg>
@elseif ($k === 'wire')
    <svg class="{{ $cls }}" viewBox="0 0 64 64" fill="none" stroke="#29285F" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
        <path d="M10 52C10 20 54 44 54 12" stroke-width="9"/>
        <path d="M10 52C10 20 54 44 54 12" stroke="#63E3B5" stroke-width="4"/>
        <circle cx="10" cy="54" r="4" fill="#FFBD61"/>
        <circle cx="54" cy="10" r="4" fill="#FFBD61"/>
    </svg>
@endif
