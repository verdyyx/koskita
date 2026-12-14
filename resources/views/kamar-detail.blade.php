<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $fasilitas = array_map('trim', preg_split('/[,\n]+/', $kamar->fasilitas ?? '', -1, PREG_SPLIT_NO_EMPTY));
        $fotos     = $kamar->fotos;
        $sampul    = $fotos->first();
        $harga     = 'Rp ' . number_format($kamar->harga, 0, ',', '.');
        $tersedia  = $kamar->status === 'kosong';
        $wa        = fn (string $pesan) => 'https://wa.me/' . config('koskita.wa') . '?text=' . urlencode($pesan);

        $dash = null;
        if (auth()->check()) {
            $dash = match (auth()->user()->role) {
                'admin'    => route('admin.dashboard'),
                'penghuni' => route('penghuni.dashboard'),
                'teknisi'  => route('teknisi.dashboard'),
                default    => route('login'),
            };
        }
    @endphp

    <title>Kamar {{ $kamar->nomor_kamar }} - {{ config('koskita.nama') }}</title>
    <meta name="description" content="Kamar {{ $kamar->nomor_kamar }} {{ $harga }} per bulan. {{ implode(', ', array_slice($fasilitas, 0, 4)) }}">
    <meta property="og:title" content="Kamar {{ $kamar->nomor_kamar }} - {{ $harga }}/bulan">
    <meta property="og:description" content="{{ implode(', ', array_slice($fasilitas, 0, 4)) }}">
    @if ($sampul)<meta property="og:image" content="{{ $sampul->url }}">@endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap"></noscript>

    <script>
        (function () {
            var root = document.documentElement;
            try {
                if (localStorage.getItem('koskita-theme') === 'light') {
                    root.setAttribute('data-theme', 'light');
                    root.style.colorScheme = 'light';
                } else {
                    root.style.colorScheme = 'dark';
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root {
            --accent: #2563eb; --accent-dark: #1d4ed8; --accent-soft: #8fb0ff;
            --bg-top: #0b1230; --bg-bottom: #05070f; --field: #0f1426;
            --field-line: rgba(255, 255, 255, .08); --text: #f1f5ff; --muted: #8b95b0;
            --ok: #4ade80; --bad: #fca5a5;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', sans-serif; color: var(--text); background: var(--bg-bottom); line-height: 1.6; overflow-x: hidden; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

        .nav { position: sticky; top: 0; z-index: 30; background: rgba(11, 18, 48, .82); backdrop-filter: blur(12px); border-bottom: 1px solid var(--field-line); }
        .nav-in { display: flex; align-items: center; justify-content: space-between; height: 66px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 9px; color: var(--accent-soft); font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em; }
        .brand svg { width: 28px; height: 28px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .nav-kanan { display: flex; align-items: center; gap: 14px; }
        .theme-toggle {
            position: relative;
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            padding: 0;
            border-radius: 50%;
            border: 1px solid var(--field-line);
            background: rgba(255, 255, 255, .07);
            color: var(--accent-soft);
            cursor: pointer;
            transition: transform .4s cubic-bezier(0.22, 1, 0.36, 1), border-radius .4s cubic-bezier(0.22, 1, 0.36, 1), background-color .28s ease, border-color .28s ease, color .25s ease;
        }
        .theme-toggle:hover { border-radius: 13px; background: rgba(37, 99, 235, .18); border-color: rgba(143, 176, 255, .45); color: #fff; transform: translateY(-1px) scale(1.04); }
        .theme-toggle:active { transform: scale(0.92); border-radius: 50%; }
        .theme-toggle svg { position: absolute; width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; transition: transform .42s cubic-bezier(0.22, 1, 0.36, 1), opacity .28s ease; }
        .theme-toggle .ikon-matahari { opacity: 1; transform: rotate(0deg) scale(1); }
        .theme-toggle .ikon-bulan { opacity: 0; transform: rotate(-65deg) scale(0.5); }
        html[data-theme="light"] .theme-toggle .ikon-matahari { opacity: 0; transform: rotate(65deg) scale(0.5); }
        html[data-theme="light"] .theme-toggle .ikon-bulan { opacity: 1; transform: rotate(0deg) scale(1); }
        .kembali { color: var(--muted); font-weight: 500; font-size: .92rem; }
        .kembali:hover { color: var(--text); }
        .pill {
            display: inline-block;
            padding: 9px 24px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .3);
            transition: transform .4s cubic-bezier(0.22, 1, 0.36, 1), border-radius .4s cubic-bezier(0.22, 1, 0.36, 1), background-color .25s ease, box-shadow .4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .pill:hover {
            background: var(--accent-dark);
            border-radius: 14px;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 12px 26px rgba(37, 99, 235, .42);
        }
        .pill:active { transform: scale(0.95); border-radius: 999px; }

        .remah { margin: 22px 0 6px; color: var(--muted); font-size: .88rem; }
        .remah a:hover { color: var(--accent-soft); }

        .detail { display: grid; grid-template-columns: 1.25fr 1fr; gap: 28px; margin-top: 14px; align-items: start; }

        /* Galeri */
        .utama { position: relative; aspect-ratio: 4 / 3; border-radius: 24px; overflow: hidden; background: linear-gradient(135deg, #13204f, #0b1230); border: 1px solid var(--field-line); display: grid; place-items: center; }
        .utama img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .utama > svg { width: 72px; height: 72px; fill: none; stroke: rgba(143, 176, 255, .5); stroke-width: 1.3; stroke-linecap: round; stroke-linejoin: round; }
        .status { position: absolute; top: 14px; left: 14px; padding: 4px 14px; border-radius: 999px; font-size: .8rem; font-weight: 700; backdrop-filter: blur(6px); }
        .status.kosong { background: rgba(74, 222, 128, .16); color: var(--ok); border: 1px solid rgba(74, 222, 128, .4); }
        .status.terisi { background: rgba(252, 165, 165, .14); color: var(--bad); border: 1px solid rgba(252, 165, 165, .35); }
        .thumbs { display: flex; gap: 10px; margin-top: 12px; overflow-x: auto; padding-bottom: 4px; }
        .thumb { flex: none; width: 88px; height: 66px; padding: 0; border-radius: 12px; overflow: hidden; border: 2px solid transparent; background: var(--field); cursor: pointer; opacity: .65; transition: opacity .15s, border-color .15s; }
        .thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .thumb:hover { opacity: 1; }
        .thumb.aktif { opacity: 1; border-color: var(--accent); }

        /* Info */
        .info { background: var(--field); border: 1px solid var(--field-line); border-radius: 24px; padding: 26px; position: sticky; top: 86px; }
        .info h1 { font-size: 1.7rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2; }
        .harga { margin: 12px 0 4px; font-size: 1.9rem; font-weight: 800; color: var(--accent-soft); }
        .harga small { font-size: .9rem; font-weight: 500; color: var(--muted); }
        .alamat { color: var(--muted); font-size: .88rem; margin-bottom: 18px; }
        .info h2 { font-size: 1rem; margin: 18px 0 10px; }
        .fas { list-style: none; display: grid; gap: 9px; }
        .fas li { display: flex; align-items: center; gap: 10px; color: #c3cbe3; font-size: .95rem; }
        .fas svg { width: 18px; height: 18px; flex: none; fill: none; stroke: var(--ok); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
        .kosong-fas { color: var(--muted); font-size: .92rem; }
        .aksi {
            display: block;
            text-align: center;
            padding: 13px;
            border-radius: 999px;
            font-weight: 700;
            margin-top: 12px;
            transition: transform .4s cubic-bezier(0.22, 1, 0.36, 1), border-radius .4s cubic-bezier(0.22, 1, 0.36, 1), background-color .25s ease, border-color .25s ease, box-shadow .4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .aksi.ya { background: var(--accent); color: #fff; box-shadow: 0 8px 22px rgba(37, 99, 235, .3); }
        .aksi.ya:hover { background: var(--accent-dark); border-radius: 16px; transform: translateY(-2px) scale(1.015); box-shadow: 0 12px 28px rgba(37, 99, 235, .42); }
        .aksi.ya:active { transform: scale(0.96); border-radius: 999px; }
        .aksi.garis { border: 1px solid var(--field-line); color: var(--text); font-weight: 600; }
        .aksi.garis:hover { border-color: var(--accent); background: rgba(37, 99, 235, .1); border-radius: 16px; transform: translateY(-2px); }
        .aksi.garis:active { transform: scale(0.96); border-radius: 999px; }
        .aksi.tidak { background: rgba(255, 255, 255, .06); color: var(--muted); cursor: not-allowed; }
        .catatan { margin-top: 14px; color: var(--muted); font-size: .8rem; text-align: center; }

        /* Kamar lain */
        .lain { margin-top: 56px; }
        .lain h2 { font-size: 1.4rem; margin-bottom: 18px; }
        .lain-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; }
        .lain-kartu { background: var(--field); border: 1px solid var(--field-line); border-radius: 20px; overflow: hidden; transition: transform .15s, border-color .15s; }
        .lain-kartu:hover { transform: translateY(-3px); border-color: rgba(37, 99, 235, .6); }
        .lain-foto { position: relative; overflow: hidden; height: 130px; background: linear-gradient(135deg, #13204f, #0b1230); display: grid; place-items: center; }
        .lain-foto img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .lain-foto svg { width: 40px; height: 40px; fill: none; stroke: rgba(143, 176, 255, .5); stroke-width: 1.4; stroke-linecap: round; stroke-linejoin: round; }
        .lain-isi { padding: 14px 16px 16px; }
        .lain-isi b { display: block; }
        .lain-isi span { color: var(--accent-soft); font-weight: 700; }

        footer { margin-top: 70px; padding: 26px 0 90px; border-top: 1px solid var(--field-line); text-align: center; color: #5d6786; font-size: .85rem; }

        .wa { position: fixed; right: 18px; bottom: 18px; z-index: 40; display: flex; align-items: center; gap: 10px; }
        .wa span { background: var(--field); border: 1px solid var(--field-line); padding: 8px 16px; border-radius: 999px; font-weight: 600; font-size: .9rem; }
        .wa i { width: 52px; height: 52px; border-radius: 50%; background: #22c55e; display: grid; place-items: center; box-shadow: 0 10px 26px rgba(34, 197, 94, .4); }
        .wa i svg { width: 28px; height: 28px; fill: #fff; }

        a:focus-visible, button:focus-visible { outline: 3px solid rgba(143, 176, 255, .6); outline-offset: 2px; }

        @media (max-width: 860px) {
            .detail { grid-template-columns: 1fr; }
            .info { position: static; }
        }
        @media (max-width: 560px) {
            .nav-kanan { gap: 10px; }
            .brand { font-size: 1.15rem; }
            .kembali { display: flex; font-size: .85rem; }
            .pill { padding: 8px 16px; font-size: .88rem; }
            .info { padding: 20px; }
            .info h1 { font-size: 1.45rem; }
            .harga { font-size: 1.6rem; }
            .wa span { display: none; }
        }

        /* Mode Terang */
        html[data-theme="light"] {
            --accent: #2563eb; --accent-dark: #1d4ed8; --accent-soft: #1d4ed8;
            --bg-top: #eaf1ff; --bg-bottom: #f4f7fb; --field: #ffffff;
            --field-line: #dbe5f5; --text: #0f172a; --muted: #5b6b84;
            --ok: #15803d; --bad: #b91c1c;
        }
        html[data-theme="light"] .nav { background: rgba(255, 255, 255, .84); box-shadow: 0 4px 20px rgba(15, 23, 42, .05); }
        html[data-theme="light"] .theme-toggle { background: #eef4ff; border-color: #cbd9f2; color: #1d4ed8; }
        html[data-theme="light"] .theme-toggle:hover { background: #dbeafe; border-color: #93c5fd; color: #1e40af; }
        html[data-theme="light"] .utama,
        html[data-theme="light"] .lain-foto { background: linear-gradient(135deg, #dbeafe, #eff6ff); }
        html[data-theme="light"] .utama > svg,
        html[data-theme="light"] .lain-foto svg { stroke: rgba(37, 99, 235, .45); }
        html[data-theme="light"] .status.kosong { background: rgba(220, 252, 231, .92); color: #15803d; border-color: rgba(22, 163, 74, .35); }
        html[data-theme="light"] .status.terisi { background: rgba(254, 226, 226, .92); color: #b91c1c; border-color: rgba(220, 38, 38, .3); }
        html[data-theme="light"] .info,
        html[data-theme="light"] .lain-kartu { box-shadow: 0 4px 20px rgba(15, 23, 42, .05); }
        html[data-theme="light"] .fas li { color: #334155; }
        html[data-theme="light"] .aksi.tidak { background: #f1f5f9; color: #64748b; }
        html[data-theme="light"] .aksi.garis:hover { background: #eff6ff; color: #1d4ed8; }
        html[data-theme="light"] footer { color: #64748b; }
        html[data-theme="light"] .wa span { box-shadow: 0 8px 22px rgba(15, 23, 42, .1); }

    </style>
</head>

<body>

<header class="nav">
    <div class="wrap nav-in">
        <a class="brand" href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
            {{ config('koskita.nama') }}
        </a>
        <div class="nav-kanan">
            <a class="kembali" href="{{ route('home') }}#kamar">&larr; Semua kamar</a>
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

<main class="wrap">

    <p class="remah"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('home') }}#kamar">Kamar</a> / Kamar {{ $kamar->nomor_kamar }}</p>

    <div class="detail">

        <div>
            <div class="utama">
                @if ($sampul)
                    <img id="fotoUtama" src="{{ $sampul->url }}" alt="Foto kamar {{ $kamar->nomor_kamar }}">
                @else
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                @endif
                <span class="status {{ $kamar->status }}">{{ $tersedia ? 'Tersedia' : 'Terisi' }}</span>
            </div>

            @if ($fotos->count() > 1)
                <div class="thumbs">
                    @foreach ($fotos as $i => $f)
                        <button type="button" class="thumb {{ $i === 0 ? 'aktif' : '' }}" data-foto="{{ $f->url }}" aria-label="Lihat foto {{ $i + 1 }}">
                            <img src="{{ $f->url }}" alt="" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="info">
            <h1>Kamar {{ $kamar->nomor_kamar }}</h1>
            <div class="harga">{{ $harga }} <small>/ bulan</small></div>
            <p class="alamat">{{ config('koskita.alamat') }}</p>

            <h2>Fasilitas</h2>
            @if ($fasilitas)
                <ul class="fas">
                    @foreach ($fasilitas as $f)
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            {{ $f }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="kosong-fas">Informasi fasilitas belum diisi. Tanyakan langsung ke admin.</p>
            @endif

            @if ($tersedia)
                <a class="aksi ya" target="_blank" rel="noopener"
                   href="{{ $wa('Halo admin ' . config('koskita.nama') . ', saya tertarik dengan kamar ' . $kamar->nomor_kamar . ' (' . $harga . '/bulan). Apakah masih tersedia?') }}">
                    Pesan via WhatsApp
                </a>
                <a class="aksi garis" target="_blank" rel="noopener"
                   href="{{ $wa('Halo admin ' . config('koskita.nama') . ', saya ingin survei kamar ' . $kamar->nomor_kamar . '. Kapan bisa dijadwalkan?') }}">
                    Jadwalkan survei
                </a>
            @else
                <span class="aksi tidak">Kamar sedang terisi</span>
                <a class="aksi garis" href="{{ route('home') }}#kamar">Lihat kamar yang tersedia</a>
            @endif

            <p class="catatan">Harga dan ketersediaan dapat berubah. Konfirmasi ke admin sebelum membayar.</p>
        </aside>

    </div>

    @if ($lainnya->isNotEmpty())
        <section class="lain">
            <h2>Kamar lain yang tersedia</h2>
            <div class="lain-grid">
                @foreach ($lainnya as $l)
                    <a class="lain-kartu" href="{{ route('kamar.detail', $l) }}">
                        <div class="lain-foto">
                            @php $s = $l->fotos->first(); @endphp
                            @if ($s)
                                <img src="{{ $s->url }}" alt="Kamar {{ $l->nomor_kamar }}" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                            @endif
                        </div>
                        <div class="lain-isi">
                            <b>Kamar {{ $l->nomor_kamar }}</b>
                            <span>Rp {{ number_format($l->harga, 0, ',', '.') }}</span> / bulan
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</main>

<footer>
    <div class="wrap">&copy; {{ date('Y') }} {{ config('koskita.nama') }} &middot; Sistem Manajemen Kos</div>
</footer>

<a class="wa" target="_blank" rel="noopener" href="{{ $wa('Halo admin ' . config('koskita.nama') . ', saya ingin tanya soal kamar kos.') }}" aria-label="Chat WhatsApp">
    <span>Live Chat</span>
    <i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.9L2 22l5.26-1.38A9.9 9.9 0 1 0 12.04 2zm5.8 14c-.25.7-1.45 1.33-2 1.4-.52.06-1.17.09-1.9-.12a17 17 0 0 1-1.7-.63c-3-1.3-4.95-4.3-5.1-4.5-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.6-.37.8-.37h.57c.18 0 .43-.07.67.52.25.6.85 2.07.92 2.22.08.15.13.32.03.52-.1.2-.15.32-.3.5-.15.17-.32.38-.45.52-.15.15-.3.3-.13.6.17.3.77 1.27 1.65 2.05 1.13 1 2.08 1.32 2.38 1.47.3.15.47.12.65-.07.17-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.72.8 2.02.95.3.15.5.22.57.35.08.12.08.72-.17 1.4z"/></svg></i>
</a>

@vite('resources/js/app.js')
<script>
    (function () {
        var btn = document.getElementById('themeToggle');
        if (!btn) return;
        var root = document.documentElement;
        function sync() {
            var isLight = root.getAttribute('data-theme') === 'light';
            btn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
            btn.setAttribute('aria-label', isLight ? 'Ganti ke mode gelap' : 'Ganti ke mode terang');
        }
        sync();
        btn.addEventListener('click', function () {
            var nextLight = root.getAttribute('data-theme') !== 'light';
            if (nextLight) {
                root.setAttribute('data-theme', 'light');
                root.style.colorScheme = 'light';
                try { localStorage.setItem('koskita-theme', 'light'); } catch (e) {}
            } else {
                root.removeAttribute('data-theme');
                root.style.colorScheme = 'dark';
                try { localStorage.setItem('koskita-theme', 'dark'); } catch (e) {}
            }
            sync();
        });
    })();
</script>

</body>
</html>