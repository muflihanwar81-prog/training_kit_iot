<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Misi {{ $misi['id'] }}: {{ $misi['judul'] }} - Praktik IoT Kids</title>
    <meta name="description" content="{{ $misi['deskripsi'] }}">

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

@php
    $n = $misi['id'];
    $semuaMisi = config('misi');
    $ytRaw = trim((string) ($misi['video'] ?? ''));
    $ytId = '';
    if ($ytRaw !== '') {
        if (preg_match('/(?:v=|youtu\.be\/|embed\/|shorts\/)([\w-]{11})/', $ytRaw, $ym)) {
            $ytId = $ym[1];
        } elseif (preg_match('/^[\w-]{11}$/', $ytRaw)) {
            $ytId = $ytRaw;
        }
    }
    $ytLink = $ytId
        ? 'https://www.youtube.com/watch?v=' . $ytId
        : 'https://www.youtube.com/results?search_query=' . urlencode('CrowPi Scratch ' . $misi['judul']);

    $alatUtama = array_values(array_filter($misi['alat'] ?? [], fn ($a) => empty($a['tambahan'])));
    $alatTambahan = array_values(array_filter($misi['alat'] ?? [], fn ($a) => !empty($a['tambahan'])));
@endphp

<body class="d-flex flex-column min-vh-100" id="praktik-detail-page">

    @include('partials.header')

    <main class="pr-app">
        {{-- Banner langit atas misi --}}
        <section class="ds">
            <i class="cl" style="top:30px;left:0%;animation-delay:-6s;transform:scale(1)"></i>
            <i class="cl" style="top:100px;left:0%;animation-delay:-26s;transform:scale(.8)"></i>
            <i class="cl" style="top:20px;left:0%;animation-delay:-32s;transform:scale(1.1)"></i>

            <div class="in">
                <div>
                    <a class="pill" href="{{ route('praktik') }}">‹ Kembali</a>
                    <br>
                    <span class="pill" style="background:var(--pr-sun);margin-top:12px">Misi {{ $n }}</span>
                    <br>
                    <div class="rib">
                        <h1>{{ $misi['judul'] }}</h1>
                    </div>
                    <p>{{ $misi['deskripsi'] }}</p>

                    <div class="dots">
                        @foreach ($semuaMisi as $dot)
                            <a href="{{ route('praktik.show', $dot['id']) }}"
                               class="{{ $dot['id'] === $n ? 'cur' : '' }}"
                               data-dot-misi="{{ $dot['id'] }}"
                               title="Misi {{ $dot['id'] }}: {{ $dot['judul'] }}"
                               aria-label="Misi {{ $dot['id'] }}"></a>
                        @endforeach
                    </div>
                </div>

                <div class="big">
                    @include('partials.praktik-icon', ['k' => $misi['k'], 'alt' => $misi['judul']])
                    <div id="hs" class="st" style="margin-top:6px"><b>★</b><b>★</b><b>★</b></div>
                </div>
            </div>
        </section>

        {{-- 4 Panel Langkah Praktik --}}
        <div class="wrap">

            {{-- Langkah 1: Video --}}
            <section class="pn" id="s1" style="--tc:var(--pr-blue)">
                <div class="tab"><b>1</b><span>Tonton videonya</span></div>

                <div class="vid"
                     id="vid"
                     role="button"
                     tabindex="0"
                     data-yt-id="{{ $ytId }}"
                     data-yt-url="{{ $ytLink }}"
                     @if ($ytId)
                         style="background-image:linear-gradient(#0003,#0007),url(https://i.ytimg.com/vi/{{ $ytId }}/hqdefault.jpg)"
                     @endif>
                    <div>
                        <div class="pl">▶</div>
                        <div class="f" style="font-size:22px;margin-top:10px">
                            {{ $ytId ? 'Klik untuk memutar' : 'Klik untuk buka YouTube' }}
                        </div>
                    </div>
                </div>

                <div style="margin-top:14px">
                    <a class="pr-btn w yt" href="{{ $ytLink }}" target="_blank" rel="noopener">
                        <i>▶</i>Atau tonton di YouTube
                    </a>
                </div>
            </section>

            {{-- Langkah 2: Siapkan alat --}}
            <section class="pn" id="s2" style="--tc:var(--pr-sun)">
                <div class="tab"><b>2</b><span>Siapkan alat</span></div>

                <div class="lab">✅ Sudah ada di CrowPi</div>
                <div class="comps">
                    <div class="cp">
                        <div class="ph">
                            @include('partials.praktik-icon', ['k' => 'crow', 'cls' => '', 'alt' => 'CrowPi'])
                        </div>
                        <b>CrowPi</b>
                        <small>papan utama</small>
                    </div>
                    @foreach ($alatUtama as $a)
                        <div class="cp">
                            <div class="ph">
                                @include('partials.praktik-icon', ['k' => $a['k'], 'foto' => $a['foto'] ?? null, 'cls' => '', 'alt' => $a['nama']])
                            </div>
                            <b>{{ $a['nama'] }}</b>
                            <small>{{ $a['ket'] }}</small>
                        </div>
                    @endforeach
                </div>

                @if (count($alatTambahan) > 0)
                    <div class="lab x">🎒 Siapkan tambahan</div>
                    <div class="comps">
                        @foreach ($alatTambahan as $a)
                            <div class="cp x">
                                <div class="ph">
                                    @include('partials.praktik-icon', ['k' => $a['k'], 'foto' => $a['foto'] ?? null, 'cls' => '', 'alt' => $a['nama']])
                                </div>
                                <b>{{ $a['nama'] }}</b>
                                <small>{{ $a['ket'] }}</small>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (!empty($misi['gambar_rangkaian']))
                    <div class="lab x">🔌 Rakit seperti gambar</div>
                    <img class="cir" src="{{ asset($misi['gambar_rangkaian']) }}" alt="Rangkaian {{ $misi['judul'] }}">
                @endif

                @if (!empty($misi['switch_cfg']))
                    <div class="hint">
                        <b>⚙️ Atur switch dulu!</b> {{ $misi['switch_note'] }}
                        <div class="dip">
                            @foreach (['L', 'R'] as $side)
                                @if (!empty($misi['switch_cfg'][$side]))
                                    <div class="dipb">
                                        Switch {{ $side === 'L' ? 'KIRI' : 'KANAN' }}
                                        <div>
                                            @for ($pin = 1; $pin <= 8; $pin++)
                                                <span>
                                                    <i class="{{ in_array($pin, $misi['switch_cfg'][$side], true) ? 'up' : '' }}"></i>
                                                    <em>{{ $pin }}</em>
                                                </span>
                                            @endfor
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <small>Kuning = naikkan ke atas. Turunkan lagi setelah selesai.</small>
                    </div>
                @else
                    <div class="hint ok">🙌 <b>Tidak perlu atur switch.</b> Langsung ke langkah berikutnya.</div>
                @endif

                <div class="earn">
                    <button class="pr-btn" type="button" data-k="0">☆ Alat sudah siap</button>
                </div>
            </section>

            {{-- Langkah 3: Susun blok program --}}
            <section class="pn" id="s3" style="--tc:var(--pr-mint-deep)">
                <div class="tab"><b>3</b><span>Susun blok program</span></div>

                <div class="win only">
                    <u>Scratch</u>
                    <img src="{{ asset($misi['gambar_blok']) }}" alt="Blok Scratch misi {{ $n }}">
                </div>

                <div class="earn">
                    <button class="pr-btn" type="button" data-k="1">☆ Blok sudah kususun</button>
                </div>
            </section>

            {{-- Langkah 4: Hasil yang diharapkan --}}
            <section class="pn" id="s4" style="--tc:var(--pr-coral)">
                <div class="tab"><b>4</b><span>Hasil yang diharapkan</span></div>

                <div class="rs">
                    <div class="rb a">
                        <small>Kamu melakukan</small>
                        <strong>{{ $misi['hasil_aksi'] }}</strong>
                    </div>
                    <div class="ar">➜</div>
                    <div class="rb h">
                        <small>Maka CrowPi</small>
                        @include('partials.praktik-icon', ['k' => $misi['k'], 'alt' => $misi['judul']])
                        <strong>{{ $misi['hasil_respon'] }}</strong>
                    </div>
                </div>

                <details>
                    <summary>🔍 Belum berhasil? Cek dulu</summary>
                    <ul>
                        <li>Bendera hijau 🏁 sudah diklik?</li>
                        @foreach ($misi['cek'] as $cekItem)
                            <li>{{ $cekItem }}</li>
                        @endforeach
                    </ul>
                </details>

                <div class="hint ok">💡 {{ $misi['tip'] }}</div>

                <div class="earn">
                    <button class="pr-btn" type="button" data-k="2">☆ Aku berhasil!</button>
                </div>
            </section>

            {{-- Navigasi antar misi --}}
            <div class="nv">
                @if ($sebelumnya)
                    <a class="pr-btn w" href="{{ route('praktik.show', $sebelumnya['id']) }}">‹ Misi Sebelumnya</a>
                @else
                    <span></span>
                @endif

                @if ($berikutnya)
                    <a class="pr-btn" href="{{ route('praktik.show', $berikutnya['id']) }}">Misi Berikutnya ›</a>
                @else
                    <a class="pr-btn" href="{{ route('praktik') }}">Semua misi</a>
                @endif
            </div>

        </div>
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
            const P = window.IoTPraktik;
            const N = {{ $n }};
            const STEP = ['Alat sudah siap', 'Blok sudah kususun', 'Aku berhasil!'];
            let SS = P.loadStars();

            function syncUI() {
                const arr = P.getStars(SS, N);
                document.querySelectorAll('#hs b').forEach((b, i) => b.classList.toggle('on', !!arr[i]));
                document.querySelectorAll('.earn .pr-btn').forEach(btn => {
                    const k = +btn.dataset.k;
                    btn.classList.toggle('on', !!arr[k]);
                    btn.textContent = (arr[k] ? '★ ' : '☆ ') + STEP[k];
                });
                document.querySelectorAll('.dots a[data-dot-misi]').forEach(dot => {
                    const id = +dot.dataset.dotMisi;
                    if (id !== N) {
                        dot.classList.toggle('dn', P.countStars(SS, id) === 3);
                    }
                });
            }

            document.querySelectorAll('.earn .pr-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const k = +btn.dataset.k;
                    const a = P.getStars(SS, N).slice();
                    a[k] = a[k] ? 0 : 1;
                    SS[N] = a;
                    P.saveStars(SS);
                    syncUI();
                    if (a[k]) P.toast('⭐ Bintang didapat!');
                    if (P.countStars(SS, N) === 3) {
                        P.boom();
                        P.toast('🎉 Misi selesai! 3 bintang!');
                    }
                });
            });

            const vb = document.getElementById('vid');
            if (vb) {
                const play = () => {
                    const vidId = vb.dataset.ytId;
                    const ytUrl = vb.dataset.ytUrl;
                    if (vidId) {
                        vb.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + vidId + '?autoplay=1" allow="autoplay;encrypted-media;fullscreen" allowfullscreen title="Video misi ' + N + '"></iframe>';
                    } else {
                        window.open(ytUrl, '_blank', 'noopener');
                    }
                };
                vb.addEventListener('click', play);
                vb.addEventListener('keydown', e => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        play();
                    }
                });
            }

            syncUI();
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
