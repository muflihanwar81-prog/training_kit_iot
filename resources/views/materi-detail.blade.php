<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $materi['judul'] }} - Materi IoT Kids</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700;800;900&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">
</head>

<body class="d-flex flex-column min-vh-100" id="materi-detail-page">

    @include('partials.header')

    <main class="materi-main detail-main">
        <div class="container detail-wrap">

            {{-- 1. Bagian Atas: Tombol Kembali & Info Level --}}
            <div class="detail-topbar">
                <a href="{{ route('materi') }}" class="btn-back-map">
                    <span aria-hidden="true">←</span> Kembali ke Peta Level
                </a>
                <div class="detail-level-info">
                    <span class="detail-level-pill">Level {{ $levelNumber ?? 1 }} dari {{ $totalLevels ?? 6 }}</span>
                    <span class="level-status status-active" id="detailStatusBadge">Sedang Dipelajari</span>
                </div>
            </div>

            @if ($sebelumnya && $materi['slug'] !== 'saklar-crowpi')
                <div class="detail-card level-lock-guard" id="levelLockGuard" hidden>
                    <h2>🔒 Level {{ $levelNumber ?? '' }} Masih Terkunci</h2>
                    <p class="materi-teks">Selesaikan dulu materi sebelumnya (<strong>{{ $sebelumnya['judul'] }}</strong>) agar kamu siap belajar materi ini ya!</p>
                    <div class="level-guard-actions">
                        <a href="{{ route('materi.show', $sebelumnya['slug']) }}" class="btn-nav btn-nav-next">Buka {{ $sebelumnya['judul'] }} →</a>
                        <a href="{{ route('materi') }}" class="btn-nav">← Kembali ke Peta Level</a>
                    </div>
                </div>
            @endif

            <div id="materiContentBody" class="detail-flow">

                {{-- 2 & 3. Judul Besar + Satu Ilustrasi Besar --}}
                <section class="detail-hero-card">
                    <div class="detail-hero-text">
                        <span class="detail-hero-tag">Level {{ $levelNumber ?? 1 }} • Yuk Belajar!</span>
                        <h1>{{ $materi['judul'] }}</h1>
                        <p class="detail-hero-lead">{{ $materi['ringkas'] }}</p>
                    </div>
                    <div class="detail-hero-illu" aria-hidden="true">
                        <div class="detail-hero-circle">
                            <svg viewBox="0 0 100 100" fill="none" stroke="#262756" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                            @switch($materi['slug'])
                                @case('apa-itu-iot')
                                    <circle cx="50" cy="52" r="24" fill="#66C4FF"/>
                                    <path d="M26 52h48M50 28q-14 24 0 48M50 28q14 24 0 48" stroke-width="3"/>
                                    <circle cx="18" cy="24" r="8" fill="#FFBE65"/>
                                    <rect x="72" y="16" width="14" height="22" rx="4" fill="#FF7B7B"/>
                                    <circle cx="82" cy="78" r="7" fill="#6EE7B7"/>
                                    <path d="M25 30l8 8M72 36l-8 6M76 74l-8-6" stroke="#FFBE65" stroke-dasharray="3 4"/>
                                    <path d="M14 82q8-8 16 0M18 88q4-4 8 0" stroke="#FF7B7B" stroke-width="3"/>
                                    @break
                                @case('kenal-scratch')
                                    <path d="M18 54l4-24 14 12h16l14-12 4 24q4 24-26 24T18 54z" fill="#FFBE65"/>
                                    <circle cx="38" cy="54" r="3" fill="#262756"/><circle cx="62" cy="54" r="3" fill="#262756"/>
                                    <path d="M46 62l4 3 4-3M50 65v4" stroke-width="3"/>
                                    <path d="M26 62h-12M26 67l-11 4M74 62h12M74 67l11 4" stroke-width="2.5"/>
                                    <rect x="22" y="80" width="26" height="10" rx="3" fill="#0FBD8C"/>
                                    <rect x="46" y="80" width="26" height="10" rx="3" fill="#9966FF"/>
                                    <path d="M50 80v-3h6v3" stroke-width="3"/>
                                    @break
                                @case('sensor')
                                    <rect x="24" y="48" width="52" height="34" rx="8" fill="#6EE7B7"/>
                                    <path d="M34 82v8M50 82v8M66 82v8"/>
                                    <circle cx="50" cy="44" r="18" fill="#fff"/>
                                    <circle cx="50" cy="44" r="8" fill="#66C4FF"/>
                                    <circle cx="50" cy="44" r="3" fill="#262756" stroke="none"/>
                                    <path d="M18 34q-6 10 0 20M10 28q-12 16 0 32" stroke="#FFBE65"/>
                                    <path d="M82 34q6 10 0 20M90 28q12 16 0 32" stroke="#FFBE65"/>
                                    @break
                                @case('aktuator')
                                    <circle cx="50" cy="50" r="18" fill="#FFBE65"/>
                                    <circle cx="50" cy="50" r="7" fill="#fff"/>
                                    <path d="M50 22v8M50 70v8M22 50h8M70 50h8M30 30l6 6M64 64l6 6M70 30l-6 6M36 64l-6 6" stroke-width="7"/>
                                    <path d="M14 30q8-18 28-18" stroke="#FF7B7B"/><path d="M34 6l8 6-8 7" stroke="#FF7B7B"/>
                                    <path d="M86 70q-8 18-28 18" stroke="#6EE7B7"/><path d="M66 94l-8-6 8-7" stroke="#6EE7B7"/>
                                    @break
                                @case('keselamatan-crowpi')
                                    <path d="M50 14L22 25v24c0 19 12 31 28 38 16-7 28-19 28-38V25L50 14z" fill="#6EE7B7"/>
                                    <path d="M50 24L31 31v17c0 13 8 22 19 27 11-5 19-14 19-27V31L50 24z" fill="#fff" stroke-width="3"/>
                                    <path d="M39 50l8 8 15-16" stroke="#0FBD8C" stroke-width="5.5"/>
                                    <circle cx="78" cy="22" r="9" fill="#FFBE65"/>
                                    <path d="M78 18v5M78 26h.01" stroke-width="3"/>
                                    @break
                                @default
                                    <path d="M40 30v-8a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8" />
                                    <rect x="12" y="30" width="76" height="56" rx="10" fill="#4B4E96"/>
                                    <rect x="22" y="38" width="56" height="30" rx="4" fill="#6EE7B7"/>
                                    <path d="M32 54l6-6 8 8 8-12 14 12" stroke-width="3"/>
                                    <circle cx="30" cy="77" r="3" fill="#FFBE65"/><circle cx="42" cy="77" r="3" fill="#FFBE65"/>
                                    <circle cx="54" cy="77" r="3" fill="#FF7B7B"/><circle cx="66" cy="77" r="3" fill="#8CB3FF"/>
                            @endswitch
                            </svg>
                        </div>
                    </div>
                </section>

                {{-- 4. Penjelasan Materi Sederhana --}}
                @php
                    $bagianUtama = collect($materi['bagian'])
                        ->reject(fn ($b) => $b['judul'] === 'Contoh IoT di sekitar kita')
                        ->values();
                @endphp

                @foreach ($bagianUtama as $b)
                    <section class="detail-card" data-card-check="bagian-{{ $loop->index }}">
                        <h2 class="detail-section-title">
                            <span class="step-no">{{ $loop->iteration }}</span>
                            <span>{{ $b['judul'] }}</span>
                        </h2>

                        @foreach ($b['isi'] ?? [] as $p)
                            <p class="materi-teks">{!! $p !!}</p>
                        @endforeach

                        @if (!empty($b['daftar']))
                            <ul class="materi-daftar detail-points-grid">
                                @foreach ($b['daftar'] as $d)
                                    <li>{!! $d !!}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if (!empty($b['gambar']))
                            <figure class="materi-gambar">
                                <img src="{{ asset('img/materi/' . $b['gambar'][0]) }}" alt="{{ $b['gambar'][1] }}" loading="lazy">
                                <figcaption>{{ $b['gambar'][2] }}</figcaption>
                            </figure>
                        @endif

                        <div class="detail-card-footer">
                            <button type="button" class="btn-card-check" data-card-check-btn aria-pressed="false">
                                <span class="check-box-icon" aria-hidden="true">✓</span>
                                <span class="check-btn-label">Tandai Sudah Dibaca</span>
                            </button>
                        </div>
                    </section>
                @endforeach

                {{-- 5. Bagian Contoh di Sekitar Kita (2-3 Gambar + Nama + Penjelasan Singkat) --}}
                @php
                    $contohMap = [
                        'apa-itu-iot' => [
                            ['ikon' => 'lamp', 'warna' => 'ex-orange', 'nama' => 'Lampu Pintar', 'desc' => 'Bisa dinyalakan atau dimatikan lewat HP dari mana saja.'],
                            ['ikon' => 'watch', 'warna' => 'ex-blue', 'nama' => 'Jam Tangan Pintar', 'desc' => 'Menghitung langkah kakimu dan mengirim datanya ke HP.'],
                            ['ikon' => 'plant', 'warna' => 'ex-mint', 'nama' => 'Penyiram Tanaman', 'desc' => 'Menyiram otomatis saat tanah pot terasa kering.'],
                        ],
                        'kenal-scratch' => [
                            ['ikon' => 'cat', 'warna' => 'ex-orange', 'nama' => 'Animasi Kucing', 'desc' => 'Menggerakkan karakter lucu hanya dengan menyusun blok.'],
                            ['ikon' => 'blocks', 'warna' => 'ex-blue', 'nama' => 'Game Sederhana', 'desc' => 'Membuat permainan seru tanpa perlu mengetik kode rumit.'],
                            ['ikon' => 'gpio', 'warna' => 'ex-mint', 'nama' => 'Kendali CrowPi', 'desc' => 'Menyalakan lampu dan buzzer CrowPi dengan blok hijau.'],
                        ],
                        'sensor' => [
                            ['ikon' => 'mic', 'warna' => 'ex-blue', 'nama' => 'Sensor Suara', 'desc' => 'Seperti telinga, bisa mendengar suara tepuk tanganmu.'],
                            ['ikon' => 'motion', 'warna' => 'ex-mint', 'nama' => 'Sensor Gerak', 'desc' => 'Tahu kalau ada orang berjalan atau melambai di depan.'],
                            ['ikon' => 'touch', 'warna' => 'ex-orange', 'nama' => 'Sensor Sentuh', 'desc' => 'Merasakan sentuhan jarimu seperti layar HP.'],
                        ],
                        'aktuator' => [
                            ['ikon' => 'buzzer', 'warna' => 'ex-orange', 'nama' => 'Buzzer', 'desc' => 'Mengeluarkan bunyi "tiit!" seperti bel rumah atau alarm.'],
                            ['ikon' => 'led', 'warna' => 'ex-blue', 'nama' => 'Lampu LED', 'desc' => 'Menyala terang dan berkedip sesuai perintah program.'],
                            ['ikon' => 'vibe', 'warna' => 'ex-mint', 'nama' => 'Motor Getar', 'desc' => 'Bergetar halus seperti HP saat menerima pesan baru.'],
                        ],
                        'kenal-crowpi' => [
                            ['ikon' => 'case', 'warna' => 'ex-blue', 'nama' => 'Koper Praktis', 'desc' => 'Semua komponen rapi dalam satu koper tanpa kabel ribet.'],
                            ['ikon' => 'screen', 'warna' => 'ex-orange', 'nama' => 'Layar & Tombol', 'desc' => 'Punya layar Scratch dan tombol warna-warni siap pakai.'],
                            ['ikon' => 'board', 'warna' => 'ex-mint', 'nama' => 'Papan Sensor Lengkap', 'desc' => 'Ada sensor suara, gerak, buzzer, dan lampu di satu papan.'],
                        ],
                        'keselamatan-crowpi' => [
                            ['ikon' => 'dryhands', 'warna' => 'ex-blue', 'nama' => 'Tangan Kering', 'desc' => 'Pastikan tangan kering dan bebas air sebelum menyentuh CrowPi.'],
                            ['ikon' => 'poweroff', 'warna' => 'ex-orange', 'nama' => 'Shutdown Dulu', 'desc' => 'Matikan sistem di layar sebelum mencabut kabel adaptor.'],
                            ['ikon' => 'tidycase', 'warna' => 'ex-mint', 'nama' => 'Simpan Rapi', 'desc' => 'Turunkan saklar dan tutup koper CrowPi pelan-pelan setelah selesai.'],
                        ],
                    ];
                    $contohList = $contohMap[$materi['slug']] ?? $contohMap['apa-itu-iot'];
                @endphp

                <section class="detail-card detail-examples-card" data-card-check="examples">
                    <div class="detail-examples-head">
                        <h2 class="detail-section-title mb-1">
                            <span class="step-no step-star">★</span>
                            <span>Contoh di Sekitar Kita</span>
                        </h2>
                        <p class="detail-examples-sub">Yuk lihat contoh nyata yang mudah kamu temui!</p>
                    </div>

                    <div class="examples-grid">
                        @foreach ($contohList as $ex)
                            <div class="example-item">
                                <div class="example-thumb {{ $ex['warna'] }}" aria-hidden="true">
                                    <svg viewBox="0 0 80 80" fill="none" stroke="#262756" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                    @switch($ex['ikon'])
                                        @case('lamp')
                                            <path d="M28 44a12 12 0 1 1 24 0c0 5-4 7-4 11H32c0-4-4-6-4-11z" fill="#FFBE65"/>
                                            <path d="M33 61h14M35 66h10"/>
                                            <path d="M40 16v5M21 24l4 4M59 24l-4 4" stroke="#FF7B7B"/>
                                            @break
                                        @case('watch')
                                            <rect x="29" y="14" width="22" height="10" rx="3" fill="#4B4E96"/>
                                            <rect x="29" y="56" width="22" height="10" rx="3" fill="#4B4E96"/>
                                            <rect x="23" y="23" width="34" height="34" rx="10" fill="#66C4FF"/>
                                            <path d="M40 33v8l5 4" stroke="#fff"/>
                                            @break
                                        @case('plant')
                                            <path d="M26 50h28l-4 16H30z" fill="#FFBE65"/>
                                            <path d="M40 50V33" stroke="#0FBD8C"/>
                                            <path d="M40 37q-12-10-14 0 2 9 14 0zM40 34q12-10 14 0-2 9-14 0z" fill="#6EE7B7"/>
                                            <path d="M40 14q6 7 0 12t0-12z" fill="#66C4FF"/>
                                            @break
                                        @case('cat')
                                            <path d="M20 44l4-18 10 9h12l10-9 4 18q3 18-20 18T20 44z" fill="#FFBE65"/>
                                            <circle cx="33" cy="44" r="2.5" fill="#262756"/><circle cx="47" cy="44" r="2.5" fill="#262756"/>
                                            <path d="M37 50l3 2 3-2"/>
                                            @break
                                        @case('blocks')
                                            <rect x="16" y="22" width="44" height="15" rx="5" fill="#66C4FF"/>
                                            <rect x="22" y="39" width="42" height="15" rx="5" fill="#FFBE65"/>
                                            <rect x="18" y="56" width="36" height="12" rx="4" fill="#6EE7B7"/>
                                            @break
                                        @case('gpio')
                                            <rect x="16" y="26" width="48" height="28" rx="8" fill="#0FBD8C"/>
                                            <circle cx="28" cy="40" r="4" fill="#fff"/>
                                            <path d="M36 40h18" stroke="#fff"/>
                                            @break
                                        @case('mic')
                                            <rect x="31" y="18" width="18" height="28" rx="9" fill="#66C4FF"/>
                                            <path d="M23 42q0 14 17 14t17-14M40 56v10M31 66h18"/>
                                            @break
                                        @case('motion')
                                            <circle cx="40" cy="44" r="18" fill="#fff"/>
                                            <circle cx="40" cy="44" r="8" fill="#6EE7B7"/>
                                            <path d="M16 32q-5 12 0 24M64 32q5 12 0 24" stroke="#FFBE65"/>
                                            @break
                                        @case('touch')
                                            <circle cx="40" cy="52" r="16" fill="#6EE7B7"/>
                                            <path d="M34 42V22a6 6 0 0 1 12 0v20z" fill="#FFBE65"/>
                                            @break
                                        @case('buzzer')
                                            <rect x="24" y="30" width="32" height="28" rx="8" fill="#4B4E96"/>
                                            <circle cx="40" cy="44" r="6" fill="#FFBE65"/>
                                            <path d="M16 36q-5 8 0 16M64 36q5 8 0 16" stroke="#FF7B7B"/>
                                            @break
                                        @case('led')
                                            <path d="M29 48V34a11 11 0 0 1 22 0v14z" fill="#FF7B7B"/>
                                            <rect x="25" y="48" width="30" height="6" rx="2" fill="#FFBE65"/>
                                            <path d="M34 54v14M46 54v12"/>
                                            @break
                                        @case('vibe')
                                            <circle cx="40" cy="40" r="16" fill="#66C4FF"/>
                                            <circle cx="40" cy="40" r="6" fill="#fff"/>
                                            <path d="M17 30q-5 10 0 20M63 30q5 10 0 20" stroke="#FFBE65"/>
                                            @break
                                        @case('case')
                                            <path d="M32 24v-5a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v5"/>
                                            <rect x="14" y="24" width="52" height="40" rx="8" fill="#4B4E96"/>
                                            <rect x="22" y="31" width="36" height="20" rx="4" fill="#6EE7B7"/>
                                            @break
                                        @case('screen')
                                            <rect x="16" y="20" width="48" height="34" rx="7" fill="#66C4FF"/>
                                            <rect x="22" y="26" width="36" height="22" rx="4" fill="#fff"/>
                                            <circle cx="30" cy="62" r="4" fill="#FFBE65"/>
                                            <circle cx="42" cy="62" r="4" fill="#6EE7B7"/>
                                            <circle cx="54" cy="62" r="4" fill="#FF7B7B"/>
                                            @break
                                        @case('dryhands')
                                            <circle cx="40" cy="40" r="24" fill="#6EE7B7"/>
                                            <path d="M29 41l7 7 15-16" stroke="#fff" stroke-width="5"/>
                                            <path d="M20 20l40 40" stroke="#FF7B7B" stroke-width="4" opacity="0"/>
                                            @break
                                        @case('poweroff')
                                            <circle cx="40" cy="42" r="22" fill="#FFBE65"/>
                                            <path d="M40 24v16" stroke="#262756" stroke-width="5"/>
                                            <path d="M30 31a14 14 0 1 0 20 0" stroke="#262756" stroke-width="4.5"/>
                                            @break
                                        @case('tidycase')
                                            <path d="M32 24v-5a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v5"/>
                                            <rect x="14" y="24" width="52" height="40" rx="8" fill="#66C4FF"/>
                                            <path d="M30 44l7 7 14-14" stroke="#fff" stroke-width="5"/>
                                            @break
                                        @default
                                            <rect x="18" y="22" width="44" height="36" rx="8" fill="#6EE7B7"/>
                                            <circle cx="31" cy="36" r="5" fill="#fff"/>
                                            <circle cx="49" cy="36" r="5" fill="#FFBE65"/>
                                            <rect x="28" y="47" width="24" height="6" rx="3" fill="#4B4E96"/>
                                    @endswitch
                                    </svg>
                                </div>
                                <h3>{{ $ex['nama'] }}</h3>
                                <p>{{ $ex['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="detail-card-footer">
                        <button type="button" class="btn-card-check" data-card-check-btn aria-pressed="false">
                            <span class="check-box-icon" aria-hidden="true">✓</span>
                            <span class="check-btn-label">Tandai Sudah Dibaca</span>
                        </button>
                    </div>
                </section>

                {{-- 6. Kotak "Tahukah Kamu?" --}}
                @if (!empty($materi['fakta']))
                    <section class="detail-card materi-fakta" data-card-check="fakta">
                        <div class="fakta-row">
                            <span class="fakta-icon" aria-hidden="true">💡</span>
                            <div>
                                <h2 class="detail-section-title mb-1">Tahukah Kamu?</h2>
                                <p class="materi-teks mb-0">{{ $materi['fakta'] }}</p>
                            </div>
                        </div>
                        <div class="detail-card-footer">
                            <button type="button" class="btn-card-check" data-card-check-btn aria-pressed="false">
                                <span class="check-box-icon" aria-hidden="true">✓</span>
                                <span class="check-btn-label">Tandai Sudah Dibaca</span>
                            </button>
                        </div>
                    </section>
                @endif

                {{-- 7. Tombol Sebelumnya, Selesaikan Level, & Selanjutnya --}}
                <div class="cards-progress-bar" aria-live="polite">
                    <span class="cards-progress-pill" id="cardsProgressPill">
                        ✓ <span id="cardsCheckedCount">0</span> / <span id="cardsTotalCount">0</span> Kartu Materi Dicentang
                    </span>
                    <span class="cards-progress-hint" id="cardsProgressHint">Centang semua kartu di atas untuk lanjut ke tahap berikutnya!</span>
                </div>

                <nav class="detail-bottom-nav" aria-label="Navigasi Materi">
                    <div class="nav-left">
                        @if ($sebelumnya)
                            <a href="{{ route('materi.show', $sebelumnya['slug']) }}" class="btn-nav">
                                ← Sebelumnya
                            </a>
                        @else
                            <a href="{{ route('materi') }}" class="btn-nav">
                                ← Peta Level
                            </a>
                        @endif
                    </div>

                    <div class="nav-right">
                        @if ($berikutnya)
                            <button type="button" class="btn-selesai-belajar is-locked-next" id="btnSelesaiBelajar" aria-disabled="true">
                                Selesaikan Level ✓
                            </button>
                            <a href="{{ route('materi.show', $berikutnya['slug']) }}" class="btn-nav btn-nav-next is-locked-next" id="btnLanjutLevel" aria-disabled="true">
                                🔒 Selanjutnya →
                            </a>
                        @else
                            <a href="{{ route('materi') }}" class="btn-nav btn-selesai-final is-locked-next" id="btnSelesaikanLevel" aria-disabled="true">
                                🔒 Selesaikan Level 🏆
                            </a>
                        @endif
                    </div>
                </nav>
            </div>

        </div>
    </main>

    @include('partials.footer')

    <div id="toast" class="toast-iot">
        <span id="toast-icon">✨</span>
        <span id="toast-message">Pesan IoT Kids</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let toastTimer;
        function showToast(message) {
            const t = document.getElementById('toast');
            document.getElementById('toast-message').textContent = message;
            clearTimeout(toastTimer);
            t.classList.add('show');
            toastTimer = setTimeout(() => t.classList.remove('show'), 3200);
        }

        (() => {
            const STORAGE_KEY = 'iot_kids_materi_levels_v1';
            const JUST_COMPLETED_KEY = 'iot_kids_materi_just_completed';
            const CARDS_STORAGE_KEY = 'iot_kids_materi_cards_v1';
            const currentSlug = @json($materi['slug']);
            const prevSlug = @json($sebelumnya['slug'] ?? null);
            const nextTitle = @json($berikutnya['judul'] ?? null);

            function readProgress() {
                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    if (!raw) return { completed: [] };
                    const parsed = JSON.parse(raw);
                    return {
                        completed: Array.isArray(parsed.completed) ? parsed.completed : []
                    };
                } catch (e) {
                    return { completed: [] };
                }
            }

            function readCheckedCardsMap() {
                try {
                    const raw = localStorage.getItem(CARDS_STORAGE_KEY);
                    if (!raw) return {};
                    const parsed = JSON.parse(raw);
                    return (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) ? parsed : {};
                } catch (e) {
                    return {};
                }
            }

            function getCheckedCardKeys() {
                const map = readCheckedCardsMap();
                const list = map[currentSlug];
                return Array.isArray(list) ? list : [];
            }

            function saveCheckedCardKeys(keys) {
                try {
                    const map = readCheckedCardsMap();
                    map[currentSlug] = keys;
                    localStorage.setItem(CARDS_STORAGE_KEY, JSON.stringify(map));
                } catch (e) {}
            }

            function markCompleted(slug) {
                const progress = readProgress();
                if (!progress.completed.includes(slug)) {
                    progress.completed.push(slug);
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(progress));
                }
                try {
                    localStorage.setItem(JUST_COMPLETED_KEY, slug);
                } catch (e) {}
            }

            const lockGuard = document.getElementById('levelLockGuard');
            const contentBody = document.getElementById('materiContentBody');
            if (prevSlug && lockGuard && contentBody) {
                const progress = readProgress();
                if (!progress.completed.includes(prevSlug)) {
                    lockGuard.hidden = false;
                    contentBody.hidden = true;
                }
            }

            const statusBadge = document.getElementById('detailStatusBadge');
            const completeBtn = document.getElementById('btnSelesaiBelajar');
            const nextBtn = document.getElementById('btnLanjutLevel');
            const finalBtn = document.getElementById('btnSelesaikanLevel');
            const cardEls = Array.from(document.querySelectorAll('#materiContentBody .detail-card[data-card-check]'));
            const cardsProgressPill = document.getElementById('cardsProgressPill');
            const cardsCheckedCountEl = document.getElementById('cardsCheckedCount');
            const cardsTotalCountEl = document.getElementById('cardsTotalCount');
            const cardsProgressHintEl = document.getElementById('cardsProgressHint');

            function areAllCardsChecked() {
                if (cardEls.length === 0) return true;
                const checked = getCheckedCardKeys();
                return cardEls.every((el) => checked.includes(el.dataset.cardCheck));
            }

            function promptUncheckedCard() {
                const checked = getCheckedCardKeys();
                const unchecked = cardEls.find((el) => !checked.includes(el.dataset.cardCheck));
                const doneCount = cardEls.filter((el) => checked.includes(el.dataset.cardCheck)).length;
                showToast(`Centang semua kartu materi dulu ya! (${doneCount} dari ${cardEls.length} kartu)`);
                if (unchecked) {
                    unchecked.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    unchecked.classList.remove('is-needs-check');
                    void unchecked.offsetWidth;
                    unchecked.classList.add('is-needs-check');
                    setTimeout(() => unchecked.classList.remove('is-needs-check'), 1200);
                }
            }

            function syncCardsUI() {
                const checked = getCheckedCardKeys();
                let doneCount = 0;

                cardEls.forEach((card) => {
                    const key = card.dataset.cardCheck;
                    const isChecked = checked.includes(key);
                    if (isChecked) doneCount++;

                    card.classList.toggle('is-checked', isChecked);
                    const btn = card.querySelector('[data-card-check-btn]');
                    if (btn) {
                        btn.classList.toggle('is-checked', isChecked);
                        btn.setAttribute('aria-pressed', String(isChecked));
                        const label = btn.querySelector('.check-btn-label');
                        if (label) {
                            label.textContent = isChecked ? 'Sudah Dibaca!' : 'Tandai Sudah Dibaca';
                        }
                    }
                });

                const allChecked = doneCount === cardEls.length;
                if (cardsCheckedCountEl) cardsCheckedCountEl.textContent = String(doneCount);
                if (cardsTotalCountEl) cardsTotalCountEl.textContent = String(cardEls.length);
                if (cardsProgressPill) cardsProgressPill.classList.toggle('is-all-checked', allChecked);
                if (cardsProgressHintEl) {
                    cardsProgressHintEl.textContent = allChecked
                        ? 'Hebat! Semua kartu sudah dicentang, kamu bisa lanjut ke tahap berikutnya!'
                        : 'Centang semua kartu di atas untuk lanjut ke tahap berikutnya!';
                }

                if (completeBtn) {
                    completeBtn.classList.toggle('is-locked-next', !allChecked);
                    completeBtn.setAttribute('aria-disabled', String(!allChecked));
                }
                if (nextBtn) {
                    nextBtn.classList.toggle('is-locked-next', !allChecked);
                    nextBtn.setAttribute('aria-disabled', String(!allChecked));
                    nextBtn.textContent = allChecked ? 'Selanjutnya →' : '🔒 Selanjutnya →';
                }
                if (finalBtn) {
                    finalBtn.classList.toggle('is-locked-next', !allChecked);
                    finalBtn.setAttribute('aria-disabled', String(!allChecked));
                    finalBtn.textContent = allChecked ? 'Selesaikan Level 🏆' : '🔒 Selesaikan Level 🏆';
                }
            }

            function syncCompletionUI() {
                const progress = readProgress();
                const isDone = progress.completed.includes(currentSlug);
                const allChecked = areAllCardsChecked();
                if (statusBadge) {
                    statusBadge.className = 'level-status ' + (isDone ? 'status-done' : 'status-active');
                    statusBadge.textContent = isDone ? 'Selesai' : 'Sedang Dipelajari';
                }
                if (completeBtn) {
                    completeBtn.classList.toggle('is-done', isDone && allChecked);
                    completeBtn.textContent = (isDone && allChecked)
                        ? '✓ Level Selesai'
                        : (allChecked ? 'Selesaikan Level ✓' : '🔒 Selesaikan Level ✓');
                }
            }

            cardEls.forEach((card) => {
                const btn = card.querySelector('[data-card-check-btn]');
                if (!btn) return;
                btn.addEventListener('click', () => {
                    const key = card.dataset.cardCheck;
                    const checked = getCheckedCardKeys().slice();
                    const idx = checked.indexOf(key);
                    const nowChecked = idx === -1;
                    if (nowChecked) {
                        checked.push(key);
                    } else {
                        checked.splice(idx, 1);
                    }
                    saveCheckedCardKeys(checked);
                    syncCardsUI();
                    syncCompletionUI();

                    if (nowChecked && areAllCardsChecked()) {
                        showToast('🎉 Semua kartu sudah dicentang! Sekarang kamu bisa lanjut ke tahap berikutnya!');
                    }
                });
            });

            if (completeBtn) {
                completeBtn.addEventListener('click', () => {
                    if (!areAllCardsChecked()) {
                        promptUncheckedCard();
                        return;
                    }
                    markCompleted(currentSlug);
                    syncCompletionUI();
                    if (nextTitle) {
                        showToast(`🎉 Hebat! Level selesai! ${nextTitle} sekarang terbuka!`);
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    if (!areAllCardsChecked()) {
                        e.preventDefault();
                        promptUncheckedCard();
                        return;
                    }
                    markCompleted(currentSlug);
                });
            }

            if (finalBtn) {
                finalBtn.addEventListener('click', (e) => {
                    if (!areAllCardsChecked()) {
                        e.preventDefault();
                        promptUncheckedCard();
                        return;
                    }
                    markCompleted(currentSlug);
                });
            }

            syncCardsUI();
            syncCompletionUI();
        })();
    </script>
</body>
</html>