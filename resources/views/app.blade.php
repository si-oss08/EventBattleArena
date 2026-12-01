<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: #060a10;
            }

            html.dark {
                background-color: #060a10;
            }
        </style>

        {{-- Splash screen --}}
        <style>
            :root {
                /* Palet splash mengikuti tema BattleArena (resources/css/app.css) */
                --bg: #060a10;
                --splash-accent: #2ee59b;
                --splash-accent-hover: #5cf7b4;
                --splash-violet: #8b7bff;
                --splash-warning: #f5b83d;
                --splash-danger: #ff4d6d;
                --splash-ink: #f1f6ff;
                --s: 1;
            }

            #splash,
            #splash * {
                box-sizing: border-box;
            }

            #splash {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: grid;
                place-items: center;
                background:
                    radial-gradient(ellipse 80% 50% at 50% -10%, rgb(46 229 155 / 0.09), transparent 60%),
                    radial-gradient(ellipse 60% 40% at 90% 0%, rgb(139 123 255 / 0.07), transparent 60%),
                    var(--bg);
                color: var(--splash-ink);
                font: 16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
                padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
                transition: opacity .3s ease, visibility .3s;
            }

            #splash.done {
                opacity: 0;
                visibility: hidden;
            }

            #splash svg {
                width: min(78vmin, 720px);
                height: auto;
                aspect-ratio: 1;
                overflow: visible;
                animation: splash-fadein calc(var(--s) * .15s) ease-out both;
            }

            @keyframes splash-fadein {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            #splash .draw {
                stroke-dasharray: 1;
                stroke-dashoffset: 0;
                fill: none;
                stroke-linecap: round;
            }

            #splash .spoke {
                animation: splash-draw calc(var(--s) * .45s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * var(--i) * .02s) both;
            }

            #splash .ring {
                animation: splash-draw calc(var(--s) * .5s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * (.12s + var(--k) * .09s + var(--i) * .012s)) both;
            }

            @keyframes splash-draw {
                from { stroke-dashoffset: 1; }
                to { stroke-dashoffset: 0; }
            }

            #splash .node {
                transform-box: fill-box;
                transform-origin: center;
                animation: splash-pop calc(var(--s) * .3s) cubic-bezier(.3, 1.6, .5, 1) calc(var(--s) * var(--d)) both;
            }

            @keyframes splash-pop {
                from { transform: scale(0); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }

            #splash .bang {
                transform-box: fill-box;
                transform-origin: center;
                animation: splash-bangin calc(var(--s) * .45s) cubic-bezier(.3, 1.5, .5, 1) calc(var(--s) * .15s) both,
                           splash-beat calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2;
            }

            @keyframes splash-bangin {
                from { transform: scale(.35); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }

            @keyframes splash-beat {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.07); }
            }

            #splash .halo {
                animation: splash-halo calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2,
                           splash-haloin calc(var(--s) * .5s) ease-out calc(var(--s) * .15s) both;
                transform-box: fill-box;
                transform-origin: center;
            }

            @keyframes splash-halo {
                0%, 100% { opacity: .55; }
                50% { opacity: 1; }
            }

            @keyframes splash-haloin {
                from { opacity: 0; }
                to { opacity: .55; }
            }

            #splash .shard {
                transform-box: fill-box;
                transform-origin: center;
                animation: splash-shard calc(var(--s) * .9s) cubic-bezier(.2, .8, .3, 1) calc(var(--s) * var(--d)) both;
            }

            @keyframes splash-shard {
                0% { transform: translate(var(--tx), var(--ty)) scale(.2); opacity: 0; }
                35% { transform: translate(0, 0) scale(1); opacity: 1; }
                100% { transform: translate(var(--ox), var(--oy)) rotate(var(--r)) scale(.9); opacity: .8; }
            }

            @media (prefers-reduced-motion: reduce) {
                #splash svg,
                #splash .spoke,
                #splash .ring,
                #splash .node,
                #splash .bang,
                #splash .halo,
                #splash .shard {
                    animation: none !important;
                }
            }
        </style>

        <link rel="icon" href="/favicon/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">

        @fonts

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                /* ====== Pengaturan ====== */
                const DURATION = 2000;
                const FADE = 300;

                const splash = document.getElementById('splash');

                if (! splash) {
                    return;
                }

                const svg = document.getElementById('art');
                document.documentElement.style.setProperty('--s', DURATION / 2000);

                /* Angka acak yang konsisten (supaya tampilan selalu sama) */
                let seed = 7;
                const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

                const C = 512, SPOKES = 12;
                const pt = (a, r) => [C + Math.cos(a) * r, C + Math.sin(a) * r];
                const f = n => n.toFixed(1);
                const deg = d => d * Math.PI / 180;
                const angles = Array.from({length: SPOKES}, (_, i) => -Math.PI / 2 + i * 2 * Math.PI / SPOKES);
                const rings = [105, 165, 235, 315, 385, 440];

                /* Dua area jaring yang "rusak": kanan-atas dan kiri-bawah */
                const damaged = [deg(-42), deg(138)];
                const inDamage = (a, span = 28) => damaged.some(c => {
                    let d = Math.abs(((a - c) * 180 / Math.PI + 540) % 360 - 180);
                    return d < span;
                });

                let defs = `
                    <defs>
                        <linearGradient id="web" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#2ee59b"/><stop offset="1" stop-color="#5cf7b4"/>
                        </linearGradient>
                        <linearGradient id="bang" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#f5b83d"/><stop offset="1" stop-color="#ff4d6d"/>
                        </linearGradient>
                        <radialGradient id="halo">
                            <stop offset="0" stop-color="#ff4d6d" stop-opacity=".55"/>
                            <stop offset="1" stop-color="#ff4d6d" stop-opacity="0"/>
                        </radialGradient>
                        <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="7" result="b"/>
                            <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                    </defs>`;

                /* Garis jari-jari */
                let spokes = '';
                angles.forEach((a, i) => {
                    let R = 440 + (rnd() - .5) * 20;
                    if (inDamage(a, 30) && rnd() > .45) R *= .62;
                    const [x1, y1] = pt(a, 70), [x2, y2] = pt(a, R);
                    spokes += `<path class="draw spoke" pathLength="1" style="--i:${i}" d="M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}"/>`;
                });

                /* Lingkaran jaring (melengkung ke dalam) + titik simpul */
                let ringsSvg = '', nodes = '';
                rings.forEach((r, k) => {
                    for (let i = 0; i < SPOKES; i++) {
                        const a1 = angles[i], a2 = a1 + 2 * Math.PI / SPOKES, am = (a1 + a2) / 2;
                        if (k >= 2 && inDamage(am) && rnd() > .35) continue;
                        const [x1, y1] = pt(a1, r), [x2, y2] = pt(a2, r), [cx, cy] = pt(am, r * .88);
                        ringsSvg += `<path class="draw ring" pathLength="1" style="--k:${k};--i:${i}" d="M${f(x1)} ${f(y1)}Q${f(cx)} ${f(cy)} ${f(x2)} ${f(y2)}"/>`;
                    }
                    angles.forEach((a, i) => {
                        if (inDamage(a, 24) && k >= 2) return;
                        const show = (k === 5 && i % 2 === 0) || (k === 4 && i % 3 === 1) || (k === 2 && i % 4 === 0) || (k === 3 && rnd() > .8);
                        if (! show) return;
                        const [x, y] = pt(a, r);
                        const big = k >= 4;
                        nodes += `<circle class="node" style="--d:${(.55 + k * .05 + rnd() * .2).toFixed(2)}s" cx="${f(x)}" cy="${f(y)}" r="${big ? 11 : 8}" fill="#5cf7b4"/>`;
                    });
                });

                /* Serpihan merah */
                let shards = '';
                damaged.forEach(c => {
                    for (let n = 0; n < 40; n++) {
                        const a = c + (rnd() - .5) * deg(64);
                        const r = 190 + Math.pow(rnd(), .8) * 250;
                        const [x, y] = pt(a, r);
                        const size = 7 + rnd() * 15;
                        const col = ['#ff4d6d', '#f5b83d', '#ff4d6d', '#ff7a95'][Math.floor(rnd() * 4)];
                        const tx = -Math.cos(a) * 70, ty = -Math.sin(a) * 70;
                        const ox = Math.cos(a) * (10 + rnd() * 26), oy = Math.sin(a) * (10 + rnd() * 26);
                        const sliver = rnd() > .82;
                        const w = sliver ? size * 1.8 : size, h = sliver ? size * .35 : size * (.7 + rnd() * .5);
                        shards += `<rect class="shard" style="--d:${(.7 + rnd() * .3).toFixed(2)}s;--tx:${f(tx)}px;--ty:${f(ty)}px;--ox:${f(ox)}px;--oy:${f(oy)}px;--r:${f((rnd() - .5) * 80)}deg"
                            x="${f(x - w / 2)}" y="${f(y - h / 2)}" width="${f(w)}" height="${f(h)}" fill="${col}" ${sliver ? `transform="rotate(${f(rnd() * 180)} ${f(x)} ${f(y)})"` : ''}/>`;
                    }
                });

                /* Tanda seru */
                const bang = `
                    <circle class="halo" cx="512" cy="512" r="190" fill="url(#halo)"/>
                    <g class="bang" filter="url(#glow)">
                        <path d="M476 402Q476 368 512 368Q548 368 548 402L535 558Q533 584 512 584Q491 584 489 558Z" fill="url(#bang)"/>
                        <circle cx="512" cy="629" r="31" fill="url(#bang)"/>
                    </g>`;

                svg.innerHTML = defs +
                    `<g stroke="url(#web)" stroke-width="7" filter="url(#glow)">${spokes}${ringsSvg}</g>` +
                    `<g filter="url(#glow)">${nodes}</g>` + shards + bang;

                /* ====== Selesai: pudar lalu lepas dari halaman ====== */
                const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                const total = reduce ? 700 : DURATION;
                let finished = false;
                const finish = () => {
                    if (finished) return;
                    finished = true;
                    splash.classList.add('done');
                    setTimeout(() => {
                        splash.remove();
                        window.dispatchEvent(new Event('splash:done'));
                    }, FADE);
                };
                setTimeout(finish, total - FADE);
                splash.addEventListener('click', finish);
            });
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <div id="splash" role="img" aria-label="Memuat">
            <svg id="art" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"></svg>
        </div>

        <x-inertia::app />
    </body>
</html>
