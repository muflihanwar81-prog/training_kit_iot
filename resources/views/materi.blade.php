<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Materi - IoT Kids | Politeknik Negeri Batam</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700;800;900&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">
</head>

<body class="d-flex flex-column min-vh-100" id="materi-page">

    @include('partials.header')

@php
    $levels = collect($materi)
        ->reject(fn ($item) => $item['slug'] === 'saklar-crowpi')
        ->values()
        ->map(function ($item, $idx) {
            return [
                'number' => $idx + 1,
                'label' => 'Level ' . ($idx + 1),
                'slug' => $item['slug'],
                'judul' => $item['judul'],
                'ringkas' => $item['ringkas'],
                'topik' => collect($item['bagian'] ?? [])->pluck('judul')->values()->all(),
                'url' => route('materi.show', $item['slug']),
            ];
        })
        ->all();
@endphp

    <main class="materi-main">
        <div class="container">

            <div class="level-header-bar">
                <div>
                    <h2 class="level-heading">Peta Perjalanan Belajar IoT Kids</h2>
                    <p class="level-sub">Selesaikan setiap level secara berurutan dari Level 1 sampai Level {{ count($levels) }}!</p>
                </div>
                <div class="level-summary-actions">
                    <div class="realtime-progress-box" aria-live="polite">
                        <div class="realtime-progress-top">
                            <span id="levelProgressText">⭐ 0 / {{ count($levels) }} Bintang</span>
                            <span class="realtime-pct" id="levelProgressPct">0%</span>
                        </div>
                        <div class="realtime-track">
                            <div class="realtime-fill" id="levelProgressFill" style="width: 0%"></div>
                        </div>
                    </div>
                    <button type="button" class="btn-reset-progress" id="btnResetProgress" hidden>Ulangi Progres</button>
                </div>
            </div>

            <section class="level-map-card" id="levelMapCard" aria-label="Peta Perjalanan Level Materi">
                {{-- Dekorasi hidup bertema IoT & Game Anak --}}
                <div class="map-decorations" aria-hidden="true">
                    <svg class="map-deco map-deco-cloud cloud-1" viewBox="0 0 120 60">
                        <path d="M25 48h72a15 15 0 0 0 2-30 22 22 0 0 0-42-6 18 18 0 0 0-32 10 14 14 0 0 0 0 26z" fill="#E9F0FF"/>
                    </svg>
                    <svg class="map-deco map-deco-cloud cloud-2" viewBox="0 0 120 60">
                        <path d="M25 48h72a15 15 0 0 0 2-30 22 22 0 0 0-42-6 18 18 0 0 0-32 10 14 14 0 0 0 0 26z" fill="#EDF3FF"/>
                    </svg>
                    <svg class="map-deco map-deco-star deco-star-1" viewBox="0 0 24 24">
                        <path d="M12 2l2.6 5.5 6 .9-4.3 4.2 1 6-5.3-2.8-5.3 2.8 1-6L3.4 8.4l6-.9z" fill="#FFBE65"/>
                    </svg>
                    <svg class="map-deco map-deco-star deco-star-2" viewBox="0 0 24 24">
                        <path d="M12 2l2.6 5.5 6 .9-4.3 4.2 1 6-5.3-2.8-5.3 2.8 1-6L3.4 8.4l6-.9z" fill="#8FB1FF"/>
                    </svg>
                    <svg class="map-deco map-deco-iot deco-wifi" viewBox="0 0 48 48" fill="none" stroke="#8FB1FF" stroke-width="4" stroke-linecap="round">
                        <path d="M8 20q16-14 32 0"/>
                        <path d="M15 28q9-8 18 0"/>
                        <circle cx="24" cy="36" r="3" fill="#FFBE65" stroke="none"/>
                    </svg>
                    <svg class="map-deco map-deco-iot deco-chip" viewBox="0 0 48 48" fill="none" stroke="#B7C9F8" stroke-width="3" stroke-linecap="round">
                        <rect x="13" y="13" width="22" height="22" rx="5" fill="#F4F7FF"/>
                        <path d="M20 7v6M28 7v6M20 35v6M28 35v6M7 20h6M7 28h6M35 20h6M35 28h6"/>
                        <circle cx="24" cy="24" r="4" fill="#FFBE65" stroke="none"/>
                    </svg>
                    <svg class="map-deco map-deco-iot deco-bulb" viewBox="0 0 48 48" fill="none" stroke="#FFBE65" stroke-width="3.2" stroke-linecap="round">
                        <path d="M16 22a8 8 0 1 1 16 0c0 4-3 6-3 9H19c0-3-3-5-3-9z" fill="#FFF4DC"/>
                        <path d="M20 35h8M22 39h4"/>
                    </svg>
                </div>

                <div class="confetti-layer" id="confettiLayer" aria-hidden="true"></div>

                <div class="learning-path-stage" id="learningPathStage">
                    <svg class="learning-path-svg" id="learningPathSvg" aria-hidden="true">
                        <defs>
                            <linearGradient id="lightFlowGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#8FB1FF"/>
                                <stop offset="50%" stop-color="#FFBE65"/>
                                <stop offset="100%" stop-color="#66C4FF"/>
                            </linearGradient>
                        </defs>
                        <path id="pathBase" class="path-base" d=""/>
                        <path id="pathProgress" class="path-progress" d=""/>
                        <path id="pathLightFlow" class="path-light-flow" d=""/>
                    </svg>

                    @foreach ($levels as $lvl)
                        <button type="button"
                            class="level-node node-pos-{{ $lvl['number'] }} {{ $lvl['number'] === 1 ? 'is-active' : 'is-locked' }}"
                            data-level="{{ $lvl['number'] }}"
                            data-slug="{{ $lvl['slug'] }}"
                            aria-label="Pilih {{ $lvl['label'] }}: {{ $lvl['judul'] }}">

                            <div class="level-float-wrap">
                                <div class="level-stars" aria-hidden="true">
                                    <svg class="star-sm" viewBox="0 0 24 24"><path d="M12 2.5l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.3l-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9z"/></svg>
                                    <svg class="star-lg" viewBox="0 0 24 24"><path d="M12 2.5l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.3l-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9z"/></svg>
                                    <svg class="star-sm" viewBox="0 0 24 24"><path d="M12 2.5l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.3l-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9z"/></svg>
                                </div>

                                <div class="level-medal">
                                    <span class="medal-notch notch-t" aria-hidden="true"></span>
                                    <span class="medal-notch notch-r" aria-hidden="true"></span>
                                    <span class="medal-notch notch-b" aria-hidden="true"></span>
                                    <span class="medal-notch notch-l" aria-hidden="true"></span>

                                    <div class="level-medal-inner">
                                        <div class="level-illu" data-illu="{{ $lvl['slug'] }}">
                                            <svg viewBox="0 0 100 100" fill="none" stroke="#262756" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            @switch($lvl['slug'])
                                                @case('apa-itu-iot')
                                                    <circle cx="50" cy="52" r="24" fill="#66C4FF"/>
                                                    <path d="M26 52h48M50 28q-14 24 0 48M50 28q14 24 0 48" stroke-width="3"/>
                                                    <circle cx="18" cy="24" r="8" fill="#FFBE65"/>
                                                    <rect x="72" y="16" width="14" height="22" rx="4" fill="#FF7B7B"/>
                                                    <circle cx="82" cy="78" r="7" fill="#6EE7B7"/>
                                                    <path d="M25 30l8 8M72 36l-8 6M76 74l-8-6" stroke="#FFBE65" stroke-dasharray="3 4"/>
                                                    <path d="M14 82q8-8 16 0M18 88q4-4 8 0" stroke="#FF7B7B" stroke-width="3"/>
                                                    @break
                                                    
                                                @case('kenal-crowpi')
                                                    <path d="M40 30v-8a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8" />
                                                    <rect x="12" y="30" width="76" height="56" rx="10" fill="#4B4E96"/>
                                                    <rect x="22" y="38" width="56" height="30" rx="4" fill="#6EE7B7"/>
                                                    <path d="M32 54l6-6 8 8 8-12 14 12" stroke-width="3"/>
                                                    <circle cx="30" cy="77" r="3" fill="#FFBE65"/><circle cx="42" cy="77" r="3" fill="#FFBE65"/>
                                                    <circle cx="54" cy="77" r="3" fill="#FF7B7B"/><circle cx="66" cy="77" r="3" fill="#8CB3FF"/>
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

                                            @endswitch
                                            </svg>
                                        </div>
                                        <span class="level-chip">Lv. {{ $lvl['number'] }}</span>
                                    </div>

                                    <span class="level-corner-badge lock-badge" aria-hidden="true" @if ($lvl['number'] === 1) hidden @endif>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="5" y="11" width="14" height="10" rx="3"/>
                                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                        </svg>
                                    </span>
                                    <span class="level-corner-badge done-badge" aria-hidden="true" hidden>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                </div>

                                <div class="level-meta">
                                    <span class="level-title">{{ $lvl['judul'] }}</span>
                                    <span class="level-status {{ $lvl['number'] === 1 ? 'status-active' : 'status-locked' }}" data-status-badge="{{ $lvl['number'] }}">
                                        {{ $lvl['number'] === 1 ? 'Aktif' : 'Terkunci' }}
                                    </span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>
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
        function showToast(message, icon = '✨') {
            const t = document.getElementById('toast');
            document.getElementById('toast-icon').textContent = icon;
            document.getElementById('toast-message').textContent = message;
            clearTimeout(toastTimer);
            t.classList.add('show');
            toastTimer = setTimeout(() => t.classList.remove('show'), 3400);
        }

        (() => {
            const STORAGE_KEY = 'iot_kids_materi_levels_v1';
            const JUST_COMPLETED_KEY = 'iot_kids_materi_just_completed';
            const levelsData = @json($levels);

            const stage = document.getElementById('learningPathStage');
            const pathSvg = document.getElementById('learningPathSvg');
            const pathBase = document.getElementById('pathBase');
            const pathProgress = document.getElementById('pathProgress');
            const pathLightFlow = document.getElementById('pathLightFlow');
            const confettiLayer = document.getElementById('confettiLayer');

            const progressText = document.getElementById('levelProgressText');
            const progressPct = document.getElementById('levelProgressPct');
            const progressFill = document.getElementById('levelProgressFill');
            const resetBtn = document.getElementById('btnResetProgress');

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

            function getStatusForIndex(idx, progress) {
                const lvl = levelsData[idx];
                if (!lvl) return 'locked';
                if (progress.completed.includes(lvl.slug)) return 'done';
                if (idx === 0) return 'active';
                const prevSlug = levelsData[idx - 1].slug;
                return progress.completed.includes(prevSlug) ? 'active' : 'locked';
            }

            const statusLabels = {
                locked: 'Terkunci',
                active: 'Sedang Dipelajari',
                done: 'Selesai'
            };

            const statusClasses = {
                locked: 'status-locked',
                active: 'status-active',
                done: 'status-done'
            };

            function buildSmoothCurve(points, isVertical) {
                if (points.length < 2) return '';
                let d = `M ${points[0].x.toFixed(1)} ${points[0].y.toFixed(1)}`;
                for (let i = 0; i < points.length - 1; i++) {
                    const p1 = points[i];
                    const p2 = points[i + 1];
                    if (isVertical) {
                        const my = (p1.y + p2.y) / 2;
                        d += ` C ${p1.x.toFixed(1)} ${my.toFixed(1)}, ${p2.x.toFixed(1)} ${my.toFixed(1)}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
                    } else {
                        const mx = (p1.x + p2.x) / 2;
                        d += ` C ${mx.toFixed(1)} ${p1.y.toFixed(1)}, ${mx.toFixed(1)} ${p2.y.toFixed(1)}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
                    }
                }
                return d;
            }

            function drawLearningPath() {
                if (!stage || !pathSvg || !pathBase || !pathProgress || !pathLightFlow) return;
                const stageRect = stage.getBoundingClientRect();
                if (!stageRect.width || !stageRect.height) return;

                pathSvg.setAttribute('viewBox', `0 0 ${stageRect.width} ${stageRect.height}`);

                const points = [];
                levelsData.forEach((lvl) => {
                    const medal = stage.querySelector(`.level-node[data-level="${lvl.number}"] .level-medal`);
                    if (!medal) return;
                    const r = medal.getBoundingClientRect();
                    points.push({
                        x: r.left - stageRect.left + r.width / 2,
                        y: r.top - stageRect.top + r.height / 2
                    });
                });

                const isVertical = window.innerWidth <= 991;
                const fullD = buildSmoothCurve(points, isVertical);
                pathBase.setAttribute('d', fullD);
                pathLightFlow.setAttribute('d', fullD);

                const progress = readProgress();
                let highestUnlockedIdx = 0;
                levelsData.forEach((lvl, idx) => {
                    if (getStatusForIndex(idx, progress) !== 'locked') {
                        highestUnlockedIdx = idx;
                    }
                });

                const unlockedPoints = points.slice(0, highestUnlockedIdx + 1);
                pathProgress.setAttribute('d', buildSmoothCurve(unlockedPoints, isVertical));
            }

            function spawnRipple(node, event, isLocked) {
                const medal = node.querySelector('.level-medal');
                if (!medal) return;
                const rect = medal.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'stage-ripple' + (isLocked ? ' is-locked-ripple' : '');
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';

                if (event && event.clientX && event.clientY) {
                    ripple.style.left = (event.clientX - rect.left - size / 2) + 'px';
                    ripple.style.top = (event.clientY - rect.top - size / 2) + 'px';
                } else {
                    ripple.style.left = '0px';
                    ripple.style.top = '0px';
                }

                medal.appendChild(ripple);
                ripple.addEventListener('animationend', () => ripple.remove());
            }

            function launchCelebrationConfetti(targetNode) {
                if (!confettiLayer || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const colors = ['#316BFF', '#FFBE65', '#0FBD8C', '#66C4FF', '#FF777D'];
                const layerRect = confettiLayer.getBoundingClientRect();
                const targetRect = targetNode ? targetNode.querySelector('.level-medal').getBoundingClientRect() : layerRect;
                const originX = targetNode ? (targetRect.left - layerRect.left + targetRect.width / 2) : layerRect.width / 2;
                const originY = targetNode ? (targetRect.top - layerRect.top + targetRect.height / 2) : layerRect.height / 2;

                for (let i = 0; i < 28; i++) {
                    const piece = document.createElement('span');
                    const isStar = i % 3 === 0;
                    piece.className = 'confetti-piece' + (isStar ? ' is-star' : '');
                    piece.style.left = originX + 'px';
                    piece.style.top = originY + 'px';
                    if (isStar) {
                        piece.textContent = '★';
                        piece.style.color = colors[i % colors.length];
                    } else {
                        piece.style.backgroundColor = colors[i % colors.length];
                    }
                    const angle = (Math.PI * 2 * i) / 28 + (Math.random() - 0.5) * 0.4;
                    const dist = 60 + Math.random() * 110;
                    piece.style.setProperty('--tx', `${Math.cos(angle) * dist}px`);
                    piece.style.setProperty('--ty', `${Math.sin(angle) * dist - 20}px`);
                    piece.style.setProperty('--rot', `${Math.round(Math.random() * 520 - 260)}deg`);
                    confettiLayer.appendChild(piece);
                    piece.addEventListener('animationend', () => piece.remove());
                }
            }

            function checkJustCompleted() {
                try {
                    const slug = localStorage.getItem(JUST_COMPLETED_KEY);
                    if (!slug) return;
                    localStorage.removeItem(JUST_COMPLETED_KEY);

                    const idx = levelsData.findIndex((l) => l.slug === slug);
                    if (idx === -1) return;
                    const node = document.querySelector(`.level-node[data-slug="${slug}"]`);
                    if (node) {
                        node.classList.add('just-completed');
                        setTimeout(() => node.classList.remove('just-completed'), 1400);
                        setTimeout(() => launchCelebrationConfetti(node), 120);
                    }
                    const next = levelsData[idx + 1];
                    if (next) {
                        showToast(`Hebat! ${levelsData[idx].label} selesai, ${next.label} terbuka!`, '🎉');
                    } else {
                        showToast(`Luar biasa! Semua ${levelsData.length} level berhasil kamu selesaikan!`, '🏆');
                    }
                } catch (e) {}
            }

            function renderLevels() {
                const progress = readProgress();
                let doneCount = 0;

                levelsData.forEach((lvl, idx) => {
                    const status = getStatusForIndex(idx, progress);
                    if (status === 'done') doneCount++;

                    const node = document.querySelector(`.level-node[data-level="${lvl.number}"]`);
                    if (!node) return;

                    node.classList.remove('is-locked', 'is-active', 'is-done');
                    node.classList.add('is-' + status);

                    const badge = node.querySelector(`[data-status-badge="${lvl.number}"]`);
                    if (badge) {
                        badge.className = 'level-status ' + statusClasses[status];
                        badge.textContent = statusLabels[status];
                    }

                    const lockBadge = node.querySelector('.lock-badge');
                    const doneBadge = node.querySelector('.done-badge');
                    if (lockBadge) lockBadge.hidden = status !== 'locked';
                    if (doneBadge) doneBadge.hidden = status !== 'done';
                });

                const pct = Math.round((doneCount / levelsData.length) * 100);
                if (progressText) progressText.textContent = `⭐ ${doneCount} / ${levelsData.length} Bintang`;
                if (progressPct) progressPct.textContent = `${pct}%`;
                if (progressFill) progressFill.style.width = `${pct}%`;
                if (resetBtn) resetBtn.hidden = doneCount === 0;

                requestAnimationFrame(drawLearningPath);
            }

            document.querySelectorAll('.level-node').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const idx = levelsData.findIndex((l) => l.number === Number(btn.dataset.level));
                    if (idx === -1) return;
                    const lvl = levelsData[idx];
                    const progress = readProgress();
                    const status = getStatusForIndex(idx, progress);

                    spawnRipple(btn, e, status === 'locked');

                    if (status === 'locked') {
                        const prev = levelsData[idx - 1];
                        btn.classList.remove('is-shake');
                        void btn.offsetWidth;
                        btn.classList.add('is-shake');
                        setTimeout(() => btn.classList.remove('is-shake'), 420);
                        showToast(`Stage harus diselesaikan berurutan! Selesaikan ${prev.label} (${prev.judul}) dulu ya.`, '🔒');
                        return;
                    }

                    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    if (reduceMotion) {
                        window.location.href = lvl.url;
                    } else {
                        setTimeout(() => {
                            window.location.href = lvl.url;
                        }, 160);
                    }
                });
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    localStorage.removeItem(STORAGE_KEY);
                    localStorage.removeItem(JUST_COMPLETED_KEY);
                    localStorage.removeItem('iot_kids_materi_cards_v1');
                    renderLevels();
                    showToast('Progres perjalanan direset! Mulai lagi dari Level 1.', '🔄');
                });
            }

            window.addEventListener('resize', drawLearningPath);
            if (window.ResizeObserver && stage) {
                new ResizeObserver(drawLearningPath).observe(stage);
            }
            document.addEventListener('DOMContentLoaded', () => {
                renderLevels();
                checkJustCompleted();
            });
            window.addEventListener('pageshow', () => {
                renderLevels();
                checkJustCompleted();
            });
            renderLevels();
        })();
    </script>
</body>
</html>