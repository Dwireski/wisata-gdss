<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GDSS Wisata')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #fbf8ef; --card: #ffffff; --ink: #0f172a; --muted: #475569; --line: #ece6d3;
            --primary: #3b3e43; --primary-2: #52565c; --primary-soft: #fff5bd; --primary-ink: #2a2c30; --kuning: #ffd60a; --kuning-tua: #f2b705; --arang: #3b3e43;
            --ok: #059669; --ok-soft: #d1fae5; --warn: #b45309; --warn-soft: #fef3c7;
            --bad: #b91c1c; --bad-soft: #fee2e2;
            --shadow: 0 2px 6px rgba(40,36,20,.06), 0 12px 28px rgba(40,36,20,.09);
            --r-sm: 8px; --r-md: 14px; --r-lg: 22px; --radius: var(--r-md);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: clip; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
               color: var(--ink); line-height: 1.5; min-height: 100vh; background: var(--bg); overflow-x: clip; }
        a { color: var(--primary); }
        a[href], button:not(:disabled), summary, select, label[for], label.check,
        input[type="checkbox"]:not(:disabled), input[type="radio"]:not(:disabled) { cursor: pointer; }
        button:disabled, input:disabled, select:disabled { cursor: not-allowed; }
        :is(a, button, summary, input, select, textarea, [tabindex]):focus-visible {
            outline: 3px solid var(--kuning-tua); outline-offset: 2px; box-shadow: 0 0 0 5px rgba(43,45,49,.22);
        }

        /* Transisi halus antar halaman */
        @view-transition { navigation: auto; }
        .nav { view-transition-name: nav; }
        ::view-transition-old(root) { animation: 140ms ease-in both vt-keluar; }
        ::view-transition-new(root) { animation: 260ms ease-out both vt-masuk; }
        @keyframes vt-keluar { to { opacity: 0; } }
        @keyframes vt-masuk { from { opacity: 0; } }

        /* Batang progres dan grafik tumbuh dari kiri */
        .bar div, .cfill { transform-origin: left center; animation: tumbuh .8s cubic-bezier(.22,.8,.3,1) .15s both; }
        @keyframes tumbuh { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        .btn, .btn-link, .links a, .card { transition: transform .18s cubic-bezier(.22,.8,.3,1), box-shadow .18s ease, background-color .15s ease, border-color .15s ease, color .15s ease; }

        @media (prefers-reduced-motion: reduce) {
            @view-transition { navigation: none; }
            html { scroll-behavior: auto; }
            .bar div, .cfill, .vb-bar, .winner::after, .pb-garis path { animation: none !important; }
            * { transition: none !important; }
        }

        /* Navigasi */
        .nav { position: sticky; top: 0; z-index: 10; background: rgba(255,255,255,.85); backdrop-filter: blur(10px);
               border-bottom: 1px solid var(--line); }
        .nav-inner { max-width: 1120px; margin: 0 auto; padding: 10px 20px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 18px; color: var(--ink); text-decoration: none; }
        .links { display: flex; gap: 4px; flex: 1; overflow-x: auto; }
        .nav-toggle { display: none; min-height: 44px; align-items: center; gap: 7px; padding: 0 14px; background: #fff; border: 1px solid var(--line);
                      border-radius: var(--r-sm); color: var(--ink); font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .nav-toggle svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }
        .links a { min-height: 44px; display: inline-flex; align-items: center; padding: 10px 14px; border-radius: var(--r-sm); color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 600; white-space: nowrap; }
        .links a:hover { color: var(--ink); background: var(--primary-soft); }
        .links a.aktif { color: var(--primary-ink); background: var(--primary-soft); }
        .user { display: flex; align-items: center; gap: 12px; }
        .chip { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; }
        .chip small { display: block; color: var(--muted); font-weight: 500; font-size: 12px; line-height: 1.1; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; color: #fff; font-weight: 800;
                  background: linear-gradient(135deg, var(--primary-2), var(--primary)); }
        .btn-link { min-height: 44px; display: inline-flex; align-items: center; background: #fff; border: 1px solid var(--line); color: var(--ink); padding: 10px 14px; border-radius: var(--r-sm);
                    cursor: pointer; font: inherit; font-size: 13px; font-weight: 600; }
        .btn-link:hover { border-color: var(--primary-2); color: var(--primary); }
        a.btn-link { display: inline-flex; text-decoration: none; }

        .wrap { max-width: 1120px; margin: 28px auto 40px; padding: 0 20px; }
        .foot { max-width: 1120px; margin: 0 auto; padding: 0 20px 28px; color: var(--muted); font-size: 12px; }

        /* Judul */
        h1 { margin: 0 0 6px; font-size: 30px; line-height: 1.2; font-weight: 800; letter-spacing: -.02em;
             color: var(--ink); }
        h2 { margin: 0 0 10px; font-size: 17px; font-weight: 700; color: var(--ink); }
        .muted { color: var(--muted); margin: 0 0 18px; }
        p { margin-top: 0; }

        /* Kartu */
        .grid { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px; }
        .grid .card { flex: 1 1 min(300px, 100%); margin-bottom: 0; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: var(--r-md); padding: 22px; margin-bottom: 20px; box-shadow: none; }
        .card.accent { border-top: 4px solid var(--primary-2); }

        /* Statistik ringkas */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0; margin-bottom: 20px;
                 background: var(--card); border: 1px solid var(--line); border-radius: var(--r-md); box-shadow: none; }
        .stat { display: flex; align-items: center; gap: 14px; padding: 18px 22px; border-right: 1px solid var(--line); }
        .stat:last-child { border-right: 0; }
        .stat b { display: block; font-size: 22px; line-height: 1.1; font-weight: 800; }
        .stat span.l { color: var(--muted); font-size: 13px; }
        .ico { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; flex: none; }
        .ico svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .i1 { background: #fff5bd; color: #8a6a00; } .i2 { background: #d1fae5; color: #059669; }
        .i3 { background: #fff1e0; color: #ea580c; } .i4 { background: #fce7f3; color: #db2777; }

        /* Badge */
        .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge.ok { background: var(--ok-soft); color: #065f46; }
        .badge.warn { background: var(--warn-soft); color: #92400e; }
        .badge.none { background: #eceef5; color: #475569; }
        .badge.bad { background: var(--bad-soft); color: #991b1b; }

        .bar { height: 8px; background: #e9ebf7; border-radius: 999px; overflow: hidden; margin: 10px 0 14px; }
        .bar div { height: 100%; background: linear-gradient(90deg, var(--primary-2), var(--primary)); border-radius: 999px; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px 12px; border-bottom: 1px solid var(--line); }
        th { color: var(--muted); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; background: transparent; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover td { background: #fafaff; }
        td.num, th.num { text-align: right; }
        tr.juara td { background: var(--primary-soft); font-weight: 700; color: var(--primary-ink); }
        td.aksi { white-space: nowrap; }
        .aksi-tabel { display: inline-flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .scroll { overflow-x: auto; }

        /* Tombol */
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; background: var(--arang); color: #fff; border: 0; padding: 11px 20px;
               border-radius: var(--r-sm); cursor: pointer; font: inherit; font-size: 14px; font-weight: 700; text-decoration: none;
               box-shadow: none; transition: transform .12s, background-color .12s; }
        .btn:hover { background: #24262a; transform: translateY(-1px); }
        .btn.kuning { background: var(--kuning); color: #2a2c30; } .btn.kuning:hover { background: var(--kuning-tua); }
        .btn[disabled] { background: #e5e7eb; color: #374151; box-shadow: none; cursor: not-allowed; transform: none; }
        a.btn { display: inline-flex; }
        .btn.secondary { background: #fff; color: var(--ink); border: 1px solid var(--line); box-shadow: none; margin-left: 8px; }
        .btn.secondary:hover { border-color: var(--arang); color: var(--ink); background: #fff; }
        .btn.small { min-height: 44px; padding: 10px 16px; font-size: 13px; }
        .btn.danger { background: #dc2626; box-shadow: none; } .btn.danger:hover { background: #b91c1c; }

        /* Formulir */
        label { display: block; margin: 14px 0 6px; font-size: 13px; font-weight: 600; color: #334155; }
        label.check { display: flex; align-items: center; gap: 8px; margin: 14px 0; font-weight: 500; }
        input[type=email], input[type=password], input[type=text], input[type=number] {
            width: 100%; padding: 11px 14px; border: 1px solid var(--line); border-radius: 8px; font: inherit; font-size: 14px; background: #fff; }
        input:focus { outline: 0; border-color: var(--kuning-tua); box-shadow: 0 0 0 4px rgba(255,214,10,.35); }
        .error { color: var(--bad); font-size: 13px; margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 0 18px; margin-bottom: 8px; }

        /* Notifikasi */
        .alert { padding: 14px 18px; border-radius: 14px; margin-bottom: 18px; border: 1px solid transparent; font-size: 14px; }
        .alert ul { margin: 6px 0 0; padding-left: 20px; }
        .alert.ok { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .alert.err { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
        .alert.warn { background: #fffbeb; color: #92400e; border-color: #fde68a; }

        /* Banner keputusan */
        .winner { display: flex; align-items: center; gap: 16px; padding: 24px 28px; border-radius: var(--radius); margin-bottom: 20px; color: #fff;
                  background: linear-gradient(120deg, #2b2d31 0%, #3b3e43 60%, #55595f 100%); box-shadow: 0 14px 34px rgba(30,28,20,.22); font-size: 18px; }
        .winner strong { font-size: 26px; font-weight: 800; letter-spacing: -.01em; }
        .winner .trophy { width: 52px; height: 52px; border-radius: 12px; background: var(--kuning); display: grid; place-items: center; flex: none; }
        .winner svg { width: 28px; height: 28px; fill: none; stroke: #2a2c30; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Form penilaian */
        .rate { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; padding: 12px 0; border-bottom: 1px solid var(--line); }
        .rate:last-child { border-bottom: 0; }
        .rate-label { font-size: 14px; }
        .rate-options { display: flex; gap: 8px; }
        .radio { position: relative; display: inline-block; margin: 0; }
        .radio input { position: absolute; opacity: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
        .radio span { display: inline-block; width: 44px; height: 44px; line-height: 42px; text-align: center; border: 1px solid var(--line);
                      border-radius: var(--r-sm); background: #fff; font-weight: 700; transition: all .12s; }
        .radio:hover span { border-color: var(--primary-2); }
        .radio input:checked + span { background: linear-gradient(135deg, var(--primary-2), var(--primary)); border-color: var(--primary); color: #fff;
                                      box-shadow: 0 4px 12px rgba(30,28,20,.22); }
        .radio input:focus + span { outline: 3px solid rgba(255,214,10,.6); }

        /* Grafik */
        .chart { margin: 8px 0; }
        .crow { display: flex; align-items: center; gap: 12px; margin: 8px 0; }
        .crow.small { margin: 4px 0; }
        .clabel { width: 130px; font-size: 14px; flex: none; font-weight: 600; }
        .ctrack { flex: 1; height: 14px; background: #eceef8; border-radius: 999px; overflow: hidden; }
        .crow.small .ctrack { height: 9px; }
        .cfill { height: 100%; border-radius: 999px; min-width: 2px; }
        .cval { width: 44px; text-align: right; font-size: 13px; font-weight: 700; flex: none; }
        .cgroup { margin: 14px 0; }
        .clabel-g { font-size: 14px; font-weight: 700; color: var(--ink); }
        .c0 { background: #3b3e43; } .c1 { background: #f59e0b; } .c2 { background: #10b981; }
        .c3 { background: #8b5cf6; } .c4 { background: #ec4899; } .c5 { background: #06b6d4; }
        .c-juara { background: linear-gradient(90deg, #ffd60a, #f2b705); }
        .legend { display: flex; flex-wrap: wrap; gap: 16px; font-size: 13px; margin-bottom: 8px; }
        .sw { display: inline-block; width: 12px; height: 12px; border-radius: 4px; margin-right: 6px; vertical-align: -1px; }

        /* Dasbor grafik (halaman Hasil Akhir) */
        .tm0 { background: #ffd60a; } .tm1 { background: #3b3e43; } .tm2 { background: #a8abb1; }
        .tm3 { background: #c9a30a; } .tm4 { background: #e6dfc3; } .tm5 { background: #6b6e75; }
        .st0 { stroke: #ffd60a; } .st1 { stroke: #3b3e43; } .st2 { stroke: #a8abb1; }
        .st3 { stroke: #c9a30a; } .st4 { stroke: #e6dfc3; } .st5 { stroke: #6b6e75; }
        .dash-band { background: var(--arang); border-radius: var(--radius); padding: 14px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .dash-stat { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 10px; background: rgba(255,255,255,.07); color: #fff; }
        .dash-stat .ik { width: 38px; height: 38px; flex: none; display: grid; place-items: center; border-radius: 10px; background: rgba(255,214,10,.16); color: var(--kuning); }
        .dash-stat .ik svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .dash-stat .jd { font-size: 12px; color: #d6d7da; }
        .dash-stat .nilai { font-size: 20px; font-weight: 800; line-height: 1.2; }
        .dash-stat .pil { margin-left: 6px; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 999px; background: rgba(255,214,10,.2); color: var(--kuning); vertical-align: 3px; }
        .dash-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .dash-row .card, .gauge-row .card { margin-bottom: 0; min-width: 0; }
        .dn-isi { display: flex; gap: 16px; align-items: center; }
        .dn-panel { flex: 0 0 168px; background: #fffbea; border-radius: 10px; padding: 14px; }
        .dn-panel .lbl { font-size: 12px; color: var(--muted); }
        .dn-panel .angka { font-size: 30px; font-weight: 800; line-height: 1.1; margin: 2px 0; }
        .dn-leg { list-style: none; margin: 12px 0 0; padding: 0; }
        .dn-leg li { display: flex; justify-content: space-between; gap: 8px; font-size: 12.5px; padding: 3px 0; }
        .dn-leg li span { display: flex; align-items: center; white-space: nowrap; }
        .dn-leg .sw { flex: none; margin-right: 6px; }
        .dn-wrap { position: relative; flex: 1; max-width: 230px; margin: 0 auto; min-width: 150px; }
        .dn, .dial svg { display: block; width: 100%; transform: rotate(-90deg); }
        .dn circle, .dial circle { fill: none; stroke-width: 5.4; }
        .dn .trk, .dial .trk { stroke: #f1ecd9; }
        .dial circle.isi { stroke-linecap: round; }
        .dn-tengah { position: absolute; inset: 0; display: grid; place-items: center; text-align: center; padding: 28%; }
        .dn-tengah b { display: block; font-size: 13px; line-height: 1.2; }
        .dn-tengah span { font-size: 11px; color: var(--muted); }
        .vb { display: flex; align-items: flex-end; gap: 8px; height: 210px; margin-top: 22px; padding: 0 4px;
              border-bottom: 1px solid var(--line);
              background: repeating-linear-gradient(to top, transparent 0, transparent calc(25% - 1px), #f3eedb calc(25% - 1px), #f3eedb 25%); }
        .vb-grup { flex: 1; min-width: 0; height: 100%; display: flex; justify-content: center; align-items: flex-end; gap: 4px; }
        .vb-bar { position: relative; flex: 1 1 0; min-width: 0; max-width: 24px; border-radius: 6px 6px 0 0; transform-origin: bottom; animation: tumbuhY .8s cubic-bezier(.22,.8,.3,1) .15s both; }
        .vb-bar span { position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); padding-bottom: 3px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .vb-label { display: flex; gap: 8px; padding: 6px 4px 0; }
        .vb-label div { flex: 1; min-width: 0; text-align: center; font-size: 11.5px; font-weight: 600; overflow-wrap: anywhere; }
        @keyframes tumbuhY { from { transform: scaleY(0); } to { transform: scaleY(1); } }
        .gauge-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        .gauge { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .gauge .jd { font-size: 15px; font-weight: 700; margin-bottom: 6px; }
        .gauge .info { font-size: 12px; color: var(--muted); margin-top: 6px; }
        .dial { position: relative; width: 84px; flex: none; }
        .dial b { position: absolute; inset: 0; display: grid; place-items: center; font-size: 15px; }
        @media (max-width: 900px) {
            .dash-band { grid-template-columns: 1fr 1fr; }
            .dash-row, .gauge-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .dn-isi { flex-direction: column; } .dn-panel { flex: none; width: 100%; }
            .vb { margin-top: 34px; gap: 4px; } .vb-grup { gap: 2px; }
            .vb-bar span { writing-mode: vertical-rl; transform: translateX(-50%) rotate(180deg); font-size: 9.5px; }
        }

        /* Halaman masuk */
        .auth { display: grid; grid-template-columns: 1.1fr .9fr; gap: 36px; align-items: center; min-height: calc(100vh - 140px); }
        .auth-hero h1, .auth-hero h2 { font-size: 46px; line-height: 1.08; font-weight: 800; letter-spacing: -.03em; margin: 0 0 16px; }
        .auth-hero h1 em, .auth-hero h2 em { font-style: normal; background: linear-gradient(transparent 62%, var(--kuning) 62% 92%, transparent 92%); padding: 0 4px; }
        .auth-hero p { color: var(--muted); font-size: 16px; max-width: 480px; }
        .login { max-width: 420px; width: 100%; margin: 0 auto; padding: 30px; box-shadow: var(--shadow); }
        .login h2 { margin: 0 0 6px; font-size: 28px; line-height: 1.2; font-weight: 800; letter-spacing: -.02em; color: var(--ink); }
        .login .btn { width: 100%; padding: 13px; }

        /* Toast */
        .toasts { position: fixed; top: 76px; right: 20px; z-index: 60; display: flex; flex-direction: column; gap: 10px; width: min(380px, calc(100vw - 32px)); pointer-events: none; }
        .toast { pointer-events: auto; position: relative; display: flex; gap: 12px; align-items: flex-start; background: #fff; border: 1px solid var(--line);
                 border-left: 5px solid var(--ok); border-radius: 14px; padding: 14px 16px 16px; box-shadow: 0 14px 36px rgba(15,23,42,.18);
                 overflow: hidden; color: var(--ok); animation: toast-in .35s cubic-bezier(.22,.8,.3,1) both; }
        .toast.err { border-left-color: var(--bad); color: var(--bad); }
        .toast .t-ico { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; flex: none; background: var(--ok-soft); }
        .toast.err .t-ico { background: var(--bad-soft); }
        .toast .t-ico svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
        .toast .t-body { flex: 1; font-size: 14px; color: var(--ink); line-height: 1.45; }
        .toast .t-title { font-weight: 800; color: currentColor; margin-bottom: 1px; }
        .toast .t-x { min-width: 44px; min-height: 44px; display: grid; place-items: center; background: none; border: 0; cursor: pointer; color: var(--muted); font-size: 20px; line-height: 1; padding: 0; margin: -6px -8px -6px 0; border-radius: var(--r-sm); }
        .toast .t-timer { position: absolute; left: 0; bottom: 0; height: 3px; background: currentColor; opacity: .55; animation: t-timer 5s linear forwards; }
        .toast.keluar { animation: toast-out .25s ease-in forwards; }
        @keyframes toast-in { from { opacity: 0; transform: translateX(28px); } to { opacity: 1; transform: none; } }
        @keyframes toast-out { to { opacity: 0; transform: translateX(28px); } }
        @keyframes t-timer { from { width: 100%; } to { width: 0; } }

        /* Tombol memuat */
        .btn.memuat { cursor: progress; }
        .btn.memuat::before { content: ''; display: inline-block; width: 12px; height: 12px; margin-right: 8px; vertical-align: -2px;
                              border: 2px solid rgba(255,255,255,.45); border-top-color: #fff; border-radius: 50%; animation: putar .7s linear infinite; }
        .btn.memuat[disabled] { background: linear-gradient(135deg, var(--primary-2), var(--primary)); box-shadow: none; transform: none; }
        .btn.danger.memuat[disabled] { background: linear-gradient(135deg, #ef4444, #dc2626); }
        @keyframes putar { to { transform: rotate(360deg); } }

        /* Kolom password dengan tombol mata */
        .pw { position: relative; }
        .pw input { padding-right: 52px; }
        .pw-toggle { position: absolute; right: 4px; top: 50%; transform: translateY(-50%); width: 44px; height: 44px; border: 0; background: none;
                     border-radius: var(--r-sm); cursor: pointer; color: var(--muted); display: grid; place-items: center; padding: 0; }
        .pw-toggle:hover { background: var(--primary-soft); color: var(--primary); }
        .pw-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Pil skor 1-5 */
        .sk { font-style: normal; display: inline-block; min-width: 30px; padding: 2px 9px; border-radius: 999px; font-weight: 800; text-align: center; font-size: 13px; }
        .sk5 { background: #d1fae5; color: #065f46; } .sk4 { background: #ecfccb; color: #3f6212; } .sk3 { background: #fef3c7; color: #92400e; }
        .sk2 { background: #ffedd5; color: #9a3412; } .sk1 { background: #fee2e2; color: #991b1b; }
        .kode { display: inline-block; background: var(--primary-soft); color: var(--primary-ink); font-weight: 800; font-size: 12px; padding: 3px 10px; border-radius: 8px; }
        .rank { display: inline-grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; background: #eef0f8; font-weight: 800; font-size: 13px; color: #475569; }
        .rank.r1 { background: var(--kuning); color: #2a2c30; box-shadow: 0 4px 10px rgba(30,28,20,.22); }

        /* Halaman penilaian */
        .skala { display: flex; flex-wrap: wrap; gap: 8px; margin: 4px 0 14px; }
        .skala span { display: inline-flex; align-items: center; gap: 8px; background: #f7f8fd; border: 1px solid var(--line); border-radius: 999px; padding: 4px 12px 4px 4px; font-size: 13px; font-weight: 600; }
        .skala .sk { min-width: 26px; }
        .kriteria-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 8px 18px; margin: 0; padding: 0; list-style: none; font-size: 14px; }
        .kriteria-list .bobot { color: var(--muted); font-size: 12px; font-weight: 600; }
        .sticky-progress { position: sticky; top: 72px; z-index: 5; display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
                           background: #fff; border: 1px solid var(--line); border-radius: var(--r-md);
                           padding: 12px 18px; margin-bottom: 20px; box-shadow: none; }
        .sticky-progress .teks { font-weight: 700; font-size: 14px; white-space: nowrap; }
        .sticky-progress .bar { flex: 1; min-width: 140px; margin: 0; }
        #prog-isi { transition: width .3s ease; }
        .dest-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 6px; }
        .dest-head h2 { margin: 0; display: flex; align-items: center; gap: 10px; }
        .chips { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px; }
        .chip2 { font-size: 12px; background: #f5f6fc; border: 1px solid var(--line); padding: 3px 10px; border-radius: 999px; color: #475569; font-weight: 600; }
        .rate { align-items: flex-start; border-radius: 12px; transition: background .2s; }
        .rate.kosong { background: #fff6f6; box-shadow: inset 3px 0 0 var(--bad); padding-left: 14px; }
        .rate-label { display: flex; align-items: center; gap: 10px; padding-top: 8px; }
        .rate-kanan { display: flex; flex-direction: column; gap: 4px; }
        .rate-ends { display: flex; justify-content: space-between; font-size: 11px; color: var(--muted); font-weight: 600; padding: 0 2px; }
        .aksi-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .aksi-form .btn.secondary { margin-left: 0; }

        /* Podium */
        .podium { display: flex; justify-content: center; align-items: flex-end; gap: 14px; margin: 14px 0 0; }
        .pod { flex: 1 1 0; max-width: 230px; text-align: center; }
        .pod-info { padding: 0 6px 12px; }
        .pod-name { font-weight: 800; font-size: 16px; line-height: 1.25; }
        .pod-poin { color: var(--muted); font-size: 13px; font-weight: 600; }
        .pod-blok { display: grid; place-items: center; font-weight: 800; font-size: 30px; color: #fff; border-radius: 16px 16px 0 0;
                    transform-origin: bottom center; animation: tumbuh-y .8s cubic-bezier(.22,.8,.3,1) .2s both; }
        .pod.p1 .pod-blok { height: 150px; background: linear-gradient(160deg, #ffd60a, #f2b705); color: #2a2c30; box-shadow: 0 14px 30px rgba(30,28,20,.22); animation-delay: .35s; }
        .pod.p2 .pod-blok { height: 112px; background: linear-gradient(160deg, #6b6f76, #55595f); }
        .pod.p3 .pod-blok { height: 84px; background: linear-gradient(160deg, #a7abb1, #8e9298); animation-delay: .1s; }
        .pod.p1 .pod-name { font-size: 20px; color: var(--primary-ink); }
        @keyframes tumbuh-y { from { transform: scaleY(0); } to { transform: scaleY(1); } }

        /* Foto destinasi */
        .foto { display: block; object-fit: cover; background: #e5e7f5; flex: none; }
        .foto-fallback { position: relative; overflow: hidden; display: block;
                         background: linear-gradient(160deg, hsl(var(--h) 72% 64%), hsl(calc(var(--h) + 45) 70% 40%)); }
        .foto-fallback .scene { position: absolute; inset: 0; width: 100%; height: 100%; display: block; }
        .sc-bali { background: linear-gradient(180deg, #ffb36b 0%, #ff7a59 45%, #c2476b 100%); }
        .sc-yogyakarta { background: linear-gradient(180deg, #ffe0a3 0%, #f7a46b 50%, #7a4e8f 100%); }
        .sc-makassar { background: linear-gradient(180deg, #ffd27a 0%, #ff9a56 42%, #2c6e9b 42%, #12456b 100%); }
        .sc-labuan { background: linear-gradient(180deg, #bfeefb 0%, #7fd6ea 40%, #1aa5c4 40%, #0b6e93 100%); }
        .sc-banyuwangi { background: linear-gradient(180deg, #0b1d3a 0%, #164a63 60%, #0f6b73 100%); }
        .foto-xs { width: 38px; height: 38px; border-radius: var(--r-sm); font-size: 13px; }
        .foto-sm { width: 68px; height: 52px; border-radius: var(--r-sm); font-size: 17px; }
        .foto-md { width: 100%; aspect-ratio: 4 / 3; border-radius: var(--r-md); font-size: 34px; }
        .nama-foto { display: flex; align-items: center; gap: 12px; font-weight: 600; }
        .winner.ada-foto, .ringkas.ada-foto { min-height: 132px; text-shadow: 0 1px 8px rgba(15,23,42,.45);
            background: linear-gradient(100deg, rgba(20,21,24,.94) 0%, rgba(28,30,34,.82) 55%, rgba(28,30,34,.72) 100%), var(--foto) center 65% / cover; }
        .pod-foto { width: 100%; max-width: 170px; margin: 0 auto 10px; }
        .pod-foto .foto { box-shadow: 0 8px 20px rgba(15,23,42,.18); }
        .pod.p1 .pod-foto { max-width: 210px; }
        .dest-head h2 .foto { margin-right: 2px; }
        .collage { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; max-width: 470px; margin-top: 30px; padding-bottom: 18px; }
        .collage .tile { position: relative; border-radius: var(--r-lg); overflow: hidden; aspect-ratio: 4 / 3; box-shadow: none; border: 1px solid var(--line); }
        .collage .tile:nth-child(even) { transform: translateY(18px); }
        .collage .tile .foto { width: 100%; height: 100%; border-radius: 0; font-size: 42px; }
        .collage .cap { position: absolute; left: 10px; bottom: 10px; background: rgba(15,23,42,.86); color: #fff; font-size: 12px; font-weight: 700;
                        padding: 3px 11px; border-radius: 999px; }
        .form-foto { margin-bottom: 8px; }
        .foto-lama, .foto-baru { display: flex; align-items: center; gap: 12px; margin: 6px 0 10px; }
        .foto-lama .muted, .foto-baru .muted { margin: 0; font-size: 13px; }
        input[type=file] { width: 100%; padding: 12px; border: 1px dashed #c7cbf5; border-radius: 12px; background: #fafaff; font: inherit; font-size: 13px; }
        input[type=file]::file-selector-button { border: 0; background: var(--primary-soft); color: var(--primary-ink); font: inherit; font-weight: 700;
                                                 padding: 7px 14px; border-radius: 999px; margin-right: 12px; cursor: pointer; }

        /* Avatar */
        .av { display: block; border-radius: 50%; object-fit: cover; flex: none; background: #e5e7f5; }
        .av[hidden], .foto[hidden] { display: none; }
        .edit-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 560px) { .edit-form .form-grid { grid-template-columns: 1fr; } }
        .av-fallback { display: grid; place-items: center; color: #fff; font-weight: 800;
                       background: linear-gradient(135deg, hsl(var(--h) 72% 60%), hsl(calc(var(--h) + 45) 72% 44%)); }
        .av-xs { width: 28px; height: 28px; font-size: 11px; }
        .av-sm { width: 36px; height: 36px; font-size: 13px; }
        .av-md { width: 52px; height: 52px; font-size: 18px; }
        .av-xl { width: 128px; height: 128px; font-size: 42px; border: 5px solid #fff; box-shadow: 0 10px 28px rgba(15,23,42,.2); }

        /* Menu pengguna (popover) */
        .user { position: relative; }
        .user-btn { display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid var(--line); border-radius: 999px;
                    padding: 4px 12px 4px 4px; cursor: pointer; font: inherit; color: var(--ink); transition: border-color .15s, box-shadow .15s; }
        .user-btn:hover, .user-btn[aria-expanded=true] { border-color: var(--primary-2); box-shadow: 0 0 0 4px rgba(109,94,252,.12); }
        .user-btn .nm { text-align: left; font-size: 14px; font-weight: 700; line-height: 1.15; }
        .user-btn .nm small { display: block; color: var(--muted); font-weight: 500; font-size: 12px; }
        .user-btn .chev { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform .2s; }
        .user-btn[aria-expanded=true] .chev { transform: rotate(180deg); }
        .user-panel { position: absolute; right: 0; top: calc(100% + 12px); width: 300px; max-width: calc(100vw - 32px); z-index: 40; background: #fff;
                      border: 1px solid var(--line); border-radius: 20px; padding: 18px; box-shadow: 0 24px 60px rgba(15,23,42,.22);
                      transform-origin: top right; animation: menu-in .18s cubic-bezier(.22,.8,.3,1) both; }
        .user-panel[hidden] { display: none; }
        .up-head { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
        .up-head b { display: block; font-size: 16px; line-height: 1.2; }
        .up-head .em { display: block; color: var(--muted); font-size: 12px; word-break: break-all; margin-top: 2px; }
        .up-prog { background: #f7f8fd; border: 1px solid var(--line); border-radius: 14px; padding: 10px 14px; margin-bottom: 10px; font-size: 13px; }
        .up-prog .row { display: flex; justify-content: space-between; font-weight: 700; }
        .up-prog .bar { margin: 6px 0 0; height: 6px; }
        .up-item { display: flex; align-items: center; gap: 10px; width: 100%; min-height: 44px; padding: 10px 12px; border-radius: var(--r-sm); color: var(--ink); text-decoration: none;
                   font: inherit; font-size: 14px; font-weight: 600; background: none; border: 0; cursor: pointer; text-align: left; }
        .up-item:hover { background: var(--primary-soft); color: var(--primary-ink); }
        .up-item svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .up-item.keluar { color: var(--bad); } .up-item.keluar:hover { background: var(--bad-soft); color: var(--bad); }
        .up-sep { height: 1px; background: var(--line); margin: 6px 4px; }
        @keyframes menu-in { from { opacity: 0; transform: translateY(-6px) scale(.97); } to { opacity: 1; transform: none; } }

        /* Halaman profil */
        .profil-hero { background: #fff; border: 1px solid var(--line); border-radius: var(--r-lg); box-shadow: none; overflow: hidden; margin-bottom: 20px; }
        .cover { height: 150px; position: relative;
                 background: radial-gradient(circle at 18% 130%, rgba(255,255,255,.28), transparent 50%),
                             radial-gradient(circle at 88% -30%, rgba(255,255,255,.32), transparent 46%),
                             linear-gradient(120deg, #2b2d31 0%, #3b3e43 60%, #55595f 100%); }
        .hero-body { display: flex; flex-wrap: wrap; gap: 8px 24px; padding: 0 28px 26px; }
        .hero-av { margin-top: -64px; position: relative; z-index: 2; }
        .hero-info { flex: 1; min-width: 220px; padding-top: 18px; }
        .hero-info h1 { margin-bottom: 8px; }
        .hero-info .muted { margin: 8px 0 0; }
        .pills { display: flex; flex-wrap: wrap; gap: 8px; }
        .hero-aksi { padding-top: 18px; display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-start; align-self: flex-start; }
        .hero-aksi .btn.secondary { margin-left: 0; }
        .profil-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); gap: 20px; }
        .profil-grid .card { margin-bottom: 0; }
        .info { margin: 0; }
        .info-row { display: flex; align-items: center; gap: 14px; padding: 11px 0; border-bottom: 1px solid var(--line); }
        .info-row:last-child { border-bottom: 0; }
        .info dt { font-size: 12px; color: var(--muted); font-weight: 600; }
        .info dd { margin: 0; font-weight: 700; font-size: 14px; word-break: break-word; }
        .ico.sm { width: 38px; height: 38px; }
        .ico.sm svg { width: 18px; height: 18px; }
        .caps { list-style: none; margin: 14px 0 0; padding: 0; display: grid; gap: 12px; }
        .cap { display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 600; }
        .cap .c { width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; flex: none; }
        .cap .c svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
        .cap.ya .c { background: var(--ok-soft); color: var(--ok); }
        .cap.tidak { color: #52555c; } .cap.tidak .c { background: #eef0f6; color: #52555c; }
        .progres-wrap { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .ring { position: relative; width: 124px; height: 124px; flex: none; }
        .ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
        .ring circle { fill: none; stroke-width: 10; }
        .ring-bg { stroke: #e9ebf7; }
        .ring-fg { stroke: url(#ringGrad); stroke-linecap: round; stroke-dashoffset: var(--off); animation: ring 1.1s cubic-bezier(.22,.8,.3,1) .2s both; }
        .ring .angka { position: absolute; inset: 0; display: grid; place-items: center; font-weight: 800; font-size: 26px; }
        @keyframes ring { from { stroke-dashoffset: 326.73; } }
        .progres-teks { margin: 0 0 8px; }
        .ringkas-mini { display: flex; align-items: center; gap: 14px; padding: 10px 0; }
        .ringkas-mini + .ringkas-mini { border-top: 1px solid var(--line); }
        .ringkas-mini .l { display: block; color: var(--muted); font-size: 12px; font-weight: 600; text-decoration: none; }
        .ringkas-mini b { display: block; font-size: 17px; }
        a.l { color: var(--primary); }

        /* Edit profil */
        .edit-grid { display: grid; grid-template-columns: 220px 1fr; gap: 32px; align-items: start; }
        .edit-foto { text-align: center; }
        .edit-foto .av { margin: 0 auto 14px; }
        .edit-foto .pilih-foto { display: inline-block; cursor: pointer; }
        .edit-foto .check { justify-content: center; }
        .kecil { font-size: 12px; margin: 8px 0 14px; }
        input:disabled { background: #f3f4f9; color: #64748b; cursor: not-allowed; }
        @media (max-width: 760px) { .edit-grid { grid-template-columns: 1fr; gap: 20px; } .hero-av { margin-top: -56px; } }
        @media (prefers-reduced-motion: reduce) { .user-panel, .ring-fg { animation: none; } }

        /* Hasil TOPSIS saya */
        .ringkas { display: flex; align-items: center; gap: 16px; padding: 22px 26px; border-radius: var(--radius); margin-bottom: 20px; color: #fff;
                   background: linear-gradient(120deg, #2b2d31 0%, #3b3e43 60%, #55595f 100%); box-shadow: 0 14px 34px rgba(30,28,20,.22); }
        .ringkas .l { font-size: 13px; opacity: .85; font-weight: 600; }
        .ringkas strong { display: block; font-size: 26px; font-weight: 800; letter-spacing: -.01em; line-height: 1.15; }
        .ringkas .skor { margin-left: auto; text-align: right; }
        .skor-bar { display: flex; align-items: center; gap: 10px; min-width: 150px; }
        .skor-bar .ctrack { height: 8px; }
        td.heat, th.heat { text-align: center; }

        /* Pratinjau skor di form destinasi */
        .pratinjau { display: flex; flex-wrap: wrap; gap: 10px 26px; align-items: center; background: linear-gradient(120deg, #f5f6ff, #faf5ff);
                     border: 1px dashed #c7cbf5; border-radius: 14px; padding: 12px 18px; margin: 6px 0 16px; font-size: 14px; }
        .pratinjau .l { color: var(--muted); font-size: 12px; font-weight: 600; display: block; }
        .pratinjau b { font-size: 18px; }

        @media (max-width: 640px) {
            .podium { gap: 8px; }
            .pod-name { font-size: 13px; } .pod.p1 .pod-name { font-size: 15px; }
            .pod.p1 .pod-blok { height: 120px; } .pod.p2 .pod-blok { height: 90px; } .pod.p3 .pod-blok { height: 66px; }
            .ringkas { flex-wrap: wrap; } .ringkas .skor { margin-left: 0; text-align: left; }
            .toasts { top: 64px; right: 16px; }
        }
        @media (prefers-reduced-motion: reduce) { .pod-blok, .toast, .btn.memuat::before { animation: none; } }

        /* Dialog konfirmasi */
        dialog.dlg { border: 0; border-radius: 22px; padding: 28px; width: calc(100% - 32px); max-width: 420px; color: var(--ink);
                     box-shadow: 0 30px 70px rgba(15,23,42,.35); animation: dlg-in .16s ease-out; }
        dialog.dlg::backdrop { background: rgba(15,23,42,.5); backdrop-filter: blur(3px); }
        .dlg-ico { width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center; margin-bottom: 14px;
                   background: var(--primary-soft); color: var(--primary); }
        .dlg-ico svg { width: 26px; height: 26px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        dialog.dlg.bahaya .dlg-ico { background: var(--bad-soft); color: var(--bad); }
        .dlg h3 { margin: 0 0 6px; font-size: 20px; font-weight: 800; letter-spacing: -.01em; }
        .dlg p { margin: 0 0 22px; color: var(--muted); font-size: 14px; }
        .dlg-aksi { display: flex; justify-content: flex-end; gap: 10px; margin: 0; }
        .dlg-aksi .btn.secondary { margin-left: 0; }
        @keyframes dlg-in { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: none; } }

        @media (max-width: 860px) {
            .auth { grid-template-columns: 1fr; min-height: 0; gap: 24px; }
            .auth-hero h1, .auth-hero h2 { font-size: 34px; }
        }
        @media (max-width: 640px) {
            .stat { border-right: 0; border-bottom: 1px solid var(--line); }
            .stat:last-child { border-bottom: 0; }
            .clabel { width: 90px; font-size: 13px; }
            h1 { font-size: 25px; }
            .chip .nm { display: none; }
            .nav-inner { position: relative; gap: 10px; }
            .nav-toggle { display: inline-flex; margin-left: auto; }
            .user { margin-left: 0; }
            .links { display: none; position: absolute; left: 16px; right: 16px; top: calc(100% + 6px); flex-direction: column; gap: 4px;
                     background: #fff; border: 1px solid var(--line); border-radius: var(--r-md); padding: 8px; box-shadow: var(--shadow); z-index: 30; }
            .links.buka { display: flex; }
            .links a { width: 100%; }
        }
        @media (max-width: 520px) {
            .dash-band { grid-template-columns: 1fr; }
            .wrap { margin: 18px auto 28px; padding: 0 14px; }
            .card { padding: 16px; margin-bottom: 14px; }
            .winner, .ringkas { padding: 18px; font-size: 16px; }
            .winner strong, .ringkas strong { font-size: 21px; }
        }

        /* Halaman publik (gaya acuan: krem, foto membulat, tombol pil) */
        .links a { border-radius: var(--r-sm); }
        .wrap-penuh { padding-bottom: 0; }
        body:has(.wrap-penuh) { background: #fdf9ee; }
        .btn.small { min-height: 44px; padding: 10px 16px; font-size: 13px; }
        .pb-kontainer { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

        .pb-nav { position: sticky; top: 0; z-index: 30; background: rgba(253,249,238,.88); backdrop-filter: blur(10px); view-transition-name: nav; }
        .pb-nav-in { max-width: 1120px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; gap: 28px; }
        .pb-brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 17px; letter-spacing: -.01em; color: #2b2d31; text-decoration: none; }
        .pb-links { display: flex; gap: 26px; margin: 0 auto; }
        .pb-links a { min-height: 44px; display: inline-flex; align-items: center; color: #2b2d31; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 4px 0; border-bottom: 2px solid transparent; transition: border-color .15s; }
        .pb-links a:hover { border-color: var(--kuning); }
        .pb-masuk { min-height: 44px; display: inline-flex; align-items: center; background: #2b2d31; color: #fff; text-decoration: none; font-weight: 700; font-size: 13.5px; padding: 10px 20px; border-radius: 999px; transition: transform .15s, background-color .15s; white-space: nowrap; }
        .pb-masuk:hover { background: #000; transform: translateY(-1px); }
        .pb-burger { display: none; position: relative; }
        .pb-burger summary { list-style: none; min-width: 44px; height: 44px; padding: 0 14px; border-radius: 999px; border: 1.5px solid #2b2d31;
                            display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 700; color: #2b2d31; cursor: pointer; }
        .pb-burger summary::-webkit-details-marker { display: none; }
        .pb-burger svg { width: 18px; height: 18px; stroke: #2b2d31; fill: none; stroke-width: 2; stroke-linecap: round; }
        .pb-drop { position: absolute; right: 0; top: 50px; min-width: 200px; background: #fff; border: 1px solid var(--line); border-radius: var(--r-md); box-shadow: var(--shadow); padding: 8px; display: grid; }
        .pb-drop a { min-height: 44px; display: flex; align-items: center; padding: 11px 14px; border-radius: var(--r-sm); color: #2b2d31; text-decoration: none; font-weight: 600; font-size: 14px; }
        .pb-drop a:hover { background: #fff5bd; }

        .pb-btn { min-height: 44px; display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; border-radius: 999px; font-weight: 700; font-size: 14.5px; text-decoration: none;
                  border: 1.5px solid transparent; transition: transform .15s, background-color .15s, box-shadow .15s; cursor: pointer; }
        .pb-btn:hover { transform: translateY(-2px); }
        .pb-btn.gelap { background: #2b2d31; color: #fff; } .pb-btn.gelap:hover { background: #000; }
        .pb-btn.kuning { background: var(--kuning); color: #2b2d31; box-shadow: 0 8px 20px rgba(242,183,5,.35); }
        .pb-btn.garis { border-color: #2b2d31; color: #2b2d31; } .pb-btn.garis:hover { background: #2b2d31; color: #fff; }
        .pb-btn.garis-terang { border-color: rgba(255,255,255,.8); color: #fff; } .pb-btn.garis-terang:hover { background: #fff; color: #2b2d31; }
        .pb-btn.kecil { min-height: 44px; padding: 10px 18px; font-size: 13px; }

        .pb-hero { position: relative; overflow: hidden; padding: 38px 0 24px; }
        .pb-hero::before { content: ''; position: absolute; right: -140px; top: -120px; width: 520px; height: 520px; border-radius: 50%; border: 56px solid rgba(255,214,10,.16); pointer-events: none; }
        .pb-hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1.05fr; gap: 48px; align-items: center; }
        .pb-kicker { display: block; color: #855e00; font-weight: 800; font-size: 12.5px; letter-spacing: .04em; margin-bottom: 12px; }
        .pb-hero h1 { font-size: clamp(36px, 5.2vw, 58px); line-height: 1.06; letter-spacing: -.025em; margin: 0 0 18px; color: #2b2d31; }
        .pb-hero mark, .pb-metode mark { background: none; color: inherit; padding: 0; text-decoration: underline wavy var(--kuning-tua); text-decoration-thickness: 3px; text-underline-offset: 8px; text-decoration-skip-ink: none; }
        .pb-hero-teks > p { font-size: 17px; color: #4c4f55; max-width: 480px; margin: 0 0 26px; }
        .pb-aksi { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 26px; }
        .pb-fakta { display: flex; flex-wrap: wrap; gap: 8px 22px; font-size: 13px; color: #52555c; }
        .pb-fakta b { color: #2b2d31; font-size: 15px; margin-right: 3px; }

        .pb-kolase { position: relative; display: grid; grid-template-columns: 1.1fr .9fr; grid-template-rows: 1fr 1fr; gap: 14px; aspect-ratio: 1.1 / 1; }
        .pb-kolase > div { position: relative; overflow: hidden; border-radius: var(--r-lg); background: #3b3e43; box-shadow: 0 16px 36px rgba(40,36,20,.18); }
        .pb-kolase .k1 { grid-row: 1 / span 2; }
        .pb-kolase .foto { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; border-radius: 0; font-size: 56px; }
        .pb-garis { position: absolute; left: -176px; bottom: -34px; width: 190px; pointer-events: none; z-index: 3; }
        .pb-badge { position: absolute; left: 14px; right: 14px; bottom: 14px; z-index: 2; display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,.95); border-radius: var(--r-md); padding: 10px 12px; }
        .pb-badge .ik { width: 34px; height: 34px; flex: none; border-radius: 50%; background: var(--kuning); display: grid; place-items: center; }
        .pb-badge svg { width: 18px; height: 18px; stroke: #2b2d31; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .pb-badge b { display: block; font-size: 14px; line-height: 1.2; }
        .pb-badge small { color: #52555c; font-size: 11.5px; }

        .pb-seksi { padding: 56px 0 4px; }
        .pb-judul { display: flex; align-items: baseline; flex-wrap: wrap; gap: 8px 18px; margin-bottom: 24px; }
        .pb-judul h2, .pb-metode h2 { margin: 0; font-size: clamp(26px, 3.4vw, 34px); letter-spacing: -.02em; color: #2b2d31; }
        .pb-sub { color: #52555c; font-size: 14px; }
        .pb-judul .pb-btn { margin-left: auto; align-self: center; }
        .pb-catatan { margin: 16px 0 0; font-size: 12.5px; color: #52555c; }

        .pb-tab { display: flex; flex-wrap: wrap; gap: 8px; margin: -6px 0 20px; }
        .pb-tab button { min-height: 44px; font: inherit; font-size: 13px; font-weight: 700; color: #4c4f55; background: transparent; border: 1.5px solid #d9d2b6; border-radius: 999px; padding: 10px 18px; cursor: pointer; transition: background-color .15s, border-color .15s, color .15s; }
        .pb-tab button:hover { border-color: #2b2d31; }
        .pb-tab button.aktif { background: #2b2d31; border-color: #2b2d31; color: #fff; }
        .pb-kartu { order: 0; }
        .pb-baris { display: grid; grid-auto-flow: column; grid-auto-columns: minmax(190px, 1fr); gap: 18px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 8px; scrollbar-width: thin; }
        .pb-kartu { scroll-snap-align: start; min-width: 0; }
        .pb-kartu .gbr { position: relative; aspect-ratio: 3 / 4; border-radius: var(--r-lg); overflow: hidden; background: #3b3e43; }
        .pb-kartu .foto { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; border-radius: 0; font-size: 46px; transition: transform .5s cubic-bezier(.22,.8,.3,1); }
        .pb-kartu:hover .foto { transform: scale(1.05); }
        .pb-kartu h3 { margin: 12px 0 2px; font-size: 16px; }
        .pb-kartu .kecil { color: #52555c; font-size: 12.5px; }
        .pb-kartu .meta { margin-top: 4px; font-size: 12.5px; font-weight: 700; color: #7a5f00; }
        .pill-no { position: absolute; z-index: 2; top: 12px; left: 12px; background: #fff; color: #2b2d31; font-weight: 800; font-size: 12px; padding: 5px 12px; border-radius: 999px; }
        .pill-no.utama { background: var(--kuning); }

        .pb-cerita { display: grid; grid-template-columns: 1.25fr 1fr; gap: 32px; align-items: start; }
        .pb-cerita .lbl { display: block; margin: 14px 0 4px; color: #855e00; font-size: 12px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .pb-cerita h3 { margin: 0 0 6px; font-size: 20px; line-height: 1.25; }
        .pb-cerita p { margin: 0; color: #52555c; font-size: 14px; }
        .pb-cerita .besar .gbr { position: relative; aspect-ratio: 16 / 10; border-radius: var(--r-lg); overflow: hidden; background: #3b3e43; }
        .pb-cerita .besar h3 { font-size: 26px; }
        .pb-cerita .foto { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; border-radius: 0; font-size: 48px; }
        .pb-cerita .samping { display: grid; gap: 22px; }
        .kecil-kartu { display: grid; grid-template-columns: 132px 1fr; gap: 18px; align-items: center; padding-bottom: 22px; border-bottom: 1px solid var(--line); }
        .kecil-kartu:last-child { border-bottom: 0; }
        .kecil-kartu .lbl { margin-top: 0; }
        .kecil-kartu .thumb { position: relative; aspect-ratio: 1; border-radius: var(--r-md); overflow: hidden; background: #3b3e43; }
        .kecil-kartu .thumb .foto { font-size: 30px; }

        .pb-sorot { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .pb-sorot .item { display: flex; align-items: center; gap: 16px; background: #fff; border: 1px solid var(--line); border-radius: var(--r-md); padding: 14px; box-shadow: none; transition: transform .2s, box-shadow .2s; }
        .pb-sorot .item:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .pb-sorot .thumb { position: relative; width: 104px; aspect-ratio: 1; flex: none; border-radius: var(--r-sm); overflow: hidden; background: #3b3e43; }
        .pb-sorot .thumb .foto { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; border-radius: 0; }
        .pb-sorot .lbl { display: inline-flex; align-items: center; gap: 6px; color: #855e00; font-size: 11.5px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .pb-sorot .lbl svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .pb-sorot h3 { margin: 4px 0 2px; font-size: 19px; line-height: 1.2; }
        .pb-sorot p { margin: 0; color: #52555c; font-size: 13px; }
        .pb-cta:not([style]) { background: radial-gradient(520px 260px at 88% 0, rgba(255,214,10,.38), transparent 70%), radial-gradient(420px 240px at 0 100%, rgba(255,214,10,.16), transparent 70%), #2b2d31; }
        .pb-cta:not([style])::before { display: none; }
        .pb-panel { background: #fff; border: 1px solid var(--line); border-radius: var(--r-md); box-shadow: var(--shadow); padding: 24px; }
        .krit-tabel .nilai-sel { min-width: 130px; }
        .mini { display: flex; align-items: center; gap: 8px; }
        .mini .ctrack { flex: 1; height: 8px; min-width: 56px; }
        .mini .cval { font-size: 12.5px; font-weight: 700; width: 28px; text-align: right; }
        .bobot-chip { display: block; font-size: 11px; color: var(--muted); font-weight: 600; text-transform: none; letter-spacing: 0; }

        .pb-metode { display: grid; grid-template-columns: 1.1fr .9fr; gap: 44px; align-items: center; background: #fff; border: 1px solid var(--line); border-radius: var(--r-lg); box-shadow: var(--shadow); padding: 44px; }
        .pb-metode p { color: #52555c; margin: 12px 0 20px; }
        .pb-langkah { list-style: none; margin: 0; padding: 0; border-top: 1px solid var(--line); }
        .pb-langkah li { display: grid; grid-template-columns: 112px 1fr; gap: 12px 18px; align-items: baseline; padding: 14px 0; border-bottom: 1px solid var(--line); font-size: 14.5px; }
        .pb-langkah .tahap { font-size: 12px; font-weight: 800; color: #855e00; text-transform: uppercase; letter-spacing: .04em; }
        .pb-langkah .isi { font-weight: 600; color: var(--ink); }
        @media (max-width: 520px) { .pb-langkah li { grid-template-columns: 1fr; gap: 4px; } }
        .pb-foto-bobot { position: relative; aspect-ratio: 4 / 5; border-radius: var(--r-lg); background: #3b3e43 var(--foto, none) center / cover; overflow: hidden; }
        .pb-foto-bobot .latar, .pb-foto-bobot .latar .foto { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; border-radius: 0; }
        .pb-foto-bobot::before { z-index: 1; content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(20,21,24,0) 35%, rgba(20,21,24,.55) 100%); }
        .pb-foto-bobot .kartu { z-index: 2; position: absolute; left: 14px; right: 14px; bottom: 14px; background: rgba(255,255,255,.96); border-radius: var(--r-md); padding: 14px 16px; font-size: 13px; }
        .pb-foto-bobot .baris { display: flex; justify-content: space-between; gap: 10px; padding: 4px 0; border-bottom: 1px dashed #e6dfc3; }
        .pb-foto-bobot .baris:last-child { border-bottom: 0; }
        .pb-foto-bobot strong { display: block; margin-bottom: 4px; }

        .pb-dm { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .pb-dm .item { display: flex; align-items: center; gap: 14px; background: #fff; border: 1px solid var(--line); border-radius: var(--r-md); padding: 16px 18px; box-shadow: none; }
        .pb-dm .ini { width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center; color: #fff; font-weight: 800; font-size: 15px;
                      background: linear-gradient(135deg, hsl(var(--h) 60% 52%), hsl(calc(var(--h) + 40) 60% 38%)); flex: none; }
        .pb-dm b { display: block; font-size: 15px; line-height: 1.25; }
        .pb-dm small { color: var(--muted); font-weight: 600; }

        .pb-cta { position: relative; overflow: hidden; border-radius: var(--r-lg); min-height: 280px; display: grid; place-items: center; text-align: center; color: #fff; padding: 52px 24px; background: #2b2d31 var(--foto, none) center / cover; }
        .pb-cta::before { content: ''; position: absolute; inset: 0; background: rgba(20,21,24,.7); }
        .pb-cta > div { position: relative; max-width: 560px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .pb-cta h2 { flex: 1 1 100%; margin: 0; font-size: clamp(26px, 3.6vw, 36px); letter-spacing: -.02em; color: #fff; }
        .pb-cta p { flex: 1 1 100%; margin: 0 0 8px; opacity: .9; }

        .foot-gelap { margin-top: 64px; background: #2b2d31; color: #e7e5da; }
        .foot-isi { max-width: 1120px; margin: 0 auto; padding: 44px 20px 18px; display: grid; grid-template-columns: 1.4fr 1fr 1.1fr; gap: 28px; }
        .foot-isi h4 { margin: 0 0 10px; color: #fff; font-size: 14px; }
        .foot-isi a, .foot-isi p, .foot-isi li { color: #cfcdc0; font-size: 13px; text-decoration: none; margin: 0 0 6px; }
        .foot-isi ul { list-style: none; padding: 0; margin: 0; }
        .foot-isi a:hover { color: var(--kuning); }
        .foot-isi .merek { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 20px; color: #fff; margin-bottom: 10px; }
        .foot-bawah { max-width: 1120px; margin: 0 auto; padding: 14px 20px 22px; border-top: 1px solid rgba(255,255,255,.12); font-size: 12px; color: #aeac9f; }

        .pb-seksi.reveal-init { opacity: 0; transform: translateY(20px); transition: opacity .55s cubic-bezier(.22,.8,.3,1), transform .55s cubic-bezier(.22,.8,.3,1); }
        .pb-seksi.reveal-init.is-inview { opacity: 1; transform: none; }
        .pb-seksi.reveal-init .pb-kartu,
        .pb-seksi.reveal-init .pb-sorot .item,
        .pb-seksi.reveal-init .pb-dm .item,
        .pb-seksi.reveal-init .pb-langkah li { opacity: 0; transform: translateY(16px); transition: opacity .45s cubic-bezier(.22,.8,.3,1), transform .45s cubic-bezier(.22,.8,.3,1), box-shadow .2s ease; }
        .pb-seksi.reveal-init.is-inview .pb-kartu,
        .pb-seksi.reveal-init.is-inview .pb-sorot .item,
        .pb-seksi.reveal-init.is-inview .pb-dm .item,
        .pb-seksi.reveal-init.is-inview .pb-langkah li { opacity: 1; transform: none; }
        .pb-seksi.reveal-init.is-inview :is(.pb-kartu, .pb-sorot .item, .pb-dm .item, .pb-langkah li):nth-child(2) { transition-delay: .06s; }
        .pb-seksi.reveal-init.is-inview :is(.pb-kartu, .pb-sorot .item, .pb-dm .item, .pb-langkah li):nth-child(3) { transition-delay: .12s; }
        .pb-seksi.reveal-init.is-inview :is(.pb-kartu, .pb-sorot .item, .pb-dm .item, .pb-langkah li):nth-child(4) { transition-delay: .18s; }
        .pb-seksi.reveal-init.is-inview :is(.pb-kartu, .pb-sorot .item, .pb-dm .item, .pb-langkah li):nth-child(n+5) { transition-delay: .22s; }

        /* Animasi interaktif tambahan */
        .btn:active:not([disabled]), .pb-btn:active, .btn-link:active, .pb-tab button:active { transform: translateY(0) scale(.97); }
        .pb-links a.aktif { border-color: var(--kuning); color: #000; }
        .pb-kolase > div { transition: transform .35s cubic-bezier(.22,.8,.3,1), box-shadow .3s ease; will-change: transform; }
        .pb-kolase > div:hover { box-shadow: 0 22px 44px rgba(40,36,20,.24); }
        .pb-garis path { stroke-dasharray: 240; stroke-dashoffset: 240; animation: garis-gambar 1.1s cubic-bezier(.22,.8,.3,1) .35s forwards; }
        @keyframes garis-gambar { to { stroke-dashoffset: 0; } }
        .pb-cerita .besar .gbr .foto, .kecil-kartu .thumb .foto, .pb-sorot .thumb .foto { transition: transform .45s cubic-bezier(.22,.8,.3,1); }
        .pb-cerita .besar:hover .gbr .foto, .kecil-kartu:hover .thumb .foto, .pb-sorot .item:hover .thumb .foto { transform: scale(1.06); }
        .pb-dm .item { transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .pb-dm .item:hover { transform: translateY(-3px); border-color: var(--kuning-tua); box-shadow: 0 12px 26px rgba(40,36,20,.1); }

        .stats .stat { transition: background-color .18s ease, transform .18s ease; }
        .stats .stat:hover { background: #fffdf5; }
        .stats .stat:hover .ico { transform: scale(1.08); }
        .stats .stat .ico { transition: transform .2s cubic-bezier(.22,.8,.3,1); }
        .gauge-row .card:hover, .grid .card:hover, .profil-grid .card:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(40,36,20,.1); }
        .dash-stat { transition: transform .2s ease, background-color .2s ease; }
        .dash-stat:hover { transform: translateY(-2px); background: rgba(255,255,255,.12); }

        .collage .tile { transition: transform .3s cubic-bezier(.22,.8,.3,1), box-shadow .3s ease; }
        .collage .tile .foto { transition: transform .45s cubic-bezier(.22,.8,.3,1); }
        .collage .tile:hover { transform: translateY(-4px) scale(1.02); box-shadow: 0 16px 32px rgba(40,36,20,.18); z-index: 2; }
        .collage .tile:nth-child(even):hover { transform: translateY(14px) scale(1.02); }
        .collage .tile:hover .foto { transform: scale(1.06); }

        .winner { position: relative; overflow: hidden; }
        .winner::after { content: ''; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.18) 50%, transparent 70%);
                         transform: translateX(-100%); animation: kilau 2.8s ease-in-out .5s 2; pointer-events: none; }
        @keyframes kilau { 100% { transform: translateX(100%); } }
        .confetti-cv { position: fixed; inset: 0; pointer-events: none; z-index: 80; }
        .pod { transition: transform .22s cubic-bezier(.22,.8,.3,1); }
        .pod:hover { transform: translateY(-4px); }

        /* Grafik interaktif */
        .dn circle.seg { cursor: pointer; transition: stroke-width .18s ease, opacity .18s ease; outline: none; }
        .dn.ada-sorot circle.seg:not(.aktif) { opacity: .35; }
        .dn circle.seg.aktif { stroke-width: 6.8; }
        .dn-leg li { padding: 0; list-style: none; }
        .dn-leg-btn { display: flex; justify-content: space-between; align-items: center; gap: 8px; width: 100%; min-height: 44px; padding: 6px 8px; border: 0; border-radius: var(--r-sm);
                      background: transparent; font: inherit; font-size: 12.5px; color: inherit; cursor: pointer; text-align: left; transition: background-color .15s ease, transform .15s ease; }
        .dn-leg-btn span { display: flex; align-items: center; white-space: nowrap; }
        .dn-leg-btn:hover, .dn-leg li.aktif .dn-leg-btn { background: rgba(255,214,10,.32); transform: translateX(2px); }
        .vb-bar { border: 0; padding: 0; font: inherit; color: inherit; cursor: pointer; transition: filter .15s ease, opacity .15s ease, transform .15s ease; }
        .vb:has(.vb-bar:hover) .vb-bar:not(:hover) { opacity: .45; }
        .vb-bar:hover, .vb-bar:focus-visible { filter: brightness(1.06); transform: scaleX(1.08); }
        .chart-tip { position: fixed; z-index: 70; pointer-events: none; background: #2b2d31; color: #fff; padding: 7px 11px; border-radius: var(--r-sm);
                     font-size: 12px; line-height: 1.35; box-shadow: 0 10px 24px rgba(15,23,42,.28); opacity: 0; transform: translate(-50%, calc(-100% - 10px)) scale(.95);
                     transition: opacity .12s ease, transform .12s ease; white-space: nowrap; }
        .chart-tip.tampil { opacity: 1; transform: translate(-50%, calc(-100% - 12px)) scale(1); }
        .chart-tip b { color: var(--kuning); display: block; font-size: 12.5px; }
        .dial circle.isi { transition: stroke-dasharray .9s cubic-bezier(.22,.8,.3,1); }

        /* Form penilaian interaktif */
        .radio span { transition: transform .18s cubic-bezier(.22,.8,.3,1), border-color .15s ease, background-color .15s ease, box-shadow .15s ease; }
        .radio:hover span { transform: translateY(-1px); }
        .radio input:checked + span { animation: rate-pop .28s cubic-bezier(.22,.8,.3,1); }
        @keyframes rate-pop { 0% { transform: scale(.86); } 60% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .rate.baru-isi { background: #fffdf2; }
        .card.lengkap { border-color: #a7f3d0; }
        .dest-done { display: none; align-items: center; gap: 4px; background: var(--ok-soft); color: #065f46; font-size: 11.5px; font-weight: 800; padding: 3px 10px; border-radius: 999px; }
        .card.lengkap .dest-done { display: inline-flex; animation: rate-pop .28s cubic-bezier(.22,.8,.3,1); }
        .sticky-progress.prog-selesai { border-color: var(--ok); box-shadow: 0 8px 24px rgba(5,150,105,.16); }

        @media (prefers-reduced-motion: reduce) {
            .pb-seksi, .pb-seksi.reveal-init, .pb-seksi.reveal-init :is(.pb-kartu, .pb-sorot .item, .pb-dm .item, .pb-langkah li) { opacity: 1 !important; transform: none !important; animation: none !important; }
            .pb-kartu .foto, .radio input:checked + span, .card.lengkap .dest-done { animation: none !important; transition: none !important; }
        }

        .kembali { display: flex; width: fit-content; align-items: center; gap: 8px; margin-bottom: 18px; color: var(--muted); font-size: 14px; font-weight: 700; text-decoration: none;
                   padding: 8px 14px 8px 10px; border-radius: 8px; transition: background-color .15s, color .15s; }
        .kembali svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
        .kembali:hover { background: var(--primary-soft); color: var(--ink); }
        .kembali-bawah { margin: 16px 0 0; text-align: center; font-size: 13px; color: var(--muted); }
        .kembali-bawah a { color: var(--ink); font-weight: 700; }
        @media (max-width: 900px) {
            .pb-links { display: none; }
            .pb-nav-in { gap: 12px; } .pb-masuk { margin-left: auto; }
            .pb-burger { display: block; }
            .pb-hero-grid { grid-template-columns: 1fr; gap: 30px; }
            .pb-kolase { aspect-ratio: 1.25 / 1; }
            .pb-cerita, .pb-metode { grid-template-columns: 1fr; }
            .pb-metode { padding: 28px 22px; gap: 28px; } .pb-foto-bobot { aspect-ratio: 16 / 11; }
            .foot-isi { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 1000px) { .pb-sorot { grid-template-columns: 1fr; } .pb-garis, .pb-hero::after { display: none; } }
        @media (max-width: 700px) { .pb-baris { grid-auto-columns: 74%; } .pb-tab { flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; } .pb-tab button { flex: none; } }
        @media (max-width: 520px) {
            .pb-kontainer { padding: 0 14px; }
            .pb-hero { padding-top: 22px; }
            .pb-kolase { gap: 10px; } .pb-kolase > div { border-radius: 18px; }
            .pb-aksi .pb-btn { flex: 1 1 auto; justify-content: center; }
            .kecil-kartu { grid-template-columns: 96px 1fr; gap: 14px; }
            .pb-seksi { padding-top: 40px; } .pb-judul .pb-btn { margin-left: 0; }
            .pb-metode { padding: 20px 16px; gap: 20px; }
            .pb-cta { border-radius: 24px; padding: 36px 16px; }
            .foot-isi { grid-template-columns: 1fr; }
            .pb-panel { padding: 16px; } .pb-panel .kol-bar { display: none; }
            .pb-badge { left: 8px; right: 8px; bottom: 8px; padding: 8px 10px; gap: 8px; } .pb-badge .ik { width: 28px; height: 28px; } .pb-badge b { font-size: 12.5px; } .pb-badge small { font-size: 10.5px; }
            .pb-brand { font-size: 15px; } .pb-masuk { padding: 9px 14px; font-size: 12.5px; }
        }
    </style>
</head>
<body>
@auth
    @php
        $navKetua = app(\App\Services\KonsensusService::class)->adalahKetua(auth()->user());
        $nm = auth()->user()->name;
        $navTarget = \App\Models\Alternatif::count() * \App\Models\Kriteria::where('sumber', 'dm')->count();
        $navTerisi = \App\Models\Penilaian::where('user_id', auth()->id())->count();
        $navPersen = $navTarget > 0 ? min(100, (int) round($navTerisi / $navTarget * 100)) : 0;
    @endphp
    <header class="nav">
        <div class="nav-inner">
            <a class="brand" href="{{ route('dashboard') }}">
                <svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true">
                    <defs><linearGradient id="lg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe14d"/><stop offset="1" stop-color="#f2b705"/></linearGradient></defs>
                    <rect width="32" height="32" rx="9" fill="url(#lg)"/>
                    <path d="M16 5.5c-4.3 0-7.8 3.4-7.8 7.7 0 5.6 7.8 13.3 7.8 13.3s7.8-7.7 7.8-13.3c0-4.3-3.5-7.7-7.8-7.7zm0 10.5a2.8 2.8 0 1 1 0-5.6 2.8 2.8 0 0 1 0 5.6z" fill="#2a2c30"/>
                </svg>
                GDSS Wisata
            </a>
            <nav class="links" id="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>
                <a href="{{ route('penilaian.edit') }}" class="{{ request()->routeIs('penilaian.*') ? 'aktif' : '' }}">Penilaian</a>
                <a href="{{ route('hasil.akhir') }}" class="{{ request()->routeIs('hasil.akhir') ? 'aktif' : '' }}">Hasil Akhir</a>
                <a href="{{ route('publik') }}" class="{{ request()->routeIs('publik') ? 'aktif' : '' }}">Halaman publik</a>
                @if ($navKetua)
                    <a href="{{ route('destinasi.index') }}" class="{{ request()->routeIs('destinasi.*') ? 'aktif' : '' }}">Kelola destinasi</a>
                @endif
            </nav>
            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="nav-links">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <span>Menu</span>
            </button>
            <div class="user" id="menu-user">
                <button type="button" class="user-btn" id="user-btn" aria-haspopup="true" aria-expanded="false" aria-controls="user-panel">
                    @include('partials.avatar', ['u' => auth()->user(), 'kelas' => 'av-sm'])
                    <span class="nm">{{ $nm }}<small>{{ ucfirst(auth()->user()->role) }}</small></span>
                    <svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="user-panel" id="user-panel" hidden>
                    <div class="up-head">
                        @include('partials.avatar', ['u' => auth()->user(), 'kelas' => 'av-md'])
                        <div>
                            <b>{{ $nm }}</b>
                            <span class="badge ok">{{ ucfirst(auth()->user()->role) }}</span>
                            <span class="em">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                    <div class="up-prog">
                        <div class="row"><span>Penilaian</span><span>{{ $navPersen }}%</span></div>
                        <div class="bar"><div style="width: {{ $navPersen }}%"></div></div>
                    </div>
                    <a class="up-item" href="{{ route('profil.show') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Lihat profil
                    </a>
                    <a class="up-item" href="{{ route('akun.password.edit') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        Ubah password
                    </a>
                    <div class="up-sep"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="up-item keluar">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>
@endauth
@guest
    @hasSection('publik')
    @php
        $pbLinks = [['#destinasi', 'Destinasi']];
        if (isset($hasil) && $hasil->isNotEmpty()) { $pbLinks[] = ['#ranking', 'Hasil']; }
        $pbLinks[] = ['#metode', 'Cara memutuskan'];
        $pbLinks[] = ['#dm', 'Decision maker'];
    @endphp
    <header class="pb-nav">
        <div class="pb-nav-in">
            <a class="pb-brand" href="{{ route('publik') }}">
                <svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true">
                    <defs><linearGradient id="lg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe14d"/><stop offset="1" stop-color="#f2b705"/></linearGradient></defs>
                    <rect width="32" height="32" rx="9" fill="url(#lg)"/>
                    <path d="M16 5.5c-4.3 0-7.8 3.4-7.8 7.7 0 5.6 7.8 13.3 7.8 13.3s7.8-7.7 7.8-13.3c0-4.3-3.5-7.7-7.8-7.7zm0 10.5a2.8 2.8 0 1 1 0-5.6 2.8 2.8 0 0 1 0 5.6z" fill="#2a2c30"/>
                </svg>
                GDSS Wisata
            </a>
            <nav class="pb-links" aria-label="Menu halaman">
                @foreach ($pbLinks as [$href, $label])<a href="{{ $href }}">{{ $label }}</a>@endforeach
            </nav>
            <a class="pb-masuk" href="{{ route('login') }}">Masuk sebagai DM</a>
            <details class="pb-burger">
                <summary aria-label="Buka menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg><span>Menu</span></summary>
                <div class="pb-drop">
                    @foreach ($pbLinks as [$href, $label])<a href="{{ $href }}">{{ $label }}</a>@endforeach
                </div>
            </details>
        </div>
    </header>
    @endif
@endguest
<div class="toasts" id="toasts" aria-live="polite">
    @if (session('sukses'))
        <div class="toast ok" role="status">
            <span class="t-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg></span>
            <div class="t-body"><div class="t-title">Berhasil</div><span class="t-msg">{{ session('sukses') }}</span></div>
            <button type="button" class="t-x" aria-label="Tutup">&times;</button>
            <span class="t-timer"></span>
        </div>
    @endif
    @if (session('peringatan'))
        <div class="toast err" role="alert">
            <span class="t-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16.5h.01"/></svg></span>
            <div class="t-body"><div class="t-title">Perhatian</div><span class="t-msg">{{ session('peringatan') }}</span></div>
            <button type="button" class="t-x" aria-label="Tutup">&times;</button>
            <span class="t-timer"></span>
        </div>
    @endif
</div>
@hasSection('publik')
<main class="wrap-penuh">
    @yield('content')
</main>
@yield('footer')
@else
<main class="wrap">
    @yield('content')
</main>
<footer class="foot">GDSS Wisata - Project Akhir Praktikum Sistem Informasi</footer>
@endif
<script>
(function () {
    var SVG_OK = '<svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>';
    var SVG_ERR = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16.5h.01"/></svg>';
    var MATA = '<svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    var MATA_CORET = '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a18.5 18.5 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>';
    var wadah = document.getElementById('toasts');

    /* Toast */
    function tutup(t) {
        if (!t || t.classList.contains('keluar')) { return; }
        t.classList.add('keluar');
        setTimeout(function () { if (t.parentNode) { t.parentNode.removeChild(t); } }, 260);
    }
    function pasang(t) {
        var x = t.querySelector('.t-x');
        if (x) { x.addEventListener('click', function () { tutup(t); }); }
        setTimeout(function () { tutup(t); }, 5000);
    }
    if (wadah) { Array.prototype.forEach.call(wadah.querySelectorAll('.toast'), pasang); }
    window.tampilToast = function (pesan, jenis) {
        if (!wadah) { return; }
        var t = document.createElement('div');
        t.className = 'toast ' + (jenis === 'err' ? 'err' : 'ok');
        t.setAttribute('role', jenis === 'err' ? 'alert' : 'status');
        t.innerHTML = '<span class="t-ico">' + (jenis === 'err' ? SVG_ERR : SVG_OK) + '</span>' +
            '<div class="t-body"><div class="t-title"></div><span class="t-msg"></span></div>' +
            '<button type="button" class="t-x" aria-label="Tutup">&times;</button><span class="t-timer"></span>';
        t.querySelector('.t-title').textContent = jenis === 'err' ? 'Perhatian' : 'Berhasil';
        t.querySelector('.t-msg').textContent = pesan;
        wadah.appendChild(t);
        pasang(t);
    };

    /* Tombol "Menyimpan..." setelah form dikirim */
    window.mulaiMemuat = function (form) {
        var b = form.querySelector('button[data-loading]');
        if (!b || b.disabled) { return; }
        b.setAttribute('data-asli', b.textContent);
        b.textContent = b.getAttribute('data-loading');
        b.classList.add('memuat');
        setTimeout(function () { b.disabled = true; }, 0);
    };
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) { return; }
        window.mulaiMemuat(e.target);
    });
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) { return; }
        Array.prototype.forEach.call(document.querySelectorAll('button.memuat'), function (b) {
            b.textContent = b.getAttribute('data-asli') || b.textContent;
            b.classList.remove('memuat');
            b.disabled = false;
        });
    });

    /* Menu pengguna */
    var tombolUser = document.getElementById('user-btn');
    var panelUser = document.getElementById('user-panel');
    if (tombolUser && panelUser) {
        var bukaMenu = function (buka) {
            panelUser.hidden = !buka;
            tombolUser.setAttribute('aria-expanded', String(buka));
        };
        tombolUser.addEventListener('click', function (e) { e.stopPropagation(); bukaMenu(panelUser.hidden); });
        document.addEventListener('click', function (e) {
            if (!panelUser.hidden && !panelUser.contains(e.target)) { bukaMenu(false); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panelUser.hidden) { bukaMenu(false); tombolUser.focus(); }
        });
    }

    /* Menu navigasi mobile (authenticated) */
    var navToggle = document.getElementById('nav-toggle');
    var navLinks = document.getElementById('nav-links');
    if (navToggle && navLinks) {
        var setNav = function (buka) {
            navLinks.classList.toggle('buka', buka);
            navToggle.setAttribute('aria-expanded', String(buka));
        };
        navToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            setNav(!navLinks.classList.contains('buka'));
        });
        document.addEventListener('click', function (e) {
            if (navLinks.classList.contains('buka') && !navLinks.contains(e.target)) { setNav(false); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && navLinks.classList.contains('buka')) { setNav(false); navToggle.focus(); }
        });
    }

    /* Tombol mata pada kolom password */
    Array.prototype.forEach.call(document.querySelectorAll('input[type=password]'), function (inp) {
        var w = document.createElement('div');
        w.className = 'pw';
        inp.parentNode.insertBefore(w, inp);
        w.appendChild(inp);
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'pw-toggle';
        b.setAttribute('aria-label', 'Tampilkan password');
        b.setAttribute('aria-pressed', 'false');
        b.innerHTML = MATA;
        b.addEventListener('click', function () {
            var tampil = inp.type === 'password';
            inp.type = tampil ? 'text' : 'password';
            b.setAttribute('aria-pressed', String(tampil));
            b.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            b.innerHTML = tampil ? MATA_CORET : MATA;
        });
        w.appendChild(b);
    });

    /* Animasi interaktif: scroll reveal, count-up, dial gauge, dan selebrasi pemenang */
    var kurangGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var seksiList = Array.prototype.slice.call(document.querySelectorAll('.pb-seksi'));

    if (!kurangGerak && 'IntersectionObserver' in window) {
        seksiList.forEach(function (sec) { sec.classList.add('reveal-init'); });
        var revObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (ent) {
                if (ent.isIntersecting) {
                    ent.target.classList.add('is-inview');
                    revObs.unobserve(ent.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
        seksiList.forEach(function (sec) { revObs.observe(sec); });
    }

    function animasiAngka(el) {
        if (!el || el.dataset.dihitung) { return; }
        var node = el.firstChild;
        if (!node || node.nodeType !== 3) { return; }
        var teks = node.nodeValue || '';
        var cocok = teks.match(/^(\s*)(\d+)(.*)$/);
        if (!cocok) { return; }
        var target = parseInt(cocok[2], 10);
        if (!target || target <= 0) { return; }
        el.dataset.dihitung = '1';
        var awal = performance.now();
        var durasi = 650;
        function langkah(now) {
            var t = Math.min(1, (now - awal) / durasi);
            var eased = 1 - Math.pow(1 - t, 3);
            node.nodeValue = cocok[1] + Math.round(target * eased) + cocok[3];
            if (t < 1) { requestAnimationFrame(langkah); } else { node.nodeValue = teks; }
        }
        requestAnimationFrame(langkah);
    }

    var targetAngka = Array.prototype.slice.call(document.querySelectorAll('.stats .stat b, .dash-stat .nilai, .dn-panel .angka, .dial b'));
    var dialList = Array.prototype.slice.call(document.querySelectorAll('.dial[data-dial]'));

    if (!kurangGerak && 'IntersectionObserver' in window) {
        dialList.forEach(function (d) {
            var isi = d.querySelector('circle.isi');
            if (isi) { isi.setAttribute('stroke-dasharray', '0 100'); }
        });
        var numObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (ent) {
                if (!ent.isIntersecting) { return; }
                if (ent.target.matches('.dial[data-dial]')) {
                    var isi = ent.target.querySelector('circle.isi');
                    var p = parseFloat(ent.target.getAttribute('data-dial')) || 0;
                    if (isi) { requestAnimationFrame(function () { isi.setAttribute('stroke-dasharray', p + ' ' + (100 - p)); }); }
                } else {
                    animasiAngka(ent.target);
                }
                numObs.unobserve(ent.target);
            });
        }, { threshold: 0.25 });
        targetAngka.forEach(function (el) { numObs.observe(el); });
        dialList.forEach(function (d) { numObs.observe(d); });
    }

    /* Konfeti ringan sekali saat banner pemenang tampil */
    if (!kurangGerak && document.querySelector('.winner')) {
        var cv = document.createElement('canvas');
        cv.className = 'confetti-cv';
        cv.setAttribute('aria-hidden', 'true');
        document.body.appendChild(cv);
        var ctx = cv.getContext && cv.getContext('2d');
        if (ctx) {
            cv.width = window.innerWidth;
            cv.height = window.innerHeight;
            var warna = ['#ffd60a', '#f2b705', '#059669', '#3b3e43', '#f59e0b'];
            var partikel = [];
            for (var i = 0; i < 48; i++) {
                partikel.push({
                    x: Math.random() * cv.width,
                    y: -20 - Math.random() * 140,
                    w: 6 + Math.random() * 6,
                    h: 4 + Math.random() * 5,
                    vx: (Math.random() - 0.5) * 3.2,
                    vy: 2.8 + Math.random() * 3.2,
                    rot: Math.random() * Math.PI * 2,
                    vr: (Math.random() - 0.5) * 0.16,
                    c: warna[i % warna.length]
                });
            }
            var mulai = performance.now();
            function gambarKonfeti(now) {
                var usia = now - mulai;
                ctx.clearRect(0, 0, cv.width, cv.height);
                var alpha = usia > 1700 ? Math.max(0, 1 - (usia - 1700) / 700) : 1;
                ctx.globalAlpha = alpha;
                partikel.forEach(function (p) {
                    p.x += p.vx;
                    p.y += p.vy;
                    p.vy += 0.04;
                    p.rot += p.vr;
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.rot);
                    ctx.fillStyle = p.c;
                    ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                    ctx.restore();
                });
                if (usia < 2400) { requestAnimationFrame(gambarKonfeti); }
                else if (cv.parentNode) { cv.parentNode.removeChild(cv); }
            }
            requestAnimationFrame(gambarKonfeti);
        }
    }
})();
</script>
@stack('scripts')
<dialog id="dlg-konfirmasi" class="dlg" aria-labelledby="dlg-judul" aria-describedby="dlg-isi">
    <div class="dlg-ico">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16.5h.01"/></svg>
    </div>
    <h3 id="dlg-judul">Konfirmasi</h3>
    <p id="dlg-isi"></p>
    <form method="dialog" class="dlg-aksi">
        <button type="submit" value="batal" class="btn secondary">Batal</button>
        <button type="submit" value="ya" id="dlg-ya" class="btn">Ya, lanjutkan</button>
    </form>
</dialog>
<script>
(function () {
    var dlg = document.getElementById('dlg-konfirmasi');
    if (!dlg) { return; }
    var judul = document.getElementById('dlg-judul');
    var isi = document.getElementById('dlg-isi');
    var ya = document.getElementById('dlg-ya');
    var formTujuan = null;

    // Form dengan atribut data-konfirmasi meminta konfirmasi dulu sebelum dikirim.
    document.addEventListener('submit', function (e) {
        var f = e.target;
        var pesan = f.getAttribute && f.getAttribute('data-konfirmasi');
        if (!pesan || f.dataset.sudah === '1') { return; }
        e.preventDefault();

        if (typeof dlg.showModal !== 'function') {          // browser lama: pakai dialog bawaan
            if (window.confirm(pesan)) { f.dataset.sudah = '1'; if (window.mulaiMemuat) { window.mulaiMemuat(f); } f.submit(); }
            return;
        }
        formTujuan = f;
        var bahaya = f.hasAttribute('data-bahaya');
        judul.textContent = f.getAttribute('data-konfirmasi-judul') || 'Konfirmasi';
        isi.textContent = pesan;
        ya.textContent = f.getAttribute('data-konfirmasi-ya') || 'Ya, lanjutkan';
        ya.className = 'btn' + (bahaya ? ' danger' : '');
        dlg.className = 'dlg' + (bahaya ? ' bahaya' : '');
        dlg.returnValue = '';
        dlg.showModal();
    }, true);

    dlg.addEventListener('close', function () {
        if (dlg.returnValue === 'ya' && formTujuan) {
            formTujuan.dataset.sudah = '1';
            if (window.mulaiMemuat) { window.mulaiMemuat(formTujuan); }
            formTujuan.submit();
        }
        formTujuan = null;
    });

    // Klik di luar kotak = batal.
    dlg.addEventListener('click', function (e) {
        if (e.target === dlg) { dlg.close('batal'); }
    });
})();
</script>
</body>
</html>
