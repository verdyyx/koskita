<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('koskita.nama') }} - Kos Nyaman, Bersih, dan Harga Jelas</title>
    <meta name="description" content="Lihat kamar kos yang tersedia, harga, dan fasilitas. Pesan langsung lewat WhatsApp.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap"></noscript>

    <script>
        (function () {
            var root = document.documentElement;
            try {
                var savedTheme = localStorage.getItem('koskita-theme');
                if (savedTheme === 'light') {
                    root.setAttribute('data-theme', 'light');
                    root.style.colorScheme = 'light';
                } else {
                    root.style.colorScheme = 'dark';
                }
            } catch (e) {}
            root.classList.add('home-lazy-ready');
            setTimeout(function () {
                if (!window.__homeLazyBooted) {
                    root.classList.remove('home-lazy-ready');
                }
            }, 1800);
        })();
    </script>

    <style>
        :root {
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-soft: #8fb0ff;
            --bg-top: #0b1230;
            --bg-bottom: #05070f;
            --field: #0f1426;
            --field-line: rgba(255, 255, 255, .08);
            --text: #f1f5ff;
            --muted: #8b95b0;
            --ok: #4ade80;
            --bad: #fca5a5;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 80px; }

        body {
            font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--text);
            background: var(--bg-bottom);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

        /* Navbar */
        .nav { position: sticky; top: 0; z-index: 30; background: rgba(11, 18, 48, .82); backdrop-filter: blur(12px); border-bottom: 1px solid var(--field-line); }
        .nav-in { display: flex; align-items: center; justify-content: space-between; height: 66px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 9px; color: var(--accent-soft); font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em; }
        .brand svg { width: 28px; height: 28px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .menu { display: flex; gap: 26px; }
        .menu a { color: var(--muted); font-weight: 500; font-size: .95rem; transition: color .15s; }
        .menu a:hover { color: var(--text); }
        .pill {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 24px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .3);
            border: 0;
            cursor: pointer;
            font-family: inherit;
            transition:
                transform .42s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .42s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                box-shadow .42s cubic-bezier(0.22, 1, 0.36, 1),
                padding .38s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .pill:hover {
            background: var(--accent-dark);
            border-radius: 14px;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .42);
        }
        .pill:active {
            transform: translateY(0) scale(0.95);
            border-radius: 999px;
            transition-duration: .14s;
        }

        /* Morph liquid glow surface untuk semua tombol interaktif */
        .pill::before,
        .aksi.ya::before,
        .aksi.lihat::before,
        .btn-buka-ulasan::before,
        .ulasan-ajakan a::before,
        .filter-btn::before {
            content: '';
            position: absolute;
            left: var(--mx, 50%);
            top: var(--my, 50%);
            width: 140%;
            aspect-ratio: 1;
            border-radius: 44% 56% 52% 48% / 48% 44% 56% 52%;
            background: radial-gradient(circle, rgba(255, 255, 255, .24) 0%, rgba(143, 176, 255, .08) 45%, transparent 72%);
            transform: translate(-50%, -50%) scale(0);
            opacity: 0;
            pointer-events: none;
            z-index: -1;
            transition:
                transform .55s cubic-bezier(0.22, 1, 0.36, 1),
                opacity .38s ease,
                border-radius .55s ease;
        }
        .pill:hover::before,
        .aksi.ya:hover::before,
        .aksi.lihat:hover::before,
        .btn-buka-ulasan:hover::before,
        .ulasan-ajakan a:hover::before,
        .filter-btn:hover::before {
            transform: translate(-50%, -50%) scale(1.15) rotate(18deg);
            border-radius: 50%;
            opacity: 1;
        }
        .pill.is-morphing-submit,
        .btn-buka-ulasan.is-morphing-submit {
            border-radius: 999px;
            transform: scale(0.97);
            opacity: .88;
        }

        /* Tombol kanan navbar + Theme Toggle */
        .nav-kanan { display: flex; align-items: center; gap: 10px; }
        .theme-toggle {
            position: relative;
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 50%;
            border: 1px solid var(--field-line);
            background: rgba(255, 255, 255, .07);
            color: var(--accent-soft);
            cursor: pointer;
            transition:
                transform .4s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .4s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                border-color .28s ease,
                color .25s ease,
                box-shadow .38s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .theme-toggle:hover {
            border-radius: 14px;
            background: rgba(37, 99, 235, .18);
            border-color: rgba(143, 176, 255, .45);
            color: #fff;
            transform: translateY(-1px) scale(1.04);
        }
        .theme-toggle:active {
            transform: scale(0.92);
            border-radius: 50%;
        }
        .theme-toggle svg {
            position: absolute;
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .42s cubic-bezier(0.22, 1, 0.36, 1), opacity .28s ease;
        }
        .theme-toggle .ikon-matahari { opacity: 1; transform: rotate(0deg) scale(1); }
        .theme-toggle .ikon-bulan { opacity: 0; transform: rotate(-65deg) scale(0.5); }
        html[data-theme="light"] .theme-toggle .ikon-matahari { opacity: 0; transform: rotate(65deg) scale(0.5); }
        html[data-theme="light"] .theme-toggle .ikon-bulan { opacity: 1; transform: rotate(0deg) scale(1); }

        /* Floating Liquid Glass Bottom Dock (iOS 26/27 style, khusus mobile) */
        .bottom-dock {
            display: none;
        }

        /* Hero */
        .hero {
        position: relative;
        overflow: visible;
        padding: 84px 0 110px;
        text-align: center;

        background-image:
            linear-gradient(180deg, rgba(11, 18, 48, .72), rgba(5, 7, 15, .96)),
            var(--hero-img, linear-gradient(135deg, #13204f, #0b1230));

        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
        .rings-wrap { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
        .rings { position: absolute; top: -200px; left: 50%; width: 0; height: 0; pointer-events: none; }
        .rings span { position: absolute; top: 50%; left: 50%; border: 1px solid rgba(255, 255, 255, .06); border-radius: 50%; transform: translate(-50%, -50%); }
        .rings span:nth-child(1) { width: 560px; height: 560px; }
        .rings span:nth-child(2) { width: 820px; height: 820px; }
        .rings span:nth-child(3) { width: 1080px; height: 1080px; }
        .hero .wrap { position: relative; }
        .hero h1 { font-size: clamp(1.9rem, 5vw, 3.1rem); line-height: 1.15; letter-spacing: -0.02em; font-weight: 800; max-width: 720px; margin: 0 auto 14px; }
        .hero p { color: #c3cbe3; max-width: 520px; margin: 0 auto 34px; }

        /* Animasi teks Hero */
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            opacity: 0;
            animation: heroFadeUp .78s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: 0.08s;
        }

        .hero p {
            opacity: 0;
            animation: heroFadeUp .78s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: 0.12s;
        }

        .hero .cari {
            opacity: 0;
            animation: heroFadeUp .78s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: 0.16s;
        }

        /* Menghormati pengaturan pengurangan animasi */
        @media (prefers-reduced-motion: reduce) {
            .hero h1,
            .hero p,
            .hero .cari {
                opacity: 1;
                animation: none;
                transform: none;
            }
        }

        /* Kolom cari */
        .cari { max-width: 820px; margin: 0 auto; padding: 10px; display: flex; gap: 10px; align-items: center; background: rgba(15, 20, 38, .92); border: 1px solid var(--field-line); border-radius: 999px; box-shadow: 0 18px 50px rgba(0, 0, 0, .45); position: relative; z-index: 10; }
        .cari .kolom { flex: 1; display: flex; align-items: center; gap: 10px; padding: 0 18px; }
        .cari .kolom svg { width: 20px; height: 20px; flex: none; fill: none; stroke: var(--muted); stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .cari input[type=text] { width: 100%; height: 46px; background: none; border: 0; color: var(--text); font: inherit; font-size: .98rem; }
        .cari input[type=text]::placeholder { color: #5d6786; }
        .cari input[type=text]:focus { outline: none; }
        .filter-btn {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            list-style: none;
            cursor: pointer;
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid var(--accent);
            color: var(--accent-soft);
            font-weight: 600;
            font-size: .92rem;
            white-space: nowrap;
            transition:
                transform .38s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .38s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                color .25s ease,
                border-color .28s ease,
                box-shadow .38s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .filter-btn:hover {
            border-radius: 14px;
            background: rgba(37, 99, 235, .14);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, .22);
        }
        .filter-btn:active { transform: scale(0.95); }
        .filter[open] .filter-btn {
            border-radius: 14px;
            background: rgba(37, 99, 235, .24);
            border-color: var(--accent-soft);
            color: #fff;
        }
        .filter-btn::-webkit-details-marker { display: none; }
        .filter { position: static; }
        .filter-panel {
            position: absolute;
            right: 120px;
            top: calc(100% + 10px);
            width: 280px;
            text-align: left;
            background: var(--field);
            border: 1px solid var(--field-line);
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .5);
            z-index: 20;
            transform-origin: top right;
            animation: panelMorphIn .32s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes panelMorphIn {
            from { opacity: 0; transform: translateY(-8px) scale(0.94); border-radius: 28px; }
            to { opacity: 1; transform: translateY(0) scale(1); border-radius: 20px; }
        }
        .filter-panel label { display: block; font-size: .82rem; color: var(--muted); margin: 10px 0 5px; }
        .filter-panel label:first-child { margin-top: 0; }
        .filter-panel select { width: 100%; height: 42px; padding: 0 14px; background: var(--bg-top); color: var(--text); border: 1px solid var(--field-line); border-radius: 999px; font: inherit; }

        /* Statistik */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-top: -48px; position: relative; z-index: 2; }
        .stat { background: var(--field); border: 1px solid var(--field-line); border-radius: 20px; padding: 20px 22px; }
        .stat b { display: block; font-size: 1.55rem; font-weight: 800; color: var(--accent-soft); }
        .stat span { color: var(--muted); font-size: .9rem; }

        /* Seksi */
        section { padding: 70px 0 0; }
        h2 { font-size: clamp(1.4rem, 3vw, 1.9rem); font-weight: 700; letter-spacing: -0.01em; margin-bottom: 6px; }
        .sub { color: var(--muted); margin-bottom: 26px; max-width: 560px; }

        /* Tab harga + morphing indicator */
        .tabs {
            position: relative;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--field-line);
            margin-bottom: 8px;
            padding-bottom: 2px;
        }
        .tab {
            position: relative;
            z-index: 1;
            padding: 10px 18px;
            color: var(--muted);
            font-weight: 600;
            font-size: .92rem;
            border-radius: 999px;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            transition:
                color .25s ease,
                background-color .28s ease,
                border-radius .36s cubic-bezier(0.22, 1, 0.36, 1),
                transform .36s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .tab:hover { color: var(--text); border-radius: 12px; background: rgba(255, 255, 255, .04); }
        .tab:active { transform: scale(0.95); }
        .tab.aktif { color: var(--accent-soft); }
        .tabs.has-indicator .tab.aktif { border-color: transparent; }
        .tab-indicator {
            position: absolute;
            left: 0;
            bottom: 2px;
            height: calc(100% - 6px);
            border-radius: 12px;
            background: rgba(37, 99, 235, .16);
            border: 1px solid rgba(143, 176, 255, .32);
            box-shadow: 0 4px 16px rgba(37, 99, 235, .18);
            pointer-events: none;
            opacity: 0;
            transition:
                transform .42s cubic-bezier(0.22, 1, 0.36, 1),
                width .42s cubic-bezier(0.22, 1, 0.36, 1),
                height .38s cubic-bezier(0.22, 1, 0.36, 1),
                opacity .25s ease,
                border-radius .42s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .tab-indicator.ready { opacity: 1; }
        .meta { color: var(--muted); font-size: .88rem; margin: 14px 0 20px; transition: opacity .28s ease, transform .35s cubic-bezier(0.22, 1, 0.36, 1); }
        .meta.is-updating { opacity: .45; transform: translateY(3px); }
        .kamar-stage {
            position: relative;
            transition: height .48s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .kamar-stage.is-animating-height { overflow: hidden; }

        /* Tombol Navigasi Slider */
        .slider-controls {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin: 18px 0 12px;
        }

        .slider-controls button {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid var(--field-line);
            background: var(--field);
            color: var(--text);
            font-size: 17px;
            cursor: pointer;
            transition:
                transform .38s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .38s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                border-color .28s ease,
                color .25s ease,
                box-shadow .38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .slider-controls button:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
            border-radius: 14px;
            transform: scale(1.08);
            box-shadow: 0 8px 20px rgba(37, 99, 235, .35);
        }
        .slider-controls button:active {
            transform: scale(0.92);
            border-radius: 50%;
        }

        @media (max-width: 760px) {
            .slider-controls {
                display: none;
            }
}

        /* Slider Daftar Kamar */
        .kamar-slider {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 8px 3px 20px;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            cursor: grab;
        }

        .kamar-slider::-webkit-scrollbar {
            display: none;
        }

        .kamar-slider:active {
            cursor: grabbing;
        }

        .kamar-slider .kartu {
            flex: 0 0 285px;
            min-width: 0;
            scroll-snap-align: start;
        }
        .kartu { background: var(--field); border: 1px solid var(--field-line); border-radius: 22px; overflow: hidden; display: flex; flex-direction: column; transition: transform .15s, border-color .15s, box-shadow .15s; }
        .kartu:hover { transform: translateY(-3px); border-color: rgba(37, 99, 235, .6); box-shadow: 0 14px 36px rgba(37, 99, 235, .18); }
       .foto { position: relative; height: 165px; overflow: hidden; background: linear-gradient(135deg, #13204f, #0b1230); display: grid; place-items: center; }
        .foto img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .foto svg { width: 54px; height: 54px; fill: none; stroke: rgba(143, 176, 255, .55); stroke-width: 1.4; stroke-linecap: round; stroke-linejoin: round; }
        .status { position: absolute; top: 12px; left: 12px; padding: 3px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; backdrop-filter: blur(6px); }
        .status.kosong { background: rgba(74, 222, 128, .16); color: var(--ok); border: 1px solid rgba(74, 222, 128, .4); }
        .status.terisi { background: rgba(252, 165, 165, .14); color: var(--bad); border: 1px solid rgba(252, 165, 165, .35); }
        .isi { padding: 18px 18px 20px; display: flex; flex-direction: column; gap: 9px; flex: 1; }
        .tipe { align-self: flex-start; display: inline-flex; align-items: center; gap: 6px; padding: 2px 11px; border-radius: 999px; background: rgba(255, 255, 255, .07); color: #c3cbe3; font-size: .76rem; font-weight: 600; }
        .tipe svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .nama { font-size: 1.12rem; font-weight: 700; }
        a.nama:hover { color: var(--accent-soft); }
        .fas { display: flex; flex-wrap: wrap; gap: 6px; }
        .fas span { background: rgba(37, 99, 235, .15); color: var(--accent-soft); padding: 2px 10px; border-radius: 999px; font-size: .78rem; }
        .harga { font-size: 1.3rem; font-weight: 800; margin-top: auto; padding-top: 6px; }
        .harga small { color: var(--muted); font-size: .82rem; font-weight: 500; }
        .aksi {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            display: block;
            text-align: center;
            padding: 11px;
            border-radius: 999px;
            font-weight: 600;
            font-size: .94rem;
            margin-top: 6px;
            transition:
                transform .42s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .42s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                border-color .28s ease,
                color .25s ease,
                box-shadow .42s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .aksi.ya { background: var(--accent); color: #fff; box-shadow: 0 8px 22px rgba(37, 99, 235, .3); }
        .aksi.ya:hover {
            background: var(--accent-dark);
            border-radius: 15px;
            transform: translateY(-2px) scale(1.015);
            box-shadow: 0 14px 28px rgba(37, 99, 235, .42);
        }
        .aksi.ya:active { transform: scale(0.96); border-radius: 999px; transition-duration: .14s; }
        .aksi.tidak { background: rgba(255, 255, 255, .06); color: var(--muted); cursor: not-allowed; }
        .aksi.lihat { background: transparent; border: 1px solid var(--field-line); color: var(--text); margin-top: 0; }
        .aksi.lihat:hover {
            border-color: var(--accent);
            background: rgba(37, 99, 235, .1);
            border-radius: 15px;
            transform: translateY(-2px);
        }
        .aksi.lihat:active { transform: scale(0.96); border-radius: 999px; transition-duration: .14s; }
        .kosongan { background: var(--field); border: 1px dashed var(--field-line); border-radius: 22px; padding: 44px 20px; text-align: center; color: var(--muted); }

        /* Kenapa + alur */
        .kotak4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .kotak4 > div { background: var(--field); border: 1px solid var(--field-line); border-radius: 22px; padding: 24px; }
        .nomor { display: inline-grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: rgba(37, 99, 235, .18); color: var(--accent-soft); margin-bottom: 14px; }
        .nomor svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .langkah { display: block; color: var(--accent-soft); font-size: .76rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 4px; }
        .kotak4 b { display: block; margin-bottom: 6px; font-size: 1.02rem; }
        .kotak4 p { color: var(--muted); font-size: .92rem; }

        /* FAQ + Layout Animation */
        .faq { max-width: 760px; display: grid; gap: 12px; }
        .faq details { background: var(--field); border: 1px solid var(--field-line); border-radius: 18px; padding: 4px 22px; overflow: hidden; transition: border-color .28s ease, box-shadow .35s ease; }
        .faq details[open] { border-color: rgba(37, 99, 235, .42); box-shadow: 0 10px 28px rgba(5, 7, 15, .32); }
        .faq summary { cursor: pointer; list-style: none; padding: 16px 0; font-weight: 600; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary::after {
            content: '+';
            color: var(--accent-soft);
            font-size: 1.3rem;
            line-height: 1;
            display: inline-block;
            transition: transform .36s cubic-bezier(0.22, 1, 0.36, 1), color .25s ease;
        }
        .faq details[open] summary::after { content: '\2212'; transform: rotate(180deg); color: #fff; }
        .faq-body { display: grid; grid-template-rows: 1fr; }
        .faq-inner { overflow: hidden; }
        .faq details p { color: var(--muted); padding-bottom: 18px; font-size: .94rem; }

        /* Kontak */
        .kontak { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
        .kontak > div { background: var(--field); border: 1px solid var(--field-line); border-radius: 22px; padding: 24px; }
        .kontak h3 { font-size: 1rem; margin-bottom: 6px; }
        .kontak p { color: var(--muted); font-size: .94rem; }
        .kontak a.tautan { display: inline-block; margin-top: 10px; color: var(--accent-soft); font-weight: 600; }
        .peta { margin-top: 18px; border-radius: 22px; overflow: hidden; border: 1px solid var(--field-line); }
        .peta iframe { width: 100%; height: 340px; border: 0; display: block; }

        /* Footer */
        footer { margin-top: 80px; background: #080d20; border-top: 1px solid var(--field-line); padding: 54px 0 0; }
        .foot-grid { display: grid; grid-template-columns: 1.4fr 1fr 1.2fr; gap: 36px; padding-bottom: 36px; }
        .foot-grid h4 { font-size: 1.05rem; font-weight: 700; margin-bottom: 14px; color: var(--text); }
        .foot-grid p { color: var(--muted); font-size: .94rem; line-height: 1.7; }
        .foot-grid ul { list-style: none; display: grid; gap: 10px; }
        .foot-grid ul a { color: var(--muted); font-size: .94rem; text-decoration: underline; text-underline-offset: 3px; text-decoration-color: rgba(139, 149, 176, .4); transition: color .15s; }
        .foot-grid ul a:hover { color: var(--accent-soft); text-decoration-color: var(--accent-soft); }
        .foot-brand { display: flex; align-items: center; gap: 9px; color: var(--accent-soft); font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; }
        .foot-brand svg { width: 26px; height: 26px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .foot-bawah { border-top: 1px solid var(--field-line); padding: 22px 0 96px; color: #5d6786; font-size: .85rem; text-align: center; }

        /* WhatsApp melayang + morph */
        .wa { position: fixed; right: 18px; bottom: 18px; z-index: 40; display: flex; align-items: center; gap: 10px; }
        .wa span {
            background: var(--field);
            border: 1px solid var(--field-line);
            padding: 8px 16px;
            border-radius: 999px;
            font-weight: 600;
            font-size: .9rem;
            transition: transform .38s cubic-bezier(0.22, 1, 0.36, 1), border-radius .38s cubic-bezier(0.22, 1, 0.36, 1), border-color .28s ease;
        }
        .wa i {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #22c55e;
            display: grid;
            place-items: center;
            box-shadow: 0 10px 26px rgba(34, 197, 94, .4);
            transition: transform .42s cubic-bezier(0.22, 1, 0.36, 1), border-radius .42s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .38s ease;
        }
        .wa:hover i { border-radius: 18px; transform: scale(1.08) rotate(-6deg); box-shadow: 0 14px 32px rgba(34, 197, 94, .52); }
        .wa:hover span { border-radius: 14px; border-color: rgba(74, 222, 128, .45); transform: translateX(-3px); }
        .wa:active i { transform: scale(0.93); border-radius: 50%; }
        .wa i svg { width: 28px; height: 28px; fill: #fff; }

        a:focus-visible, summary:focus-visible, button:focus-visible, select:focus-visible { outline: 3px solid rgba(143, 176, 255, .6); outline-offset: 2px; }

        
        /* Galeri Slider */
        .galeri-slider {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .galeri-grid {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            width: 100%;
            padding: 8px 2px 16px;
            cursor: grab;
            -webkit-overflow-scrolling: touch;
        }

        .galeri-grid::-webkit-scrollbar {
            display: none;
        }

        .galeri-grid:active {
            cursor: grabbing;
        }

        .galeri-item {
            position: relative;
            flex: 0 0 calc(33.333% - 11px);
            aspect-ratio: 4 / 3;
            padding: 0;
            border: 1px solid var(--field-line);
            border-radius: 20px;
            overflow: hidden;
            background: var(--field);
            cursor: zoom-in;
            scroll-snap-align: start;
            transition: transform .15s, border-color .15s;
        }

        .galeri-item:hover {
            transform: translateY(-3px);
            border-color: rgba(37, 99, 235, .6);
        }

        .galeri-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .galeri-item span {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 22px 14px 10px;
            text-align: left;
            color: #fff;
            font-size: .85rem;
            font-weight: 600;
            background: linear-gradient(180deg, transparent, rgba(5, 7, 15, .85));
        }

        /* Tombol Navigasi */
        .galeri-nav {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid var(--field-line);
            background: var(--field);
            color: var(--text);
            font-size: 18px;
            cursor: pointer;
            transition:
                transform .38s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .38s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                border-color .28s ease,
                color .25s ease,
                box-shadow .38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .galeri-nav:hover {
            background: var(--accent);
            border-color: var(--accent);
            border-radius: 14px;
            transform: scale(1.08);
            color: white;
            box-shadow: 0 8px 20px rgba(37, 99, 235, .35);
        }
        .galeri-nav:active {
            transform: scale(0.92);
            border-radius: 50%;
        }

        .lightbox {
            border: 0;
            background: transparent;
            color: var(--text);
            max-width: min(94vw, 980px);
            max-height: 92vh;
            margin: auto;
            overflow: visible;
        }
        .lightbox[open] {
            animation: lightboxMorphIn .36s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .lightbox::backdrop {
            background: rgba(5, 7, 15, .8);
            backdrop-filter: blur(6px);
        }
        @keyframes lightboxMorphIn {
            from { opacity: 0; transform: scale(0.9) translateY(14px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .lightbox-tutup {
            position: absolute;
            top: -16px;
            right: -12px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--field-line);
            background: var(--field);
            color: var(--text);
            font-size: 22px;
            line-height: 1;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: transform .36s cubic-bezier(0.22, 1, 0.36, 1), border-radius .36s cubic-bezier(0.22, 1, 0.36, 1), background-color .25s ease;
        }
        .lightbox-tutup:hover {
            background: var(--accent);
            border-radius: 12px;
            transform: rotate(90deg) scale(1.06);
        }
        .lightbox-tutup:active { transform: scale(0.9); }

        .lightbox img {
            display: block;
            max-width: 100%;
            max-height: 82vh;
            margin: 0 auto;
            border-radius: 16px;
        }

        /* Tampilan Tablet */
        @media (max-width: 900px) {
            .galeri-item {
                flex-basis: calc(50% - 8px);
            }
        }

        /* HP */
        @media (max-width: 760px) {
            .brand { font-size: 1.2rem; }
            .hero { padding: 52px 0 88px; }
            .hero p { font-size: .95rem; margin-bottom: 24px; }
            .cari {
                flex-wrap: wrap;
                border-radius: 22px;
                padding: 8px;
                gap: 8px;
            }
            .cari .kolom {
                flex: 1 1 100%;
                min-width: 0;
                padding: 0 10px;
            }
            .cari input[type=text] { font-size: 16px; height: 44px; }
            .cari .pill,
            .filter-btn {
                flex: 1 1 calc(50% - 4px);
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-align: center;
            }
            .filter-panel {
                right: 0;
                left: 0;
                width: auto;
                transform-origin: top center;
                padding: 16px;
            }
            .filter-panel select { font-size: 16px; }
            .wa { right: 14px; bottom: calc(92px + env(safe-area-inset-bottom, 0px)); }
            .wa span { display: none; }
            .foot-grid { grid-template-columns: 1fr; gap: 28px; }
            .foot-bawah { padding-bottom: calc(108px + env(safe-area-inset-bottom, 0px)); }

            .menu { display: none; }
            .nav .pill { padding: 8px 18px; font-size: .9rem; }

            /* Bottom Liquid Glass Glossy Dock (ala Instagram iOS) */
            .bottom-dock {
                position: fixed;
                left: 50%;
                bottom: max(14px, env(safe-area-inset-bottom, 14px));
                transform: translateX(-50%);
                z-index: 45;
                display: grid;
                grid-auto-flow: column;
                grid-auto-columns: 1fr;
                align-items: center;
                width: calc(100% - 24px);
                max-width: 420px;
                padding: 6px;
                border-radius: 999px;
                isolation: isolate;
                overflow: hidden;
                background:
                    linear-gradient(165deg, rgba(22, 35, 76, .66) 0%, rgba(10, 17, 42, .54) 55%, rgba(14, 24, 58, .66) 100%);
                backdrop-filter: blur(28px) saturate(190%) brightness(1.08);
                -webkit-backdrop-filter: blur(28px) saturate(190%) brightness(1.08);
                border: 1px solid rgba(143, 176, 255, .26);
                box-shadow:
                    0 20px 44px rgba(2, 5, 16, .68),
                    0 6px 20px rgba(37, 99, 235, .18),
                    inset 0 1.5px 1px rgba(255, 255, 255, .38),
                    inset 0 -1px 1px rgba(143, 176, 255, .16),
                    inset 0 0 22px rgba(37, 99, 235, .14);
            }

            /* Kilau glossy kaca bagian atas kapsul */
            .bottom-dock::before {
                content: '';
                position: absolute;
                inset: 1px 6px auto 6px;
                height: 46%;
                border-radius: 999px 999px 48% 48%;
                background: linear-gradient(180deg, rgba(255, 255, 255, .2) 0%, rgba(255, 255, 255, .04) 65%, transparent 100%);
                pointer-events: none;
                z-index: 2;
            }

            /* Efek pantulan cair saat disentuh */
            .bottom-dock::after {
                content: '';
                position: absolute;
                left: var(--dx, 50%);
                top: var(--dy, 50%);
                width: 140px;
                height: 140px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(143, 176, 255, .26) 0%, rgba(37, 99, 235, .08) 48%, transparent 72%);
                transform: translate(-50%, -50%) scale(0);
                opacity: 0;
                pointer-events: none;
                z-index: 0;
                transition: transform .4s cubic-bezier(0.22, 1, 0.36, 1), opacity .3s ease;
            }
            .bottom-dock.is-touching::after {
                transform: translate(-50%, -50%) scale(1);
                opacity: 1;
            }

            /* Pill aktif yang mengalir & bermorfosis di dalam kaca */
            .dock-indicator {
                position: absolute;
                top: 6px;
                left: 0;
                height: calc(100% - 12px);
                border-radius: 999px;
                background: linear-gradient(180deg, rgba(59, 130, 246, .42) 0%, rgba(37, 99, 235, .24) 100%);
                border: 1px solid rgba(143, 176, 255, .42);
                box-shadow:
                    inset 0 1.5px 0.5px rgba(255, 255, 255, .44),
                    inset 0 -1px 1px rgba(37, 99, 235, .24),
                    0 6px 18px rgba(37, 99, 235, .32);
                pointer-events: none;
                z-index: 0;
                opacity: 0;
                transition:
                    transform .44s cubic-bezier(0.22, 1, 0.36, 1),
                    width .44s cubic-bezier(0.22, 1, 0.36, 1),
                    opacity .25s ease;
            }
            .dock-indicator.ready { opacity: 1; }
            .dock-indicator.is-morphing {
                border-radius: 20px;
                box-shadow:
                    inset 0 1.5px 1px rgba(255, 255, 255, .52),
                    0 8px 24px rgba(37, 99, 235, .42);
            }

            .dock-item {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                min-height: 50px;
                padding: 6px 4px;
                border-radius: 999px;
                color: rgba(215, 226, 255, .74);
                font-size: 10.5px;
                font-weight: 600;
                letter-spacing: 0.01em;
                line-height: 1.1;
                text-align: center;
                -webkit-tap-highlight-color: transparent;
                transition:
                    color .28s ease,
                    transform .34s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .dock-item svg {
                width: 20px;
                height: 20px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.9;
                stroke-linecap: round;
                stroke-linejoin: round;
                transition: transform .36s cubic-bezier(0.22, 1, 0.36, 1), filter .28s ease;
            }
            .dock-item:active {
                transform: scale(0.9);
            }
            .dock-item.is-active {
                color: #ffffff;
            }
            .dock-item.is-active svg {
                transform: translateY(-1px) scale(1.08);
                filter: drop-shadow(0 2px 8px rgba(143, 176, 255, .55));
            }
        }

        /* Tampilan HP Kecil */
        @media (max-width: 600px) {
            .wrap { padding: 0 16px; }
            section { padding: 52px 0 0; }
            .sub { margin-bottom: 20px; font-size: .94rem; }

            .stats {
                margin-top: -40px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
            .stat {
                padding: 15px 16px;
                border-radius: 16px;
            }
            .stat b { font-size: clamp(1.18rem, 4.8vw, 1.45rem); }
            .stat span { font-size: .82rem; line-height: 1.35; display: block; }
            .stats .stat:last-child { grid-column: 1 / -1; }

            .tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
                gap: 4px;
                padding-bottom: 4px;
            }
            .tabs::-webkit-scrollbar { display: none; }
            .tab {
                flex: 0 0 auto;
                white-space: nowrap;
                padding: 9px 14px;
                font-size: .86rem;
            }

            .kamar-slider {
                gap: 14px;
                padding: 8px 2px 18px;
            }
            .kamar-slider .kartu {
                flex: 0 0 min(82vw, 290px);
            }

            .galeri-slider {
                gap: 6px;
            }

            .galeri-nav {
                display: none;
            }

            .galeri-item {
                flex-basis: 85%;
            }

            .lightbox-tutup {
                top: 10px;
                right: 10px;
                background: rgba(15, 20, 38, .88);
            }

            .kotak4 > div,
            .kontak > div {
                padding: 20px;
                border-radius: 18px;
            }
            .kontak p { word-break: break-word; }
            .peta { border-radius: 18px; }
            .peta iframe { height: 250px; }

            .faq details { padding: 2px 16px; border-radius: 16px; }
            .faq summary { padding: 14px 0; font-size: .95rem; }

            footer { margin-top: 56px; padding: 40px 0 0; }
            .foot-bawah { padding: 18px 0 calc(108px + env(safe-area-inset-bottom, 0px)); }

            .wa { right: 14px; bottom: calc(92px + env(safe-area-inset-bottom, 0px)); }
            .wa i { width: 48px; height: 48px; }
        }

        @media (max-width: 360px) {
            .stats { grid-template-columns: 1fr; }
            .brand { font-size: 1.15rem; }
            .nav .pill { padding: 7px 14px; font-size: .86rem; }
            .dock-item { font-size: 9.5px; }
            .dock-item svg { width: 18px; height: 18px; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; scroll-behavior: auto !important; }
            html.home-lazy-ready .lazy-reveal {
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }
            .lazy-media {
                opacity: 1 !important;
                transform: none !important;
            }
        }


            /* =========================
            ULASAN PENGHUNI & KARYAWAN
            ========================= */

        /* Slider Ulasan */
        .ulasan-slider {
            display: flex;
            gap: 20px;
            margin-top: 32px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 8px 3px 20px;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            cursor: grab;
        }

        .ulasan-slider::-webkit-scrollbar {
            display: none;
        }

        .ulasan-slider:active {
            cursor: grabbing;
        }

            .ulasan-card {
                flex: 0 0 340px;
                min-width: 0;
                scroll-snap-align: start;
                padding: 24px;
                background: #111c2e;
                border: 1px solid #263750;
                border-radius: 18px;
                transition: .25s ease;
            }

            .ulasan-card:hover {
                transform: translateY(-5px);
                border-color: #3b82f6;
            }

            .ulasan-rating {
                color: #fbbf24;
                font-size: 22px;
                letter-spacing: 3px;
                margin-bottom: 16px;
            }

            .ulasan-komentar {
                color: #d1d9e6;
                font-size: 14px;
                line-height: 1.8;
                min-height: 76px;
                margin-bottom: 22px;
            }

            .ulasan-identitas {
                display: flex;
                align-items: center;
                gap: 12px;
                padding-top: 16px;
                border-top: 1px solid #263750;
            }

            .ulasan-avatar {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #2563eb;
                color: white;
                font-weight: 700;
                font-size: 17px;
                flex-shrink: 0;
            }

            .ulasan-identitas b {
                display: block;
                color: #f1f5f9;
                font-size: 14px;
            }

            .ulasan-identitas small {
                display: block;
                color: #94a3b8;
                font-size: 12px;
                margin-top: 4px;
            }

            .ulasan-kosong {
                text-align: center;
                padding: 40px 20px;
                margin-top: 30px;
                border: 1px dashed #334155;
                border-radius: 16px;
                color: #cbd5e1;
            }

            .ulasan-kosong p {
                font-weight: 600;
                margin-bottom: 8px;
            }

            .ulasan-kosong span {
                color: #94a3b8;
                font-size: 13px;
            }

            .ulasan-ajakan {
                margin-top: 32px;
                padding: 28px;
                text-align: center;
                background: linear-gradient(135deg, #142b4c, #10213a);
                border: 1px solid #294b75;
                border-radius: 18px;
            }

            .ulasan-ajakan h3 {
                color: #f8fafc;
                margin-bottom: 8px;
            }

            .ulasan-ajakan p {
                color: #aebed2;
                font-size: 14px;
                margin-bottom: 18px;
            }

            .ulasan-ajakan a {
                position: relative;
                overflow: hidden;
                isolation: isolate;
                display: inline-block;
                padding: 11px 24px;
                border-radius: 12px;
                background: #2563eb;
                color: white;
                text-decoration: none;
                font-weight: 600;
                box-shadow: 0 8px 22px rgba(37, 99, 235, .28);
                transition:
                    transform .42s cubic-bezier(0.22, 1, 0.36, 1),
                    border-radius .42s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color .28s ease,
                    box-shadow .42s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .ulasan-ajakan a:hover {
                background: #1d4ed8;
                border-radius: 999px;
                transform: translateY(-2px) scale(1.02);
                box-shadow: 0 14px 28px rgba(37, 99, 235, .4);
            }
            .ulasan-ajakan a:active {
                transform: scale(0.96);
                border-radius: 12px;
            }

         @media (max-width: 900px) {
            .ulasan-card {
                flex-basis: 45%;
            }
        }

       @media (max-width: 600px) {
        #ulasan {
            padding: 52px 0 0;
        }

        .home-rating-summary {
            width: 100%;
            justify-content: flex-start;
            margin: 18px auto 22px;
            padding: 14px 16px;
        }
        .home-rating-star { font-size: 32px; }
        .home-rating-summary strong { font-size: 21px; }

        .ulasan-slider {
            gap: 14px;
            margin-top: 18px;
            padding: 8px 2px 18px;
        }

        .ulasan-card {
            flex: 0 0 85%;
            width: 85%;
            min-width: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .ulasan-ajakan {
            padding: 22px 16px;
        }

        .ulasan-modal-content {
            padding: 22px 18px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            font-size: 16px;
        }
    }
        
        /* POPUP ULASAN */
        .ulasan-modal {
            display: flex;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, .75);
            backdrop-filter: blur(5px);
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: opacity .32s ease, visibility .32s ease;
        }

        .ulasan-modal.aktif {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .ulasan-modal-content {
            position: relative;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
            background: #111c2e;
            border: 1px solid #29415f;
            border-radius: 26px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
            opacity: 0;
            transform: translateY(18px) scale(0.93);
            transition:
                opacity .36s cubic-bezier(0.22, 1, 0.36, 1),
                transform .38s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ulasan-modal.aktif .ulasan-modal-content {
            opacity: 1;
            transform: translateY(0) scale(1);
            border-radius: 20px;
        }

        .ulasan-modal-content h3 {
            color: #f8fafc;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .ulasan-modal-content > p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .ulasan-modal-close {
            position: absolute;
            top: 14px;
            right: 18px;
            width: 36px;
            height: 36px;
            border: 1px solid transparent;
            border-radius: 50%;
            background: transparent;
            color: #94a3b8;
            font-size: 26px;
            cursor: pointer;
            line-height: 1;
            display: grid;
            place-items: center;
            transition: transform .36s cubic-bezier(0.22, 1, 0.36, 1), border-radius .36s cubic-bezier(0.22, 1, 0.36, 1), background-color .25s ease, color .25s ease;
        }

        .ulasan-modal-close:hover {
            color: white;
            background: rgba(255, 255, 255, .08);
            border-radius: 12px;
            transform: rotate(90deg);
        }

        .btn-buka-ulasan {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            display: inline-block;
            padding: 11px 24px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .28);
            transition:
                transform .42s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius .42s cubic-bezier(0.22, 1, 0.36, 1),
                background-color .28s ease,
                box-shadow .42s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-buka-ulasan:hover {
            background: #1d4ed8;
            border-radius: 999px;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 14px 28px rgba(37, 99, 235, .42);
        }
        .btn-buka-ulasan:active {
            transform: scale(0.96);
            border-radius: 12px;
        }

        /* Layout animation untuk field kondisional form ulasan */
        .field-collapse {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-bottom: 0;
            transform: translateY(-6px);
            pointer-events: none;
            transition:
                grid-template-rows .38s cubic-bezier(0.22, 1, 0.36, 1),
                opacity .28s ease,
                margin-bottom .38s cubic-bezier(0.22, 1, 0.36, 1),
                transform .38s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .field-collapse.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-bottom: 20px;
            transform: translateY(0);
            pointer-events: auto;
        }
        .field-collapse-inner {
            overflow: hidden;
        }

        @keyframes modalMasuk {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Form Ulasan */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            background: #0b1220;
            border: 1px solid #334155;
            border-radius: 9px;
            color: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .form-group select option {
            background: #111c2e;
            color: #f8fafc;
        }

        form .btn-buka-ulasan {
            width: 100%;
        }

        .alert-success {
            padding: 14px 18px;
            margin-bottom: 20px;
            background: #123d2b;
            border: 1px solid #16a34a;
            color: #bbf7d0;
            border-radius: 10px;
            font-size: 14px;
        }

        .home-rating-summary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 25px auto 30px;
            padding: 18px 24px;
            width: fit-content;
            max-width: 100%;
            background: #111c2e;
            border: 1px solid #29415f;
            border-radius: 14px;
        }

        .home-rating-star {
            color: #fbbf24;
            font-size: 38px;
        }

        .home-rating-summary strong {
            display: block;
            color: #f8fafc;
            font-size: 25px;
        }

        .home-rating-summary span {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 4px;
        }

        /* Parallax Hero - Mobile Fallback */
        @media (max-width: 760px) {
            .hero {
                background-attachment: scroll;
            }
        }

        /* Slow Zoom Hero Background */
        @keyframes heroSlowZoom {
            from {
                background-size: 100% 100%;
            }
            to {
                background-size: 115% 115%;
            }
        }

        .hero {
            background-size: 100% 100%;
            animation: heroSlowZoom 18s ease-in-out infinite alternate;
        }

        /* Mobile */
        @media (max-width: 760px) {
            .hero {
                animation: none;
                background-size: cover;
                background-attachment: scroll;
            }
        }

        /* Aksesibilitas */
        @media (prefers-reduced-motion: reduce) {
            .hero {
                animation: none;
            }
        }

        /* =========================================================
           LAZY REVEAL, STAGGER 40ms, & MEDIA LAZY LOADING (BERANDA)
           ========================================================= */
        html.home-lazy-ready .lazy-reveal {
            opacity: 0;
            transform: translate3d(0, 26px, 0) scale(0.965);
            filter: blur(4px);
            will-change: opacity, transform, filter;
            transition:
                opacity .85s cubic-bezier(0.22, 1, 0.36, 1) var(--stagger-delay, 0ms),
                transform .85s cubic-bezier(0.22, 1, 0.36, 1) var(--stagger-delay, 0ms),
                filter .85s cubic-bezier(0.22, 1, 0.36, 1) var(--stagger-delay, 0ms),
                border-color .25s ease,
                box-shadow .25s ease;
        }

        html.home-lazy-ready .lazy-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0);
        }

        html.home-lazy-ready .lazy-reveal.is-settled {
            --stagger-delay: 0ms;
            will-change: auto;
            transition:
                transform .28s cubic-bezier(0.22, 1, 0.36, 1),
                border-color .25s ease,
                box-shadow .25s ease;
        }

        .kartu.lazy-reveal.is-settled:hover,
        .galeri-item.lazy-reveal.is-settled:hover {
            transform: translate3d(0, -4px, 0) scale(1);
        }

        .ulasan-card.lazy-reveal.is-settled:hover {
            transform: translate3d(0, -5px, 0) scale(1);
        }

        /* Stagger 40ms untuk chip fasilitas di dalam kartu kamar */
        html.home-lazy-ready .kartu .fas span {
            opacity: 0;
            transform: translate3d(0, 8px, 0) scale(0.92);
            transition:
                opacity .55s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--stagger-delay, 0ms) + var(--tag-i, 0) * 40ms + 80ms),
                transform .55s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--stagger-delay, 0ms) + var(--tag-i, 0) * 40ms + 80ms);
        }
        html.home-lazy-ready .kartu.is-visible .fas span {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Media lazy loading shimmer & fade-in perlahan */
        .foto.is-media-loading::after,
        .galeri-item.is-media-loading::after,
        .peta.is-media-loading::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(143, 176, 255, .12) 45%, transparent 65%);
            background-size: 220% 100%;
            animation: lazyShimmer 1.4s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes lazyShimmer {
            from { background-position: 200% 0; }
            to { background-position: -40% 0; }
        }
        .lazy-media {
            opacity: 0;
            transform: scale(1.03);
            transition: opacity .75s cubic-bezier(0.22, 1, 0.36, 1), transform .75s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .lazy-media.is-loaded {
            opacity: 1;
            transform: scale(1);
        }

        /* FLIP Layout Animation states untuk kartu kamar */
        .kartu.is-flip-enter {
            opacity: 0;
            transform: translate3d(0, 18px, 0) scale(0.94);
        }
        .kartu.is-flip-exit {
            opacity: 0 !important;
            transform: scale(0.9) !important;
            pointer-events: none;
            transition: opacity .28s ease, transform .28s cubic-bezier(0.22, 1, 0.36, 1) !important;
        }

        /* =========================================================
           MODE TERANG (LIGHT MODE) - SELARAS DENGAN TEMA KOSKITA
           ========================================================= */
        html[data-theme="light"] {
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-soft: #1d4ed8;
            --bg-top: #eaf1ff;
            --bg-bottom: #f4f7fb;
            --field: #ffffff;
            --field-line: #dbe5f5;
            --text: #0f172a;
            --muted: #5b6b84;
            --ok: #15803d;
            --bad: #b91c1c;
        }

        html.theme-transitioning body,
        html.theme-transitioning .nav,
        html.theme-transitioning .hero,
        html.theme-transitioning .cari,
        html.theme-transitioning .stat,
        html.theme-transitioning .kartu,
        html.theme-transitioning .kotak4 > div,
        html.theme-transitioning .kontak > div,
        html.theme-transitioning .faq details,
        html.theme-transitioning .ulasan-card,
        html.theme-transitioning .ulasan-ajakan,
        html.theme-transitioning .home-rating-summary,
        html.theme-transitioning footer,
        html.theme-transitioning .bottom-dock {
            transition:
                background-color .35s ease,
                border-color .35s ease,
                color .25s ease,
                box-shadow .35s ease !important;
        }

        html[data-theme="light"] .nav {
            background: rgba(255, 255, 255, .84);
            box-shadow: 0 4px 20px rgba(15, 23, 42, .05);
        }
        html[data-theme="light"] .menu a { color: #475569; }
        html[data-theme="light"] .menu a:hover { color: #0f172a; }
        html[data-theme="light"] .theme-toggle {
            background: #eef4ff;
            border-color: #cbd9f2;
            color: #1d4ed8;
        }
        html[data-theme="light"] .theme-toggle:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            color: #1e40af;
        }

        html[data-theme="light"] .hero {
            background-image:
                linear-gradient(180deg, rgba(244, 247, 251, .34) 0%, rgba(238, 244, 255, .44) 58%, rgba(244, 247, 251, .82) 100%),
                var(--hero-img, linear-gradient(135deg, #dbeafe, #eff6ff));
        }
        html[data-theme="light"] .rings span { border-color: rgba(37, 99, 235, .12); }
        html[data-theme="light"] .hero h1 {
            color: #0b1230;
            text-shadow: 0 2px 18px rgba(255, 255, 255, .72);
        }
        html[data-theme="light"] .hero p {
            color: #1e293b;
            font-weight: 500;
            text-shadow: 0 1px 14px rgba(255, 255, 255, .78);
        }

        html[data-theme="light"] .cari {
            background: rgba(255, 255, 255, .94);
            border-color: #d3def3;
            box-shadow: 0 18px 46px rgba(15, 23, 42, .1);
        }
        html[data-theme="light"] .cari input[type=text]::placeholder { color: #94a3b8; }
        html[data-theme="light"] .filter-btn { color: #1d4ed8; background: #eff6ff; }
        html[data-theme="light"] .filter-btn:hover { background: #dbeafe; color: #1e40af; }
        html[data-theme="light"] .filter[open] .filter-btn {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        html[data-theme="light"] .filter-panel {
            background: #ffffff;
            border-color: #d3def3;
            box-shadow: 0 18px 42px rgba(15, 23, 42, .14);
        }
        html[data-theme="light"] .filter-panel select {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        html[data-theme="light"] .stat,
        html[data-theme="light"] .kartu,
        html[data-theme="light"] .kotak4 > div,
        html[data-theme="light"] .kontak > div,
        html[data-theme="light"] .faq details,
        html[data-theme="light"] .kosongan {
            box-shadow: 0 4px 20px rgba(15, 23, 42, .05);
        }
        html[data-theme="light"] .kartu:hover {
            border-color: rgba(37, 99, 235, .45);
            box-shadow: 0 14px 34px rgba(37, 99, 235, .14);
        }
        html[data-theme="light"] .foto { background: linear-gradient(135deg, #dbeafe, #eff6ff); }
        html[data-theme="light"] .foto svg { stroke: rgba(37, 99, 235, .45); }
        html[data-theme="light"] .status.kosong {
            background: rgba(220, 252, 231, .92);
            color: #15803d;
            border-color: rgba(22, 163, 74, .35);
        }
        html[data-theme="light"] .status.terisi {
            background: rgba(254, 226, 226, .92);
            color: #b91c1c;
            border-color: rgba(220, 38, 38, .3);
        }
        html[data-theme="light"] .tipe { background: #eef4ff; color: #1e3a8a; }
        html[data-theme="light"] .fas span {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }
        html[data-theme="light"] .aksi.tidak { background: #f1f5f9; color: #64748b; }
        html[data-theme="light"] .aksi.lihat:hover { background: #eff6ff; color: #1d4ed8; }

        html[data-theme="light"] .tab:hover { background: rgba(37, 99, 235, .06); }
        html[data-theme="light"] .tab-indicator {
            background: rgba(37, 99, 235, .1);
            border-color: rgba(37, 99, 235, .28);
            box-shadow: 0 4px 14px rgba(37, 99, 235, .12);
        }
        html[data-theme="light"] .slider-controls button,
        html[data-theme="light"] .galeri-nav {
            box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
        }

        html[data-theme="light"] .galeri-item { box-shadow: 0 4px 18px rgba(15, 23, 42, .06); }
        html[data-theme="light"] .lightbox-tutup {
            background: #ffffff;
            color: #0f172a;
            border-color: #d3def3;
            box-shadow: 0 6px 18px rgba(15, 23, 42, .16);
        }
        html[data-theme="light"] .lightbox-tutup:hover { color: #ffffff; }

        html[data-theme="light"] .nomor { background: #eff6ff; color: #2563eb; }
        html[data-theme="light"] .faq details[open] {
            border-color: rgba(37, 99, 235, .36);
            box-shadow: 0 10px 26px rgba(15, 23, 42, .08);
        }
        html[data-theme="light"] .faq details[open] summary::after { color: #2563eb; }

        html[data-theme="light"] .home-rating-summary {
            background: #ffffff;
            border-color: #dbe5f5;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .05);
        }
        html[data-theme="light"] .home-rating-summary strong { color: #0f172a; }
        html[data-theme="light"] .home-rating-summary span { color: #64748b; }

        html[data-theme="light"] .ulasan-card {
            background: #ffffff;
            border-color: #dbe5f5;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
        }
        html[data-theme="light"] .ulasan-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 12px 28px rgba(37, 99, 235, .12);
        }
        html[data-theme="light"] .ulasan-komentar { color: #334155; }
        html[data-theme="light"] .ulasan-identitas { border-top-color: #e2e8f0; }
        html[data-theme="light"] .ulasan-identitas b { color: #0f172a; }
        html[data-theme="light"] .ulasan-identitas small { color: #64748b; }
        html[data-theme="light"] .ulasan-kosong {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        html[data-theme="light"] .ulasan-kosong span { color: #64748b; }

        html[data-theme="light"] .ulasan-ajakan {
            background: linear-gradient(135deg, #eff6ff, #e0ecff);
            border-color: #bfdbfe;
        }
        html[data-theme="light"] .ulasan-ajakan h3 { color: #0f172a; }
        html[data-theme="light"] .ulasan-ajakan p { color: #475569; }

        html[data-theme="light"] .ulasan-modal { background: rgba(15, 23, 42, .45); }
        html[data-theme="light"] .ulasan-modal-content {
            background: #ffffff;
            border-color: #dbe5f5;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .22);
        }
        html[data-theme="light"] .ulasan-modal-content h3 { color: #0f172a; }
        html[data-theme="light"] .ulasan-modal-content > p { color: #64748b; }
        html[data-theme="light"] .ulasan-modal-close { color: #64748b; }
        html[data-theme="light"] .ulasan-modal-close:hover {
            color: #0f172a;
            background: #f1f5f9;
        }
        html[data-theme="light"] .form-group label { color: #1e293b; }
        html[data-theme="light"] .form-group input,
        html[data-theme="light"] .form-group select,
        html[data-theme="light"] .form-group textarea {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        html[data-theme="light"] .form-group select option {
            background: #ffffff;
            color: #0f172a;
        }
        html[data-theme="light"] .alert-success {
            background: #dcfce7;
            border-color: #16a34a;
            color: #166534;
        }

        html[data-theme="light"] .peta { box-shadow: 0 6px 24px rgba(15, 23, 42, .06); }
        html[data-theme="light"] footer {
            background: #eaf0fa;
            border-top-color: #d3def3;
        }
        html[data-theme="light"] .foot-bawah { color: #64748b; }
        html[data-theme="light"] .wa span { box-shadow: 0 8px 22px rgba(15, 23, 42, .1); }

        html[data-theme="light"] .foto.is-media-loading::after,
        html[data-theme="light"] .galeri-item.is-media-loading::after,
        html[data-theme="light"] .peta.is-media-loading::after {
            background: linear-gradient(110deg, transparent 25%, rgba(37, 99, 235, .1) 45%, transparent 65%);
            background-size: 220% 100%;
        }

        @media (max-width: 760px) {
            html[data-theme="light"] .bottom-dock {
                background:
                    linear-gradient(165deg, rgba(255, 255, 255, .82) 0%, rgba(238, 244, 255, .7) 55%, rgba(255, 255, 255, .8) 100%);
                backdrop-filter: blur(28px) saturate(185%) brightness(1.04);
                -webkit-backdrop-filter: blur(28px) saturate(185%) brightness(1.04);
                border-color: rgba(255, 255, 255, .88);
                box-shadow:
                    0 18px 40px rgba(15, 23, 42, .14),
                    0 4px 14px rgba(37, 99, 235, .1),
                    inset 0 1.5px 1px rgba(255, 255, 255, .95),
                    inset 0 -1px 1px rgba(37, 99, 235, .1);
            }
            html[data-theme="light"] .bottom-dock::before {
                background: linear-gradient(180deg, rgba(255, 255, 255, .72) 0%, rgba(255, 255, 255, .14) 65%, transparent 100%);
            }
            html[data-theme="light"] .bottom-dock::after {
                background: radial-gradient(circle, rgba(37, 99, 235, .18) 0%, rgba(37, 99, 235, .05) 48%, transparent 72%);
            }
            html[data-theme="light"] .dock-indicator {
                background: linear-gradient(180deg, rgba(37, 99, 235, .16) 0%, rgba(37, 99, 235, .09) 100%);
                border-color: rgba(37, 99, 235, .28);
                box-shadow:
                    inset 0 1px 0.5px rgba(255, 255, 255, .92),
                    0 4px 12px rgba(37, 99, 235, .14);
            }
            html[data-theme="light"] .dock-item { color: #475569; }
            html[data-theme="light"] .dock-item.is-active { color: #1d4ed8; }
            html[data-theme="light"] .dock-item.is-active svg {
                filter: drop-shadow(0 2px 6px rgba(37, 99, 235, .28));
            }
            html[data-theme="light"] .lightbox-tutup {
                background: rgba(255, 255, 255, .92);
                color: #0f172a;
            }
        }
    </style>
</head>

<body>

@php
    $heroFoto = file_exists(public_path('images/hero.png')) ? asset('images/hero.png') : null;

    $parameter = array_filter(
        ['q' => $q, 'harga' => $harga, 'status' => $status, 'urut' => $urut],
        fn ($v) => $v !== '' && $v !== null
    );
    $tautan = fn (array $ubah) => route('home', array_merge($parameter, $ubah)) . '#kamar';

    $dash = null;
    if (auth()->check()) {
        $dash = match (auth()->user()->role) {
            'admin'    => route('admin.dashboard'),
            'penghuni' => route('penghuni.dashboard'),
            'teknisi'  => route('teknisi.dashboard'),
            default    => route('login'),
        };
    }

    $pesanUmum = urlencode('Halo admin ' . config('koskita.nama') . ', saya ingin tanya soal kamar kos.');
@endphp

<header class="nav">
    <div class="wrap nav-in">
        <a class="brand" href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
            {{ config('koskita.nama') }}
        </a>

        <nav class="menu" id="menuUtama" aria-label="Menu utama">
            <a href="#kamar">Kamar</a>
            @if ($galeri->isNotEmpty())<a href="#galeri">Galeri</a>@endif
            <a href="#kenapa">Kenapa Kami</a>
            <a href="#ulasan">Ulasan</a>
            <a href="#alur">Cara Memesan</a>
            <a href="#faq">FAQ</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <div class="nav-kanan">
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Ganti ke mode terang" title="Ganti tema Terang / Gelap">
                <svg class="ikon-matahari" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                <svg class="ikon-bulan" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
            @if ($dash)
                <a class="pill" href="{{ $dash }}">Dashboard</a>
            @else
                <a class="pill" href="{{ route('login') }}">Masuk</a>
            @endif
        </div>
    </div>
</header>

<div class="hero" @if($heroFoto) style="--hero-img: url('{{ $heroFoto }}');" @endif>
    <div class="rings-wrap" aria-hidden="true"><div class="rings"><span></span><span></span><span></span></div></div>
    <div class="wrap">
        <h1>Kamar Nyaman, Harga Transparan.</h1>
        <p>Lihat kamar yang masih kosong, cek fasilitas dan harganya, lalu pesan langsung lewat WhatsApp.</p>

        <form class="cari" method="GET" action="{{ route('home') }}#kamar">
            <div class="kolom">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor kamar atau fasilitas (AC, kamar mandi dalam...)" aria-label="Cari kamar">
            </div>

            <details class="filter">
                <summary class="filter-btn">Filter</summary>
                <div class="filter-panel">
                    <label for="f-status">Status</label>
                    <select id="f-status" name="status">
                        <option value="kosong" @selected($status !== 'semua')>Yang kosong</option>
                        <option value="semua" @selected($status === 'semua')>Semua kamar</option>
                    </select>
                    <label for="f-harga">Harga per bulan</label>
                    <select id="f-harga" name="harga">
                        <option value="semua" @selected($harga === 'semua')>Semua harga</option>
                        <option value="murah" @selected($harga === 'murah')>Di bawah Rp 1 juta</option>
                        <option value="sedang" @selected($harga === 'sedang')>Rp 1 - 2 juta</option>
                        <option value="mahal" @selected($harga === 'mahal')>Di atas Rp 2 juta</option>
                    </select>
                    <label for="f-urut">Urutkan</label>
                    <select id="f-urut" name="urut">
                        <option value="termurah" @selected($urut !== 'termahal')>Harga termurah</option>
                        <option value="termahal" @selected($urut === 'termahal')>Harga termahal</option>
                    </select>
                </div>
            </details>

            <button type="submit" class="pill">Cari</button>
        </form>
    </div>
</div>

<div class="wrap">
    <div class="stats" data-lazy-group>
        <div class="stat lazy-reveal"><b>{{ $jumlahKosong }}</b><span>Kamar tersedia</span></div>
        <div class="stat lazy-reveal"><b>{{ $hargaTermurah ? 'Rp ' . number_format($hargaTermurah, 0, ',', '.') : '-' }}</b><span>Mulai dari / bulan</span></div>
        <div class="stat lazy-reveal"><b>Online</b><span>Bayar dan lapor keluhan lewat aplikasi</span></div>
    </div>
</div>

<section id="kamar">
    <div class="wrap">
        <h2 class="lazy-reveal">Daftar Kamar</h2>
        <p class="sub lazy-reveal">Data diperbarui langsung dari pengelola kos.</p>

        <div class="tabs lazy-reveal" data-lazy-group>
            <a class="tab {{ $harga === 'murah' ? 'aktif' : '' }}" href="{{ $tautan(['harga' => 'murah']) }}">&lt; 1 juta</a>
            <a class="tab {{ $harga === 'sedang' ? 'aktif' : '' }}" href="{{ $tautan(['harga' => 'sedang']) }}">1 - 2 juta</a>
            <a class="tab {{ $harga === 'mahal' ? 'aktif' : '' }}" href="{{ $tautan(['harga' => 'mahal']) }}">&gt; 2 juta</a>
            <a class="tab {{ !in_array($harga, ['murah', 'sedang', 'mahal']) ? 'aktif' : '' }}" href="{{ $tautan(['harga' => 'semua']) }}">Semua harga</a>
            <span class="tab-indicator" aria-hidden="true"></span>
        </div>

        <p class="meta lazy-reveal">
            {{ $kamars->count() }} kamar ditemukan
            @if ($q !== '') untuk "{{ $q }}" @endif
            &middot; <a href="{{ $tautan(['status' => $status === 'semua' ? 'kosong' : 'semua']) }}" style="color:var(--accent-soft);font-weight:600">
                {{ $status === 'semua' ? 'Tampilkan yang kosong saja' : 'Tampilkan semua kamar' }}</a>
        </p>

        <div class="kamar-stage" id="kamarStage">
        @if ($kamars->isEmpty())
            <div class="kosongan lazy-reveal">
                Tidak ada kamar yang cocok. Coba ubah pencarian atau filter,
                atau <a href="https://wa.me/{{ config('koskita.wa') }}?text={{ $pesanUmum }}" target="_blank" rel="noopener" style="color:var(--accent-soft);font-weight:600">tanya admin lewat WhatsApp</a>.
            </div>
        @else

        <div class="slider-controls lazy-reveal">
            <button type="button" onclick="geserSlider('kamar-slider', -1)" aria-label="Kamar sebelumnya">
                &#10094;
            </button>
            <button type="button" onclick="geserSlider('kamar-slider', 1)" aria-label="Kamar berikutnya">
                &#10095;
            </button>
        </div>
            <div class="kamar-slider" data-lazy-slider>
                @foreach ($kamars as $k)
                    @php $sampul = $k->fotos->first(); @endphp
                    <article class="kartu lazy-reveal" data-kamar-key="{{ route('kamar.detail', $k) }}">
                        <a class="foto {{ $sampul ? 'is-media-loading' : '' }}" href="{{ route('kamar.detail', $k) }}" aria-label="Lihat detail kamar {{ $k->nomor_kamar }}">
                            @if ($sampul)
                                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E"
                                     data-src="{{ $sampul->url }}"
                                     alt="Kamar {{ $k->nomor_kamar }}"
                                     class="lazy-media"
                                     loading="lazy"
                                     decoding="async">
                                <noscript><img src="{{ $sampul->url }}" alt="Kamar {{ $k->nomor_kamar }}"></noscript>
                            @else
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                            @endif
                            <span class="status {{ $k->status }}">{{ $k->status === 'kosong' ? 'Tersedia' : 'Terisi' }}</span>
                        </a>
                        <div class="isi">
                            <span class="tipe">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                Kost
                            </span>
                            <a class="nama" href="{{ route('kamar.detail', $k) }}">Kamar {{ $k->nomor_kamar }}</a>

                            @php $daftarFasilitas = array_slice(preg_split('/[,\n]+/', $k->fasilitas ?? '', -1, PREG_SPLIT_NO_EMPTY), 0, 4); @endphp
                            @if ($daftarFasilitas)
                                <div class="fas">
                                    @foreach ($daftarFasilitas as $tagIndex => $f)<span style="--tag-i: {{ $tagIndex }};">{{ trim($f) }}</span>@endforeach
                                </div>
                            @endif

                            <div class="harga">Rp {{ number_format($k->harga, 0, ',', '.') }} <small>/ bulan</small></div>

                            @if ($k->status === 'kosong')
                                <a class="aksi ya" target="_blank" rel="noopener"
                                   href="https://wa.me/{{ config('koskita.wa') }}?text={{ urlencode('Halo admin ' . config('koskita.nama') . ', saya tertarik dengan kamar ' . $k->nomor_kamar . '. Apakah masih tersedia?') }}">
                                    Pesan via WhatsApp
                                </a>
                            @else
                                <span class="aksi tidak">Sedang terisi</span>
                            @endif

                            <a class="aksi lihat" href="{{ route('kamar.detail', $k) }}">Lihat detail</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        </div>
    </div>
</section>


@if ($galeri->isNotEmpty())
<section id="galeri">
    <div class="wrap">
        <h2 class="lazy-reveal">Galeri Fasilitas</h2>
        <p class="sub lazy-reveal">Sekilas suasana dan fasilitas yang bisa kamu nikmati.</p>

        <div class="galeri-slider">
            <button type="button" class="galeri-nav galeri-prev lazy-reveal" aria-label="Foto sebelumnya">
                &#10094;
            </button>

            <div class="galeri-grid" data-lazy-slider>
                @foreach ($galeri as $g)
                    <button type="button" class="galeri-item lazy-reveal is-media-loading"
                        data-foto="{{ $g->url }}"
                        data-judul="{{ $g->judul }}"
                        aria-label="Perbesar foto{{ $g->judul ? ': ' . $g->judul : '' }}">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E"
                            data-src="{{ $g->url }}"
                            alt="{{ $g->judul ?: 'Foto fasilitas' }}"
                            class="lazy-media"
                            loading="lazy"
                            decoding="async">
                        <noscript><img src="{{ $g->url }}" alt="{{ $g->judul ?: 'Foto fasilitas' }}"></noscript>
                        @if ($g->judul)
                            <span>{{ $g->judul }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            <button type="button" class="galeri-nav galeri-next lazy-reveal" aria-label="Foto berikutnya">
                &#10095;
            </button>
        </div>
    </div>
</section>

<dialog id="lightbox" class="lightbox">
    <button type="button" class="lightbox-tutup" aria-label="Tutup">&times;</button>
    <img id="lightboxFoto" alt="">
    <p id="lightboxJudul"></p>
</dialog>
@endif


<section id="kenapa">
    <div class="wrap">
        <h2 class="lazy-reveal">Kenapa Memilih {{ config('koskita.nama') }}?</h2>
        <p class="sub lazy-reveal">Dikelola dengan sistem, jadi lebih rapi dan transparan.</p>
        <div class="kotak4" data-lazy-group>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
                <b>Harga transparan</b>
                <p>Harga tiap kamar tercantum jelas, tanpa tebak-tebakan.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></span>
                <b>Bayar dengan mudah</b>
                <p>Tagihan dan bukti pembayaran tercatat di aplikasi, termasuk lewat QRIS.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span>
                <b>Keluhan ditangani</b>
                <p>Laporkan kerusakan dari akunmu, teknisi ditugaskan dan progresnya bisa dipantau.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="m9 14 2 2 4-4"/></svg></span>
                <b>Terorganisir</b>
                <p>Pengingat tagihan dan riwayat pembayaran tersimpan rapi.</p>
            </div>
        </div>
    </div>
</section>

 
<section id="ulasan">
    @if($errors->any())
        <div style="background:#7f1d1d;color:white;padding:15px;border-radius:10px;margin:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    
    <div class="wrap">
        <h2 class="lazy-reveal">Ulasan Penghuni & Karyawan</h2>
        <p class="sub lazy-reveal">
            Cerita dan pengalaman mereka bersama {{ config('koskita.nama') }}.
        </p>

    <div class="home-rating-summary lazy-reveal">
        <div class="home-rating-star">★</div>

        <div>
            <strong>{{ number_format($rataRataRating, 1) }} / 5</strong>
            <span>
                Rata-rata dari {{ $jumlahUlasan }} ulasan yang disetujui
            </span>
        </div>
    </div>

        <div class="slider-controls lazy-reveal">
            <button type="button" onclick="geserSlider('ulasan-slider', -1)" aria-label="Ulasan sebelumnya">
                &#10094;
            </button>
            <button type="button" onclick="geserSlider('ulasan-slider', 1)" aria-label="Ulasan berikutnya">
                &#10095;
            </button>
        </div>
            @if($ulasans->isNotEmpty())
            <div class="ulasan-slider" data-lazy-slider>
                @foreach($ulasans as $ulasan)
                    <div class="ulasan-card lazy-reveal">
                        <div class="ulasan-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $ulasan->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>

                        <p class="ulasan-komentar">
                            "{{ $ulasan->komentar }}"
                        </p>

                        <div class="ulasan-identitas">
                            <div class="ulasan-avatar">
                                {{ strtoupper(substr($ulasan->user->name ?? 'U', 0, 1)) }}
                            </div>

                            <div>
                                <b>{{ $ulasan->user->name ?? 'Pengguna KosKita' }}</b>
                                <small>
                                    {{ $ulasan->jenis === 'karyawan'
                                        ? 'Ulasan Karyawan: ' . $ulasan->nama_karyawan
                                        : 'Penghuni KosKita' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="ulasan-kosong lazy-reveal">
                <p>Belum ada ulasan yang ditampilkan.</p>
                <span>Jadilah orang pertama yang berbagi pengalaman bersama KosKita.</span>
            </div>
        @endif

        @auth
            <div class="ulasan-ajakan lazy-reveal">
                <h3>Punya pengalaman bersama KosKita?</h3>
                <p>Bagikan cerita dan penilaian kamu untuk membantu orang lain.</p>
               <button type="button" class="btn-buka-ulasan" onclick="bukaModalUlasan()">
                    Tulis Ulasan
                </button>
            </div>
        @else
            <div class="ulasan-ajakan lazy-reveal">
                <h3>Punya pengalaman bersama KosKita?</h3>
                <p>Masuk ke akunmu untuk membagikan ulasan.</p>
                <a href="{{ route('login') }}">Masuk untuk Menulis Ulasan</a>
            </div>
        @endauth
    </div>

    @auth
    <div id="modalUlasan" class="ulasan-modal">
        <div class="ulasan-modal-content">
            <button type="button" class="ulasan-modal-close" onclick="tutupModalUlasan()">
                &times;
            </button>

            <h3>Tulis Ulasan</h3>
            <p>Bagikan pengalaman kamu bersama KosKita.</p>

            <!-- Form ulasan akan kita masukkan di sini -->
             <form action="{{ route('ulasan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Jenis Ulasan</label>
                    <select name="jenis" id="jenisUlasan" required>
                        <option value="">Pilih jenis ulasan</option>
                        <option value="penghuni">Penghuni</option>
                        <option value="karyawan">Tentang Karyawan</option>
                    </select>
                </div>

                <div class="form-group field-collapse" id="fieldNamaKaryawan">
                    <div class="field-collapse-inner">
                        <label>Nama Karyawan</label>
                        <input type="text" name="nama_karyawan"
                            placeholder="Masukkan nama karyawan">
                    </div>
                </div>

                <div class="form-group">
                    <label>Rating</label>
                    <select name="rating" required>
                        <option value="">Pilih rating</option>
                        <option value="5">★★★★★ - Sangat Baik</option>
                        <option value="4">★★★★ - Baik</option>
                        <option value="3">★★★ - Cukup</option>
                        <option value="2">★★ - Kurang</option>
                        <option value="1">★ - Sangat Kurang</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Komentar</label>
                    <textarea name="komentar" rows="4"
                            placeholder="Ceritakan pengalaman kamu..."
                            required></textarea>
                </div>

                <button type="submit" class="btn-buka-ulasan">
                    Kirim Ulasan
                </button>
            </form>
        </div>
    </div>
@endauth
</section>


<section id="alur">
    <div class="wrap">
        <h2 class="lazy-reveal">Cara Memesan Kamar</h2>
        <p class="sub lazy-reveal">Empat langkah sederhana.</p>
        <div class="kotak4" data-lazy-group>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></span>
                <small class="langkah">Langkah 1</small>
                <b>Pilih kamar</b>
                <p>Lihat daftar kamar yang tersedia dan bandingkan harga serta fasilitasnya.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                <small class="langkah">Langkah 2</small>
                <b>Hubungi admin</b>
                <p>Klik tombol pesan, dan chat WhatsApp akan terbuka dengan nomor kamar yang kamu pilih.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg></span>
                <small class="langkah">Langkah 3</small>
                <b>Survei dan sepakati</b>
                <p>Admin menghubungi kamu untuk jadwal survei dan ketentuan sewa.</p>
            </div>
            <div class="lazy-reveal">
                <span class="nomor"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg></span>
                <small class="langkah">Langkah 4</small>
                <b>Mulai menghuni</b>
                <p>Setelah disetujui, kamu mendapat akun untuk melihat tagihan dan melapor keluhan.</p>
            </div>
        </div>
    </div>
</section>

<section id="faq">
    <div class="wrap">
        <h2 class="lazy-reveal">Pertanyaan yang Sering Diajukan</h2>
        <p class="sub lazy-reveal">Belum menemukan jawabannya? Tanyakan langsung ke admin.</p>
        <div class="faq" data-lazy-group>
            <details class="lazy-reveal">
                <summary>Bagaimana cara memesan kamar?</summary>
                <div class="faq-body"><div class="faq-inner"><p>Pilih kamar yang tersedia, klik "Pesan via WhatsApp", lalu admin akan menghubungi kamu untuk langkah berikutnya.</p></div></div>
            </details>
            <details class="lazy-reveal">
                <summary>Bagaimana cara membayar sewa?</summary>
                <div class="faq-body"><div class="faq-inner"><p>Penghuni membayar lewat aplikasi, termasuk QRIS, lalu mengunggah bukti pembayaran. Admin memverifikasinya dan statusnya bisa kamu pantau.</p></div></div>
            </details>
            <details class="lazy-reveal">
                <summary>Bagaimana jika ada fasilitas yang rusak?</summary>
                <div class="faq-body"><div class="faq-inner"><p>Laporkan lewat menu Keluhan di akun penghuni. Admin menugaskan teknisi dan kamu bisa memantau progres penanganannya.</p></div></div>
            </details>
            <details class="lazy-reveal">
                <summary>Apakah bisa survei kamar dulu?</summary>
                <div class="faq-body"><div class="faq-inner"><p>Bisa. Hubungi admin lewat WhatsApp untuk mengatur jadwal survei.</p></div></div>
            </details>
        </div>
    </div>
</section>

<section id="kontak">
    <div class="wrap">
        <h2 class="lazy-reveal">Kontak dan Lokasi</h2>
        <p class="sub lazy-reveal">Hubungi admin atau datang langsung untuk survei.</p>
        <div class="kontak" data-lazy-group>
            <div class="lazy-reveal">
                <h3>Alamat</h3>
                <p>{{ config('koskita.alamat') }}</p>
                <a class="tautan" href="{{ config('koskita.maps_url') }}" target="_blank" rel="noopener">Buka di Google Maps</a>
            </div>
            <div class="lazy-reveal">
                <h3>WhatsApp Admin</h3>
                <p>+{{ config('koskita.wa') }}</p>
                <a class="tautan" href="https://wa.me/{{ config('koskita.wa') }}?text={{ $pesanUmum }}" target="_blank" rel="noopener">Chat sekarang</a>
            </div>
            <div class="lazy-reveal">
                <h3>Email</h3>
                <p>{{ config('koskita.email') }}</p>
            </div>
        </div>

        @if (config('koskita.maps_embed'))
            <div class="peta lazy-reveal is-media-loading">
                <iframe src="about:blank" data-src="{{ config('koskita.maps_embed') }}" class="lazy-media" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi {{ config('koskita.nama') }}" allowfullscreen></iframe>
            </div>
        @endif
    </div>
</section>

<footer>
    <div class="wrap">
        <div class="foot-grid" data-lazy-group>
            <div class="lazy-reveal">
                <div class="foot-brand">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                    {{ config('koskita.nama') }}
                </div>
                <p>Kos yang nyaman, bersih, dan harganya jelas. Bayar tagihan dan laporkan keluhan langsung lewat aplikasi.</p>
            </div>

            <div class="lazy-reveal">
                <h4>Tautan Cepat</h4>
                <ul>
                    <li><a href="#kamar">Daftar Kamar</a></li>
                    <li><a href="#kenapa">Kenapa Kami</a></li>
                    <li><a href="#alur">Cara Memesan</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>

            <div class="lazy-reveal">
                <h4>Kontak</h4>
                <p>{{ config('koskita.alamat') }}</p>
                <p>WhatsApp +{{ config('koskita.wa') }}</p>
                <p>{{ config('koskita.email') }}</p>
            </div>
        </div>

        <div class="foot-bawah lazy-reveal">
            &copy; {{ date('Y') }} {{ config('koskita.nama') }} &middot; Sistem Manajemen Kos
        </div>
    </div>
</footer>

<a class="wa" target="_blank" rel="noopener" href="https://wa.me/{{ config('koskita.wa') }}?text={{ $pesanUmum }}" aria-label="Chat WhatsApp">
    <span>Live Chat</span>
    <i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.9L2 22l5.26-1.38A9.9 9.9 0 1 0 12.04 2zm5.8 14c-.25.7-1.45 1.33-2 1.4-.52.06-1.17.09-1.9-.12a17 17 0 0 1-1.7-.63c-3-1.3-4.95-4.3-5.1-4.5-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.6-.37.8-.37h.57c.18 0 .43-.07.67.52.25.6.85 2.07.92 2.22.08.15.13.32.03.52-.1.2-.15.32-.3.5-.15.17-.32.38-.45.52-.15.15-.3.3-.13.6.17.3.77 1.27 1.65 2.05 1.13 1 2.08 1.32 2.38 1.47.3.15.47.12.65-.07.17-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.72.8 2.02.95.3.15.5.22.57.35.08.12.08.72-.17 1.4z"/></svg></i>
</a>

<nav class="bottom-dock" id="bottomDock" aria-label="Navigasi cepat">
    <span class="dock-indicator" aria-hidden="true"></span>
    <a class="dock-item is-active" href="#kamar" data-section="kamar">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
        <span>Kamar</span>
    </a>
    @if ($galeri->isNotEmpty())
        <a class="dock-item" href="#galeri" data-section="galeri">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
            <span>Galeri</span>
        </a>
    @else
        <a class="dock-item" href="#alur" data-section="alur">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="m9 14 2 2 4-4"/></svg>
            <span>Alur</span>
        </a>
    @endif
    <a class="dock-item" href="#ulasan" data-section="ulasan">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>Ulasan</span>
    </a>
    <a class="dock-item" href="#faq" data-section="faq">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><circle cx="12" cy="17" r=".6" fill="currentColor"/></svg>
        <span>FAQ</span>
    </a>
    <a class="dock-item" href="#kontak" data-section="kontak">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
        <span>Kontak</span>
    </a>
</nav>

@vite('resources/js/home.js')

</body>
</html>