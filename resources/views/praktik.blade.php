<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Praktik - IoT Kids | Politeknik Negeri Batam</title>
    <meta name="description" content="Halaman Praktik IoT Kids bergaya petualangan dengan 9 misi Scratch dan CrowPi.">

    <!-- Google Fonts: Fredoka & Nunito (selaras dengan Beranda) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700;800;900&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS IoT Kids (Beranda + Praktik) -->
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/praktik.css') }}">
</head>

<body class="d-flex flex-column min-vh-100" id="praktik-page">

    @include('partials.header')

    <main class="pr-app">
        <section class="pr-world">
            {{-- Awan bergerak --}}
            <i class="cl" style="top:40px;left:0%;animation-delay:-8s;transform:scale(1)"></i>
            <i class="cl" style="top:120px;left:0%;animation-delay:-22s;transform:scale(.8)"></i>
            <i class="cl" style="top:250px;left:0%;animation-delay:-30s;transform:scale(1.2)"></i>
            <i class="cl" style="top:30px;left:0%;animation-delay:-34s;transform:scale(.7)"></i>

            {{-- Header dunia + 2 maskot --}}
            <div class="top">
                <div class="char">
                    <svg viewBox="0 0 100 110" aria-hidden="true">
                        <path d="M18 110q0-26 32-26t32 26z" fill="#2F6BFF" stroke="#29285F" stroke-width="4" stroke-linejoin="round"/>
                        <path d="M40 84l10 10 10-10" fill="#fff" stroke="#29285F" stroke-width="3" stroke-linejoin="round"/>
                        <circle cx="50" cy="58" r="25" fill="#FFD7B5" stroke="#29285F" stroke-width="4"/>
                        <path d="M26 54q0-12 8-14l-2 14zM74 54q0-12-8-14l2 14z" fill="#3A2A22"/>
                        <circle cx="41" cy="60" r="3.5" fill="#29285F"/>
                        <circle cx="59" cy="60" r="3.5" fill="#29285F"/>
                        <circle cx="34" cy="68" r="4" fill="#FF777D" opacity=".6"/>
                        <circle cx="66" cy="68" r="4" fill="#FF777D" opacity=".6"/>
                        <path d="M42 70q8 8 16 0" fill="none" stroke="#29285F" stroke-width="3.5" stroke-linecap="round"/>
                        <ellipse cx="50" cy="40" rx="42" ry="9" fill="#FFBD61" stroke="#29285F" stroke-width="4"/>
                        <path d="M26 40a24 24 0 0 1 48 0z" fill="#FFD085" stroke="#29285F" stroke-width="4" stroke-linejoin="round"/>
                        <rect x="27" y="32" width="46" height="6" fill="#2F6BFF"/>
                    </svg>
                </div>

                <div class="signw">
                    <div class="sign">
                        <i>⚡</i>
                        <h1>Ayo Praktik IoT!</h1>
                    </div>
                    <br>
                    <span class="sub">Coba buat proyek IoT seru dengan Scratch!</span>
                </div>

                <div class="char r">
                    <svg viewBox="0 0 100 110" aria-hidden="true">
                        <path d="M34 18q16-14 32 0M25 8q25-22 50 0" fill="none" stroke="#FFBD61" stroke-width="6" stroke-linecap="round"/>
                        <rect x="12" y="28" width="76" height="62" rx="26" fill="#54aff8" stroke="#29285F" stroke-width="5"/>
                        <ellipse cx="32" cy="42" rx="12" ry="5" fill="#fff" opacity=".5"/>
                        <circle cx="36" cy="58" r="11" fill="#fff" stroke="#29285F" stroke-width="3"/>
                        <circle cx="64" cy="58" r="11" fill="#fff" stroke="#29285F" stroke-width="3"/>
                        <circle cx="38" cy="59" r="5" fill="#29285F"/>
                        <circle cx="66" cy="59" r="5" fill="#29285F"/>
                        <path d="M38 76q12 9 24 0" fill="none" stroke="#29285F" stroke-width="4" stroke-linecap="round"/>
                        <path d="M88 62q10-4 8-18" fill="none" stroke="#29285F" stroke-width="5" stroke-linecap="round"/>
                        <path d="M36 92v10M64 92v10" stroke="#29285F" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            {{-- Legenda bintang --}}
            <div class="legend">
                <span><b>★</b> Alat siap</span>
                <span><b>★</b> Blok tersusun</span>
                <span><b>★</b> Berhasil</span>
                <span>Kumpulkan 3 bintang di tiap misi!</span>
            </div>

            {{-- Peta jalan & 9 kartu misi berbentuk awan --}}
            <div class="mw">
                <svg class="road" viewBox="0 0 1000 800" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M-20 90C250 40 330 190 520 170S860 70 760 330 120 300 260 520 760 520 640 700 1000 760 1030 700" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="46" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                    <path d="M-20 90C250 40 330 190 520 170S860 70 760 330 120 300 260 520 760 520 640 700 1000 760 1030 700" fill="none" stroke="#8DB4FF" stroke-width="4" stroke-dasharray="2 16" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                </svg>

                <div class="mg">
                    @php $colors = ['#8DB4FF', '#FFBD61', '#FF777D']; @endphp
                    @foreach ($misi as $item)
                        @php $c = $colors[$loop->index % 3]; @endphp
                        <a class="mt" href="{{ route('praktik.show', $item['id']) }}" data-misi="{{ $item['id'] }}" style="--tc:{{ $c }}">
                            <span class="go" hidden>Mulai di sini!</span>
                            <svg class="nb" viewBox="0 0 48 48" aria-hidden="true">
                                <polygon points="24,3 30,17 45,18 34,28 37,43 24,35 11,43 14,28 3,18 18,17" fill="{{ $c }}" stroke="#29285F" stroke-width="3" stroke-linejoin="round"/>
                                <text x="24" y="31" text-anchor="middle" font-size="19" font-weight="800" font-family="Fredoka,Nunito,sans-serif" fill="#29285F">{{ $item['id'] }}</text>
                            </svg>
                            @include('partials.praktik-icon', ['k' => $item['k'], 'alt' => $item['judul']])
                            <h3>{{ $item['judul'] }}</h3>
                            <div class="st"><b>★</b><b>★</b><b>★</b></div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Papan petunjuk & peti harta karun --}}
            <div class="bot">
                <div class="post">Pilih misi dan<br>mulai praktik!</div>
                <button class="chest" id="ch" type="button" aria-label="Peti harta">
                    <svg viewBox="0 0 120 100" aria-hidden="true">
                        <g class="gl" fill="#FFC21A" stroke="#29285F" stroke-width="2">
                            <circle cx="30" cy="38" r="6"/>
                            <circle cx="60" cy="22" r="8"/>
                            <circle cx="92" cy="38" r="6"/>
                        </g>
                        <rect x="10" y="48" width="100" height="46" rx="8" fill="#FFBD61" stroke="#29285F" stroke-width="4"/>
                        <rect x="50" y="48" width="20" height="46" fill="#FFE0B2" stroke="#29285F" stroke-width="3"/>
                        <rect x="52" y="60" width="16" height="16" rx="4" fill="#2F6BFF" stroke="#29285F" stroke-width="3"/>
                        <g class="lid">
                            <path d="M10 48a50 36 0 0 1 100 0z" fill="#FFA43B" stroke="#29285F" stroke-width="4" stroke-linejoin="round"/>
                            <rect x="50" y="14" width="20" height="34" fill="#FFE0B2" stroke="#29285F" stroke-width="3"/>
                        </g>
                    </svg>
                    <br>
                    <span id="chest-count">★ 0/{{ count($misi) * 3 }}</span>
                </button>
            </div>

            {{-- Bukit hijau mint --}}
            <svg class="hills" viewBox="0 0 1000 260" preserveAspectRatio="none" aria-hidden="true">
                <path style="fill:var(--pr-h1)" d="M0 110C160 40 320 60 480 100S800 150 1000 60V260H0z"/>
                <path style="fill:var(--pr-h2)" d="M0 170C200 110 360 140 540 170S860 190 1000 140V260H0z"/>
                <g fill="#63E3B5" stroke="#29285F" stroke-width="3">
                    <circle cx="70" cy="190" r="22"/>
                    <circle cx="940" cy="200" r="26"/>
                </g>
                <g fill="#fff">
                    <circle cx="300" cy="215" r="5"/>
                    <circle cx="330" cy="225" r="5"/>
                    <circle cx="700" cy="230" r="5"/>
                </g>
                <g fill="#FFBD61">
                    <circle cx="315" cy="220" r="3"/>
                    <circle cx="715" cy="225" r="3"/>
                </g>
            </svg>
        </section>
    </main>

    @include('partials.footer')

    <div class="pr-toast" id="pr-toast"></div>
    <div id="toast" class="toast-iot">
        <span id="toast-icon">✨</span>
        <span id="toast-message">Pesan IoT Kids</span>
    </div>

    <!-- Bootstrap 5 Bundle JS (untuk menu mobile di header) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/praktik.js') }}"></script>
    <script>
        (function () {
            const hm = location.hash.match(/^#misi-(\d+)$/);
            if (hm) {
                location.replace("{{ url('/praktik') }}/" + hm[1]);
                return;
            }

            const P = window.IoTPraktik;
            const MAX_MISSIONS = {{ count($misi) }};
            const MAX_STARS = MAX_MISSIONS * 3;
            let SS = P.loadStars();
            const total = () => Array.from({ length: MAX_MISSIONS }, (_, i) => P.countStars(SS, i + 1)).reduce((a, b) => a + b, 0);

            function renderProgress() {
                SS = P.loadStars();
                let nextId = 0;
                for (let i = 1; i <= MAX_MISSIONS; i++) {
                    if (P.countStars(SS, i) < 3) {
                        nextId = i;
                        break;
                    }
                }

                document.querySelectorAll('.mt[data-misi]').forEach(card => {
                    const id = +card.dataset.misi;
                    const arr = P.getStars(SS, id);
                    const c = P.countStars(SS, id);

                    card.classList.toggle('fin', c === 3);
                    card.classList.toggle('nx', id === nextId);

                    const go = card.querySelector('.go');
                    if (go) {
                        if (id === nextId) {
                            go.hidden = false;
                            go.textContent = c ? 'Lanjut!' : 'Mulai di sini!';
                        } else {
                            go.hidden = true;
                        }
                    }

                    card.querySelectorAll('.st b').forEach((b, idx) => b.classList.toggle('on', !!arr[idx]));
                });

                const tot = total();
                const ch = document.getElementById('ch');
                const cntEl = document.getElementById('chest-count');
                if (cntEl) cntEl.textContent = '★ ' + tot + '/' + MAX_STARS;
                if (ch) ch.classList.toggle('open', tot === MAX_STARS);
            }

            const ch = document.getElementById('ch');
            if (ch) {
                ch.addEventListener('click', () => {
                    const tot = total();
                    if (tot === MAX_STARS) {
                        ch.classList.add('open');
                        P.boom();
                        P.toast('🎉 Hebat! Kamu jagoan IoT!');
                    } else {
                        ch.classList.remove('shake');
                        void ch.offsetWidth;
                        ch.classList.add('shake');
                        P.toast('Kumpulkan semua bintang dulu ya! Tinggal ' + (MAX_STARS - tot) + ' lagi');
                    }
                });
            }

            renderProgress();
            window.addEventListener('pageshow', renderProgress);
        })();

        let toastTimer;
        function showToast(message) {
            const t = document.getElementById('toast');
            document.getElementById('toast-message').textContent = message;
            clearTimeout(toastTimer);
            t.classList.add('show');
            toastTimer = setTimeout(() => t.classList.remove('show'), 3200);
        }
    </script>
</body>

</html>
