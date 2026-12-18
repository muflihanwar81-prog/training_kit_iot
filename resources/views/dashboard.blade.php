<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - IoT Kids | Politeknik Negeri Batam</title>
    <meta name="description"
        content="IoT Kids - Platform belajar Internet of Things untuk anak-anak. Politeknik Negeri Batam 2026.">

    <!-- Google Fonts: Fredoka (Playful, chunky, rounded) & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700;800;900&family=Nunito:wght@700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- IoT Kids Animations CSS -->
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">

    <!-- IoT Kids Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Kartu & panel IoT -->
    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">

    <!-- Gaya kartu misi (sama dengan halaman Praktik) -->
    <link rel="stylesheet" href="{{ asset('css/praktik.css') }}">
</head>

<body class="d-flex flex-column min-vh-100" id="beranda">

    <!-- ================= 1. NAVBAR / HEADER ================= -->
    @include('partials.header')


    <!-- ================= 2. HERO SECTION ================= -->
    <section class="hero text-white py-4 py-lg-5 user-select-none">
        <!-- 3 Awan Langit & Kilauan (bentuk path tunggal lembut tanpa garis tumpuk) -->
        <div class="hero-bg-clouds" aria-hidden="true">
            <svg class="hero-sky-cloud-svg c1" viewBox="0 0 180 86">
                <path d="M26 72 C14 72 6 63 8 51 C10 38 22 30 34 32 C42 15 61 7 79 11 C95 15 107 26 112 39 C121 34 134 37 141 46 C149 56 144 72 130 72 Z" />
            </svg>
            <svg class="hero-sky-cloud-svg c2" viewBox="0 0 160 76">
                <path d="M24 64 C13 64 7 55 10 45 C13 35 23 30 32 32 C39 16 56 8 73 12 C88 15 99 26 103 37 C112 33 124 36 130 44 C137 53 132 64 119 64 Z" />
            </svg>
            <svg class="hero-sky-cloud-svg c3" viewBox="0 0 195 92">
                <path d="M26 78 C14 78 6 68 9 56 C12 43 24 36 36 38 C44 19 64 9 84 13 C101 16 114 28 120 42 C131 36 147 39 156 50 C166 62 159 78 144 78 Z" />
            </svg>
            <svg class="position-absolute animate-sparkle" style="top: 32px; left: 32%; opacity:.95;" width="20" height="20" viewBox="0 0 24 24" fill="#FFBD61">
                <path d="M12 2 Q12 12 2 12 Q12 12 12 22 Q12 12 22 12 Q12 12 12 2 Z" />
            </svg>
            <svg class="position-absolute animate-sparkle" style="bottom: 132px; left: 46%; opacity:.9;" width="16" height="16" viewBox="0 0 24 24" fill="#FFBD61">
                <path d="M12 2 Q12 12 2 12 Q12 12 12 22 Q12 12 22 12 Q12 12 12 2 Z" />
            </svg>
        </div>

        <div class="container py-lg-2 position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">

                <!-- LEFT COLUMN: Badge, Ayo Main IoT!, CTA Buttons -->
                <div class="col-lg-6">
                    <div class="hero-badge mb-3">Tanpa pengalaman pun bisa!</div>

                    <div class="hero-headline-row mb-4">
                        <h1 class="hero-title">Ayo Main</h1>
                        <span class="hero-iot-box">IoT!</span>
                    </div>

                    <div class="hero-cta-buttons d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('materi') }}" class="btn-hero-orange">
                            Ayo Mulai!
                        </a>
                        <a href="{{ route('praktik.show', 1) }}" class="btn-hero-white">
                            Tonton Misi 1
                        </a>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Maskot Robot & Monitor "Halo, IoT!" (persis rancangan) -->
                <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end">
                    <div class="hero-mascot-stage">
                        <svg class="hero-mascot-svg" viewBox="0 0 470 268" fill="none"
                            xmlns="http://www.w3.org/2000/svg" aria-label="Maskot robot menyapa Halo IoT">
                            <!-- Sparkles & Stars -->
                            <path class="animate-sparkle" d="M432 42 Q432 52 422 52 Q432 52 432 62 Q432 52 442 52 Q432 52 432 42 Z"
                                fill="#FFBD61" />
                            <path class="animate-sparkle" d="M46 178 Q46 185 39 185 Q46 185 46 192 Q46 185 53 185 Q46 185 46 178 Z"
                                fill="#FFBD61" />
                            <circle cx="110" cy="84" r="4" fill="#FFBD61" />
                            <circle cx="448" cy="112" r="4.5" fill="#FFBD61" />

                            <!-- Soft cloud puff behind monitor -->
                            <ellipse cx="322" cy="202" rx="105" ry="22" fill="rgba(255,255,255,0.22)" />

                            <!-- Computer Monitor (digeser agar teks Halo, IoT! jelas penuh) -->
                            <g>
                                <!-- Stand -->
                                <rect x="286" y="184" width="44" height="22" rx="4" fill="#DCE6FF" stroke="#29285F" stroke-width="5" />
                                <rect x="259" y="201" width="98" height="12" rx="6" fill="#DCE6FF" stroke="#29285F" stroke-width="5" />
                                <!-- Outer Monitor Frame -->
                                <rect x="196" y="54" width="224" height="136" rx="22" fill="#E8EEFF" stroke="#29285F" stroke-width="6" />
                                <!-- Inner Navy Screen -->
                                <rect x="208" y="66" width="200" height="112" rx="14" fill="#29285F" />
                                <!-- Screen Text Halo, IoT!_ -->
                                <text x="308" y="128" text-anchor="middle" font-family="Fredoka, Nunito, sans-serif"
                                    font-weight="800" font-size="31" fill="#63E3B5">Halo, <tspan fill="#FFBD61">IoT!</tspan><tspan class="terminal-cursor" fill="#FFBD61">_</tspan></text>
                            </g>

                            <!-- Top-Left Floating Speech Bubble: Symmetrical Bright Lightbulb -->
                            <g class="animate-float">
                                <circle cx="192" cy="40" r="27" fill="#FFFFFF" stroke="#29285F" stroke-width="4.5" />
                                <circle cx="192" cy="40" r="19" fill="#FFF4CC" />
                                <!-- Top Light Rays -->
                                <line x1="192" y1="21" x2="192" y2="24" stroke="#FF9F1C" stroke-width="2.4" stroke-linecap="round" />
                                <line x1="177" y1="27" x2="180" y2="29" stroke="#FF9F1C" stroke-width="2.4" stroke-linecap="round" />
                                <line x1="207" y1="27" x2="204" y2="29" stroke="#FF9F1C" stroke-width="2.4" stroke-linecap="round" />
                                <!-- Lightbulb Glass -->
                                <path d="M185 48 C185 44, 181 42, 181 36.5 A11 11 0 1 1 203 36.5 C203 42, 199 44, 199 48 Z"
                                    fill="#FFD43B" stroke="#29285F" stroke-width="2.6" stroke-linejoin="round" />
                                <!-- Filament & Shine -->
                                <path d="M188 38 Q192 42 196 38" stroke="#29285F" stroke-width="2" stroke-linecap="round" fill="none" />
                                <path d="M186 31 A6 6 0 0 1 190 28" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" fill="none" />
                                <!-- Bulb Base -->
                                <rect x="186.5" y="48" width="11" height="4.5" rx="2" fill="#8DB4FF" stroke="#29285F" stroke-width="2.2" />
                                <rect x="188.5" y="52.5" width="7" height="3.5" rx="1.7" fill="#29285F" />
                            </g>

                            <!-- Bottom-Right Floating Speech Bubble: Speaker -->
                            <g class="animate-float-alt">
                                <path d="M408 162 A27 27 0 1 1 384 199 L374 205 L381 190 A27 27 0 0 1 408 162 Z"
                                    fill="#FFFFFF" stroke="#29285F" stroke-width="4.5" stroke-linejoin="round" />
                                <polygon points="403,178 394,184 389,184 389,194 394,194 403,200" fill="#8DB4FF"
                                    stroke="#29285F" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M410 183a8 8 0 0 1 0 12" stroke="#29285F" stroke-width="2.5" stroke-linecap="round" />
                                <path d="M416 179a14 14 0 0 1 0 20" stroke="#29285F" stroke-width="2.5" stroke-linecap="round" />
                            </g>

                            <!-- Cute Standing Chibi Robot holding Magic Wand -->
                            <g class="animate-float">
                                <!-- Feet -->
                                <rect x="88" y="216" width="22" height="14" rx="7" fill="#4672B8" stroke="#29285F" stroke-width="4.5" />
                                <rect x="120" y="216" width="22" height="14" rx="7" fill="#4672B8" stroke="#29285F" stroke-width="4.5" />
                                <!-- Left Arm -->
                                <path d="M81 178 Q64 186 68 198" stroke="#29285F" stroke-width="6" stroke-linecap="round" fill="none" />
                                <circle cx="68" cy="200" r="6" fill="#DCE6FF" stroke="#29285F" stroke-width="3.5" />
                                <!-- Body -->
                                <rect x="82" y="168" width="66" height="50" rx="18" fill="#E8EEFF" stroke="#29285F" stroke-width="5" />
                                <rect x="98" y="180" width="34" height="24" rx="8" fill="#8DB4FF" stroke="#29285F" stroke-width="3.5" />
                                <circle cx="115" cy="192" r="5" fill="#FFBD61" />
                                <!-- Right Arm holding Magic Wand -->
                                <path d="M148 176 Q172 168 182 154" stroke="#29285F" stroke-width="6" stroke-linecap="round" fill="none" />
                                <circle cx="183" cy="152" r="6" fill="#DCE6FF" stroke="#29285F" stroke-width="3.5" />
                                <!-- Wand -->
                                <line x1="184" y1="150" x2="208" y2="128" stroke="#29285F" stroke-width="5" stroke-linecap="round" />
                                <polygon points="211,113 214,121 222,122 216,127 218,135 211,130 204,135 206,127 200,122 208,121"
                                    fill="#FFD43B" stroke="#29285F" stroke-width="2.5" stroke-linejoin="round" />
                                <!-- Antenna -->
                                <line x1="115" y1="84" x2="115" y2="96" stroke="#29285F" stroke-width="4.5" stroke-linecap="round" />
                                <circle cx="115" cy="80" r="6.5" fill="#FFBD61" stroke="#29285F" stroke-width="3.5" />
                                <!-- Ears -->
                                <rect x="58" y="120" width="12" height="26" rx="6" fill="#FFBD61" stroke="#29285F" stroke-width="4" />
                                <rect x="160" y="120" width="12" height="26" rx="6" fill="#FFBD61" stroke="#29285F" stroke-width="4" />
                                <!-- Head -->
                                <rect x="67" y="96" width="96" height="74" rx="30" fill="#7FB5FF" stroke="#29285F" stroke-width="5.5" />
                                <!-- Screen Face -->
                                <rect x="81" y="110" width="68" height="46" rx="16" fill="#29285F" />
                                <!-- Cute Happy Eyes & Smile -->
                                <g class="robot-eyes">
                                    <path d="M95 131 Q101 123 107 131" stroke="#63E3B5" stroke-width="4" stroke-linecap="round" fill="none" />
                                    <path d="M123 131 Q129 123 135 131" stroke="#63E3B5" stroke-width="4" stroke-linecap="round" fill="none" />
                                </g>
                                <path d="M107 141 Q115 148 123 141" stroke="#63E3B5" stroke-width="3.5" stroke-linecap="round" fill="none" />
                            </g>
                        </svg>
                    </div>
                </div>

            </div>
        </div>

        <!-- Pembatas Awan Gumpal Bergelombang (2 lapis menyatu halus tanpa terpotong) -->
        <div class="hero-cloud-trim" aria-hidden="true">
            <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                <!-- Lapisan belakang biru lembut bergelombang -->
                <path fill="rgba(196, 220, 255, 0.56)"
                    d="M0,48 A56,42 0 0,1 86,36 A64,46 0 0,1 190,46 A54,38 0 0,1 286,62 A48,34 0 0,1 372,78 A44,30 0 0,1 452,92 A48,34 0 0,1 540,86 A56,40 0 0,1 638,70 A62,44 0 0,1 746,48 A68,48 0 0,1 866,34 A62,44 0 0,1 974,48 A52,38 0 0,1 1066,64 A58,42 0 0,1 1168,48 A66,46 0 0,1 1286,30 A68,48 0 0,1 1404,24 A48,38 0 0,1 1440,36 L1440,160 L0,160 Z" />
                <!-- Lapisan depan putih #F4F7FF bergelombang rapi -->
                <path fill="#F4F7FF"
                    d="M0,70 A52,38 0 0,1 78,60 A58,44 0 0,1 174,72 A50,36 0 0,1 262,88 A46,34 0 0,1 346,104 A44,30 0 0,1 428,116 A46,32 0 0,1 514,108 A54,38 0 0,1 610,92 A60,42 0 0,1 716,74 A64,46 0 0,1 830,60 A58,42 0 0,1 934,74 A50,36 0 0,1 1024,90 A54,40 0 0,1 1122,74 A60,44 0 0,1 1230,58 A66,46 0 0,1 1348,46 A58,42 0 0,1 1440,56 L1440,160 L0,160 Z" />
            </svg>
        </div>
    </section>

    <!-- ================= 3. IoT ADA DI SEKITAR KITA ================= -->
    <section id="materi">
        <div class="container">
            <div class="panel-iot-bg">

                <!-- Overlapping Pill Header with Twinkling Star Sparkles (tanpa bulat hitam) -->
                <div class="panel-pill-wrap">
                    <div class="panel-pill-header">
                        <span class="pill-sparkle-group" aria-hidden="true">
                            <svg width="30" height="28" viewBox="0 0 30 28" fill="none">
                                <path class="pill-sparkle-big"
                                    d="M12 2 Q12 12 2 12 Q12 12 12 22 Q12 12 22 12 Q12 12 12 2 Z"
                                    fill="#FFBD61" />
                                <path class="pill-sparkle-sm"
                                    d="M24 14 Q24 20 18 20 Q24 20 24 26 Q24 20 30 20 Q24 20 24 14 Z"
                                    fill="#2F6BFF" />
                            </svg>
                        </span>
                        <span class="pill-title">IoT Ada di Sekitar Kita!</span>
                        <span class="pill-sparkle-group" aria-hidden="true">
                            <svg width="30" height="28" viewBox="0 0 30 28" fill="none">
                                <path class="pill-sparkle-big"
                                    d="M18 2 Q18 12 8 12 Q18 12 18 22 Q18 12 28 12 Q18 12 18 2 Z"
                                    fill="#FFBD61" />
                                <path class="pill-sparkle-sm"
                                    d="M6 14 Q6 20 0 20 Q6 20 6 26 Q6 20 12 20 Q6 20 6 14 Z"
                                    fill="#FF777D" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Main Grid: Robot Mascot on Left + 3 Interactive Simulator Cards on Right -->
                <div class="row align-items-center g-4">

                    <!-- Left: Cute Waving Robot & Speech Bubble -->
                    <div class="col-lg-3 d-flex flex-column align-items-center">
                        <div class="iot-robot-bubble" id="iot-robot-bubble">
                            Klik alatnya untuk coba!
                        </div>
                        <div class="animate-float position-relative" style="max-width: 190px; width: 100%;">
                            <svg width="100%" height="auto" viewBox="0 0 180 175" fill="none"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <!-- Antenna -->
                                <line x1="90" y1="22" x2="90" y2="38" stroke="#29285F" stroke-width="5" stroke-linecap="round" />
                                <circle cx="90" cy="17" r="7" fill="#FFBD61" stroke="#29285F" stroke-width="4" />

                                <!-- Robot Head -->
                                <rect x="38" y="38" width="104" height="72" rx="28" fill="#8DB4FF" stroke="#29285F" stroke-width="5.5" />
                                <rect x="52" y="52" width="76" height="44" rx="16" fill="#29285F" />
                                <g class="robot-eyes">
                                    <circle cx="72" cy="72" r="6.5" fill="#63E3B5" />
                                    <circle cx="108" cy="72" r="6.5" fill="#63E3B5" />
                                </g>
                                <path d="M 80 84 Q 90 92 100 84" stroke="#63E3B5" stroke-width="3.5" stroke-linecap="round" fill="none" />

                                <!-- Ears -->
                                <rect x="27" y="60" width="11" height="26" rx="5" fill="#FFBD61" stroke="#29285F" stroke-width="4" />
                                <rect x="142" y="60" width="11" height="26" rx="5" fill="#FFBD61" stroke="#29285F" stroke-width="4" />

                                <!-- Body -->
                                <rect x="52" y="114" width="76" height="38" rx="14" fill="#fff" stroke="#29285F" stroke-width="5" />
                                <circle cx="90" cy="133" r="8" fill="#FFBD61" stroke="#29285F" stroke-width="3" />

                                <!-- Left Arm & Right Pointing Arm -->
                                <path d="M 50 124 Q 32 130 34 142" stroke="#29285F" stroke-width="6" stroke-linecap="round" fill="none" />
                                <path d="M 130 124 Q 154 114 162 96" stroke="#29285F" stroke-width="6" stroke-linecap="round" fill="none" />
                                <circle cx="163" cy="94" r="6" fill="#FFBD61" stroke="#29285F" stroke-width="3.5" />

                                <!-- Feet -->
                                <rect x="62" y="152" width="20" height="12" rx="6" fill="#29285F" />
                                <rect x="98" y="152" width="20" height="12" rx="6" fill="#29285F" />
                            </svg>
                        </div>
                    </div>

                    <!-- Right: 3 Interactive Mini-Simulator Cards -->
                    <div class="col-lg-9">
                        <div class="row g-3">

                            <!-- Card 1: Lampu Otomatis -->
                            <div class="col-12 col-sm-4">
                                <button type="button" class="iot-sim-card" data-sim="lampu" aria-pressed="false">
                                    <div class="iot-sim-stage">
                                        <svg width="108" height="84" viewBox="0 0 110 92" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <rect x="49" y="2" width="12" height="6" rx="2" fill="#29285F" />
                                            <line x1="55" y1="8" x2="55" y2="23" stroke="#29285F" stroke-width="3" />
                                            <path d="M 35 42 L 49 23 L 61 23 L 75 42 Z" fill="#FFBD61"
                                                stroke="#29285F" stroke-width="3.2" stroke-linejoin="round" />
                                            <ellipse cx="55" cy="42" rx="20" ry="4" fill="#FFBD61" stroke="#29285F"
                                                stroke-width="3" />
                                            <circle class="lamp-bulb-glass" cx="55" cy="52" r="9.5" stroke="#29285F"
                                                stroke-width="3" />
                                            <g class="lamp-rays" style="transform-origin: 55px 52px;">
                                                <line x1="25" y1="52" x2="34" y2="52" stroke="#FF9F1C"
                                                    stroke-width="3.5" stroke-linecap="round" />
                                                <line x1="76" y1="52" x2="85" y2="52" stroke="#FF9F1C"
                                                    stroke-width="3.5" stroke-linecap="round" />
                                                <line x1="34" y1="68" x2="41" y2="62" stroke="#FF9F1C"
                                                    stroke-width="3.5" stroke-linecap="round" />
                                                <line x1="76" y1="68" x2="69" y2="62" stroke="#FF9F1C"
                                                    stroke-width="3.5" stroke-linecap="round" />
                                                <line x1="55" y1="70" x2="55" y2="80" stroke="#FF9F1C"
                                                    stroke-width="3.5" stroke-linecap="round" />
                                            </g>
                                        </svg>
                                    </div>

                                    <div class="iot-sim-title">
                                        Lampu<br>Otomatis
                                    </div>

                                    <span class="iot-sim-coba btn-lampu">
                                        <span class="iot-sim-btn-text">Coba</span>
                                    </span>
                                </button>
                            </div>

                            <!-- Card 2: Pintu Otomatis -->
                            <div class="col-12 col-sm-4">
                                <button type="button" class="iot-sim-card" data-sim="pintu" aria-pressed="false">
                                    <div class="iot-sim-stage">
                                        <svg width="114" height="84" viewBox="0 0 120 92" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <rect x="24" y="10" width="72" height="11" rx="4" fill="#29285F" />
                                            <circle class="door-sensor-led" cx="60" cy="15.5" r="3.2" />
                                            <rect x="30" y="23" width="60" height="58" rx="4" fill="#FFF7DA"
                                                stroke="#29285F" stroke-width="2.5" />
                                            <text class="door-welcome" x="60" y="57" text-anchor="middle"
                                                font-family="Fredoka, Nunito, sans-serif" font-weight="800"
                                                font-size="12" fill="#1FB88A">Masuk!</text>
                                            <rect class="door-left" x="30" y="23" width="29" height="58"
                                                fill="#8DB4FF" stroke="#29285F" stroke-width="3" />
                                            <rect class="door-right" x="61" y="23" width="29" height="58"
                                                fill="#8DB4FF" stroke="#29285F" stroke-width="3" />
                                            <line x1="14" y1="81" x2="106" y2="81" stroke="#29285F"
                                                stroke-width="3" stroke-linecap="round" />
                                        </svg>
                                    </div>

                                    <div class="iot-sim-title">
                                        Pintu<br>Otomatis
                                    </div>

                                    <span class="iot-sim-coba btn-pintu">
                                        <span class="iot-sim-btn-text">Coba</span>
                                    </span>
                                </button>
                            </div>

                            <!-- Card 3: Alarm Otomatis -->
                            <div class="col-12 col-sm-4">
                                <button type="button" class="iot-sim-card" data-sim="alarm" aria-pressed="false">
                                    <div class="iot-sim-stage">
                                        <svg width="108" height="84" viewBox="0 0 110 92" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <g class="alarm-waves" style="transform-origin: 55px 52px;">
                                                <line x1="55" y1="10" x2="55" y2="18" stroke="#FF4D58"
                                                    stroke-width="3.2" stroke-linecap="round" />
                                                <line x1="36" y1="16" x2="42" y2="23" stroke="#FF4D58"
                                                    stroke-width="3.2" stroke-linecap="round" />
                                                <line x1="74" y1="16" x2="68" y2="23" stroke="#FF4D58"
                                                    stroke-width="3.2" stroke-linecap="round" />
                                                <path d="M 27 36 Q 19 48 27 60" stroke="#29285F" stroke-width="3.5"
                                                    stroke-linecap="round" fill="none" />
                                                <path d="M 83 36 Q 91 48 83 60" stroke="#29285F" stroke-width="3.5"
                                                    stroke-linecap="round" fill="none" />
                                            </g>
                                            <path class="alarm-dome" d="M 38 64 C 38 34 72 34 72 64 Z"
                                                stroke="#29285F" stroke-width="3.5" />
                                            <ellipse cx="49" cy="48" rx="3" ry="6" fill="#fff" opacity="0.65"
                                                transform="rotate(-18 49 48)" />
                                            <rect x="33" y="64" width="44" height="10" rx="4" fill="#29285F" />
                                        </svg>
                                    </div>

                                    <div class="iot-sim-title">
                                        Alarm<br>Otomatis
                                    </div>

                                    <span class="iot-sim-coba btn-alarm">
                                        <span class="iot-sim-btn-text">Coba</span>
                                    </span>
                                </button>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ================= 3B. KENALAN SAMA KOPER CROWPI! (VISUAL & RINGKAS) ================= -->
    @php
        $allMisi = config('misi', []);
    @endphp
    <section class="crowpi-intro-section" id="tentang-crowpi">
        <div class="container">
            <div class="crowpi-intro-panel">
                <div class="row align-items-center g-4 g-lg-5">

                    <!-- Kolom Kiri: Gambar Asli Koper CrowPi -->
                    <div class="col-lg-5">
                        <div class="crowpi-photo-stage">
                            <div class="crowpi-photo-card">
                                <div class="crowpi-photo-topbar">
                                    <div class="crowpi-photo-dots" aria-hidden="true">
                                        <span style="background:#FFBD61;"></span>
                                        <span style="background:#FF777D;"></span>
                                        <span style="background:#63E3B5;"></span>
                                    </div>
                                    <span class="crowpi-photo-tag">Kit CrowPi</span>
                                </div>
                                <div class="crowpi-photo-frame">
                                    <img src="{{ asset('img/materi/crowpi-koper.jpg') }}"
                                        alt="Foto koper kit CrowPi dengan layar Scratch"
                                        class="crowpi-photo-img">
                                </div>
                            </div>
                            <span class="crowpi-sticker animate-float-alt">⚡ Siap Dicoba!</span>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pembuka Seru, Minim Teks & Ikon Fitur CrowPi -->
                    <div class="col-lg-7">
                        <span class="crowpi-eyebrow">✨ Alat Praktikmu di Sekolah</span>
                        <h2 class="crowpi-showcase-title">Ini Dia Koper Ajaib CrowPi!</h2>
                        <p class="crowpi-showcase-sub">
                            Layar, sensor, dan lampu jadi satu di koper ini — tinggal susun blok Scratch!
                        </p>

                        <div class="crowpi-chips-row">
                            <button type="button" class="crowpi-mini-chip is-active" data-crowpi-step="koper">
                                <span class="crowpi-mini-emoji" style="background:#FFBD61;">🖥️</span>
                                <span class="crowpi-mini-label">Ada Layar Scratch</span>
                            </button>

                            <button type="button" class="crowpi-mini-chip" data-crowpi-step="sensor">
                                <span class="crowpi-mini-emoji" style="background:#8DB4FF;">👀</span>
                                <span class="crowpi-mini-label">Banyak Sensor</span>
                            </button>

                            <button type="button" class="crowpi-mini-chip" data-crowpi-step="aksi">
                                <span class="crowpi-mini-emoji" style="background:#63E3B5;">🔔</span>
                                <span class="crowpi-mini-label">Langsung Bunyi!</span>
                            </button>
                        </div>

                        <div class="crowpi-mini-fact" id="crowpi-guide-fact-text">
                            🎒 Tanpa ribet pasang kabel — langsung siap dipakai belajar!
                        </div>

                        <a href="{{ route('materi.show', 'kenal-crowpi') }}" class="btn-kenal-crowpi">
                            <span>Kenalan dengan CrowPi!</span>
                            <span class="btn-pill-arrow" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ================= 4. VIDEO PRAKTIK SECTION ================= -->
    @php
        $featuredMisi = collect($allMisi)->whereIn('id', [1, 5, 6])->values()->all();
        $cardColors = ['#8DB4FF', '#FFBD61', '#FF777D'];
    @endphp
    <section class="py-4 py-lg-5" id="praktik">
        <div class="container">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <h2 class="mb-0"
                    style="color: var(--c-navy); font-weight: 900; font-size: clamp(28px, 4vw, 36px); letter-spacing: -0.5px;">
                    Video Praktik ✨
                </h2>

                <a href="{{ route('praktik') }}" class="btn-lihat-semua">
                    <span>Lihat Semua Misi</span>
                    <span class="btn-pill-arrow" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>

            <div class="pr-app pr-home-preview">
                <div class="mw">
                    <svg class="road" viewBox="0 0 1000 260" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M-20 135 C 240 65, 420 205, 580 135 S 860 75, 1020 135" fill="none"
                            stroke="#D9E5FF" stroke-width="5" stroke-dasharray="10 14" stroke-linecap="round"
                            vector-effect="non-scaling-stroke" />
                    </svg>

                    <div class="mg">
                        @foreach ($featuredMisi as $item)
                            @php $c = $cardColors[$loop->index % 3]; @endphp
                            <a class="mt" href="{{ route('praktik.show', $item['id']) }}"
                                data-misi="{{ $item['id'] }}" style="--tc: {{ $c }}">
                                <span class="go" hidden>Mulai di sini!</span>
                                <svg class="nb" viewBox="0 0 48 48" aria-hidden="true">
                                    <polygon
                                        points="24,3 30,17 45,18 34,28 37,43 24,35 11,43 14,28 3,18 18,17"
                                        fill="{{ $c }}" stroke="#29285F" stroke-width="3"
                                        stroke-linejoin="round" />
                                    <text x="24" y="31" text-anchor="middle" font-size="19" font-weight="800"
                                        font-family="Fredoka,Nunito,sans-serif" fill="#29285F">{{ $item['id'] }}</text>
                                </svg>
                                @include('partials.praktik-icon', ['k' => $item['k'], 'alt' => $item['judul']])
                                <h3>{{ $item['judul'] }}</h3>
                                <div class="st"><b>★</b><b>★</b><b>★</b></div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('partials.footer')


    <!-- ================= TOAST NOTIFICATION ================= -->
    <div id="toast" class="toast-iot">
        <span id="toast-icon">✨</span>
        <span id="toast-message">Pesan IoT Kids</span>
    </div>


    <!-- ================= SCRIPTS ================= -->
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/praktik.js') }}"></script>

    <script>
        // Toast Function
        let toastTimer;
        function showToast(message) {
            const t = document.getElementById('toast');
            document.getElementById('toast-message').textContent = message;
            clearTimeout(toastTimer);
            t.classList.add('show');
            toastTimer = setTimeout(() => t.classList.remove('show'), 3200);
        }

        // Simulator Interaktif "IoT Ada di Sekitar Kita!"
        (function () {
            const bubble = document.getElementById('iot-robot-bubble');
            const cards = document.querySelectorAll('.iot-sim-card');
            let audioCtx = null;
            let alarmInterval = null;
            let alarmAutoStop = null;

            function getAudio() {
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (!Ctx) return null;
                if (!audioCtx) audioCtx = new Ctx();
                if (audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
                return audioCtx;
            }

            function playTone(freq, duration, type = 'sine', delay = 0) {
                const ctx = getAudio();
                if (!ctx) return;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                const start = ctx.currentTime + delay;
                osc.type = type;
                osc.frequency.setValueAtTime(freq, start);
                gain.gain.setValueAtTime(0.08, start);
                gain.gain.exponentialRampToValueAtTime(0.001, start + duration);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(start);
                osc.stop(start + duration);
            }

            function stopAlarmAudio() {
                clearInterval(alarmInterval);
                clearTimeout(alarmAutoStop);
                alarmInterval = null;
                alarmAutoStop = null;
            }

            function startAlarmAudio() {
                stopAlarmAudio();
                let high = true;
                const beep = () => {
                    playTone(high ? 880 : 660, 0.16, 'triangle', 0);
                    high = !high;
                };
                beep();
                alarmInterval = setInterval(beep, 220);
                // Matikan bunyi otomatis setelah 4,5 detik agar nyaman didengar
                alarmAutoStop = setTimeout(() => {
                    const alarmCard = document.querySelector('.iot-sim-card[data-sim="alarm"]');
                    if (alarmCard && alarmCard.classList.contains('is-ringing')) {
                        toggleAlarm(alarmCard, true);
                    }
                }, 4500);
            }

            function toggleLampu(card) {
                const on = card.classList.toggle('is-on');
                card.setAttribute('aria-pressed', String(on));
                card.querySelector('.iot-sim-btn-text').textContent = on ? 'Nyala! ✔' : 'Coba';
                if (on) {
                    playTone(523.25, 0.12, 'sine', 0);
                    playTone(783.99, 0.18, 'sine', 0.09);
                    bubble.textContent = 'Wah terang! Sensor cahaya menyalakan lampu saat gelap.';
                    showToast('💡 Lampu Otomatis menyala! Klik lagi untuk mematikan.');
                } else {
                    playTone(440, 0.12, 'sine', 0);
                    bubble.textContent = 'Lampu sudah dimatikan untuk menghemat listrik!';
                    showToast('🌙 Lampu Otomatis mati. Hemat energi!');
                }
            }

            function togglePintu(card) {
                const open = card.classList.toggle('is-open');
                card.setAttribute('aria-pressed', String(open));
                card.querySelector('.iot-sim-btn-text').textContent = open ? 'Terbuka! ✔' : 'Coba';
                if (open) {
                    playTone(440, 0.1, 'sine', 0);
                    playTone(659.25, 0.2, 'sine', 0.08);
                    bubble.textContent = 'Silakan masuk! Sensor gerak membuka pintu otomatis.';
                    showToast('🚪 Pintu Otomatis terbuka! Sensor gerak mendeteksi kamu.');
                } else {
                    playTone(587.33, 0.1, 'sine', 0);
                    playTone(392.00, 0.16, 'sine', 0.08);
                    bubble.textContent = 'Klek! Pintu menutup lagi saat tidak ada orang.';
                    showToast('🚪 Pintu Otomatis tertutup kembali!');
                }
            }

            function toggleAlarm(card, autoTimeout = false) {
                const ringing = card.classList.toggle('is-ringing');
                card.setAttribute('aria-pressed', String(ringing));
                card.querySelector('.iot-sim-btn-text').textContent = ringing ? 'Bunyi! 🔊' : 'Coba';
                if (ringing) {
                    startAlarmAudio();
                    bubble.textContent = 'Ngiung-ngiung! Buzzer memberi tanda bahaya!';
                    showToast('🚨 Alarm Otomatis berbunyi! Klik lagi untuk mematikan.');
                } else {
                    stopAlarmAudio();
                    bubble.textContent = autoTimeout
                        ? 'Alarm berhenti otomatis. Rumah kembali aman!'
                        : 'Fiuuh! Alarm dimatikan dan kembali siaga.';
                    showToast('🛡️ Alarm Otomatis kembali siaga.');
                }
            }

            cards.forEach((card) => {
                card.addEventListener('click', () => {
                    const kind = card.dataset.sim;
                    if (kind === 'lampu') toggleLampu(card);
                    else if (kind === 'pintu') togglePintu(card);
                    else if (kind === 'alarm') toggleAlarm(card);
                });
            });

            // Interaktif Chip Showcase CrowPi
            const crowpiFacts = {
                koper: '🎒 Tanpa ribet pasang kabel — langsung siap dipakai belajar!',
                sensor: '👀 Punya sensor gerak, sentuh, miring, & suara seperti mata alat IoT!',
                aksi: '🔔 Susun blok Scratch di layar, langsung bunyikan buzzer atau nyalakan lampu!'
            };
            const crowpiCards = document.querySelectorAll('.crowpi-mini-chip');
            const crowpiFactText = document.getElementById('crowpi-guide-fact-text');
            crowpiCards.forEach((btn) => {
                btn.addEventListener('click', () => {
                    crowpiCards.forEach((c) => c.classList.remove('is-active'));
                    btn.classList.add('is-active');
                    const key = btn.dataset.crowpiStep;
                    if (crowpiFactText && crowpiFacts[key]) {
                        crowpiFactText.textContent = crowpiFacts[key];
                    }
                    playTone(key === 'koper' ? 523.25 : (key === 'sensor' ? 659.25 : 783.99), 0.14, 'sine', 0);
                });
            });

            // Sinkronisasi bintang kartu Video Praktik dengan progress di halaman Praktik
            if (window.IoTPraktik) {
                const st = window.IoTPraktik.loadStars();
                let doneCount = 0;
                const totalAll = {{ count($allMisi) }};
                let allTotalStars = 0;
                for (let i = 1; i <= totalAll; i++) {
                    allTotalStars += window.IoTPraktik.countStars(st, i);
                }
                const homeCount = document.getElementById('home-star-count');
                if (homeCount) homeCount.textContent = String(allTotalStars);

                document.querySelectorAll('#praktik .mt').forEach((card) => {
                    const id = +card.dataset.misi;
                    const arr = window.IoTPraktik.getStars(st, id);
                    const n = arr.reduce((a, b) => a + b, 0);
                    card.querySelectorAll('.st b').forEach((b, idx) => b.classList.toggle('on', !!arr[idx]));
                    if (n === 3) {
                        card.classList.add('fin');
                        doneCount++;
                    }
                });
            }
        })();
    </script>
</body>

</html>