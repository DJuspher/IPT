<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Product Management') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ── FUTURISTIC HUD THEME ─────────────────────────── */
        :root {
            --neon:    #00f5ff;
            --magenta: #ff00c8;
            --danger:  #ff3250;
            --bg:      #020b14;
            --card:    rgba(0,12,24,0.85);
            --grid:    rgba(0,245,255,0.03);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Share Tech Mono', monospace;
            background-color: var(--bg);
            color: #a8d8ea;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Dot grid */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(var(--grid) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* Scanlines */
        body::after {
            content: '';
            position: fixed; inset: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent, transparent 2px,
                rgba(0,0,0,0.12) 2px, rgba(0,0,0,0.12) 4px
            );
            pointer-events: none;
            z-index: 0;
            animation: scanmove 10s linear infinite;
        }

        @keyframes scanmove {
            from { background-position: 0 0; }
            to   { background-position: 0 100vh; }
        }

        @keyframes pulse-glow {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.4; }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0; }
        }

        /* ── LAYOUT ───────────────────────────────────────── */
        .fui-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1152px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem 4rem;
        }

        /* Corner-bracket box helper */
        .cbox { position: relative; }
        .cbox::before, .cbox::after,
        .cbox > .cbox-inner::before, .cbox > .cbox-inner::after {
            content: '';
            position: absolute;
            width: 18px; height: 18px;
            border-color: var(--neon);
            border-style: solid;
            opacity: 0.85;
        }
        .cbox::before         { top:0; left:0;  border-width: 2px 0 0 2px; }
        .cbox::after          { bottom:0; right:0; border-width: 0 2px 2px 0; }
        .cbox > .cbox-inner::before { top:0; right:0;  border-width: 2px 2px 0 0; }
        .cbox > .cbox-inner::after  { bottom:0; left:0;  border-width: 0 0 2px 2px; }

        /* ── HEADER ───────────────────────────────────────── */
        .fui-header {
            background: linear-gradient(
                135deg,
                rgba(0,245,255,0.07) 0%,
                rgba(0,20,40,0.95) 55%
            );
            border: 1px solid rgba(0,245,255,0.2);
            clip-path: polygon(
                0 0,
                calc(100% - 28px) 0, 100% 28px,
                100% 100%,
                28px 100%, 0 calc(100% - 28px)
            );
            padding: 2rem 2.5rem;
            margin-bottom: 1.75rem;
        }

        .fui-header-inner {
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
        }

        @media (min-width: 1024px) {
            .fui-header-inner {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        .fui-eyebrow {
            font-size: 10px;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: var(--neon);
            opacity: 0.7;
            margin-bottom: 0.6rem;
        }
        .fui-eyebrow::before { content: '▶  '; }

        .fui-title {
            font-family: 'Orbitron', monospace;
            font-size: clamp(1.6rem, 4vw, 2.6rem);
            font-weight: 900;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-shadow:
                0 0 18px rgba(0,245,255,0.65),
                0 0 40px rgba(0,245,255,0.2);
            line-height: 1.1;
            margin: 0;
        }

        .fui-title::after {
            content: '|';
            font-weight: 400;
            margin-left: 4px;
            animation: blink 1s step-end infinite;
            color: var(--neon);
        }

        .fui-desc {
            font-size: 13px;
            color: #6a9ab0;
            margin-top: 0.75rem;
            line-height: 1.75;
            max-width: 520px;
        }

        /* ── NAV ──────────────────────────────────────────── */
        .fui-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .fui-nav-btn {
            display: inline-block;
            font-family: 'Share Tech Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            padding: 9px 20px;
            border: 1px solid rgba(0,245,255,0.3);
            color: #a8d8ea;
            background: rgba(0,245,255,0.04);
            clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);
            transition: background 0.2s, border-color 0.2s, color 0.2s, text-shadow 0.2s;
        }
        .fui-nav-btn:hover {
            background: rgba(0,245,255,0.1);
            border-color: rgba(0,245,255,0.8);
            color: var(--neon);
            text-shadow: 0 0 8px rgba(0,245,255,0.7);
        }

        /* Add product — cyan */
        .fui-nav-btn--sky {
            background: rgba(0,245,255,0.1);
            border-color: var(--neon);
            color: var(--neon);
            text-shadow: 0 0 6px rgba(0,245,255,0.45);
        }
        .fui-nav-btn--sky:hover {
            background: rgba(0,245,255,0.2);
            text-shadow: 0 0 10px rgba(0,245,255,0.8);
        }

        /* Add category — magenta */
        .fui-nav-btn--magenta {
            background: rgba(255,0,200,0.07);
            border-color: rgba(255,0,200,0.45);
            color: var(--magenta);
            text-shadow: 0 0 6px rgba(255,0,200,0.4);
        }
        .fui-nav-btn--magenta:hover {
            background: rgba(255,0,200,0.16);
            border-color: var(--magenta);
            text-shadow: 0 0 10px rgba(255,0,200,0.75);
        }

        /* ── ALERTS ───────────────────────────────────────── */
        .fui-alert {
            font-size: 12px;
            letter-spacing: 0.05em;
            padding: 14px 20px;
            margin-bottom: 1.25rem;
            clip-path: polygon(
                0 0, 100% 0,
                100% calc(100% - 10px), calc(100% - 10px) 100%,
                0 100%
            );
        }
        .fui-alert--success {
            background: rgba(0,255,160,0.06);
            border: 1px solid rgba(0,255,160,0.3);
            color: #00ffa0;
        }
        .fui-alert--success::before { content: '✓  SYS :: '; }

        .fui-alert--error {
            background: rgba(255,50,80,0.06);
            border: 1px solid rgba(255,50,80,0.28);
            color: #ff8090;
        }
        .fui-alert-title {
            font-family: 'Orbitron', monospace;
            font-size: 10px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--danger);
            margin-bottom: 10px;
        }
        .fui-alert-title::before { content: '⚠  '; }

        .fui-error-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .fui-error-list li::before { content: '//  '; color: rgba(255,80,100,0.5); }

        /* ── MAIN PANEL ───────────────────────────────────── */
        .fui-main {
            background: var(--card);
            border: 1px solid rgba(0,245,255,0.1);
            clip-path: polygon(
                0 0,
                calc(100% - 24px) 0, 100% 24px,
                100% 100%,
                24px 100%, 0 calc(100% - 24px)
            );
            padding: 1.75rem 2rem;
        }

        .fui-panel-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(0,245,255,0.1);
        }

        .fui-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .fui-dot--cyan  { background: var(--neon);    box-shadow: 0 0 6px var(--neon);    animation: pulse-glow 2s ease-in-out infinite; }
        .fui-dot--red   { background: var(--danger);  box-shadow: 0 0 6px var(--danger);  animation: pulse-glow 2s ease-in-out infinite 0.3s; }
        .fui-dot--green { background: #00ffa0;        box-shadow: 0 0 6px #00ffa0;        animation: pulse-glow 2s ease-in-out infinite 0.6s; }

        .fui-panel-label {
            font-size: 10px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(0,245,255,0.4);
            margin-left: 4px;
        }
    </style>
</head>
<body>

<div class="fui-wrapper">

    <!-- HEADER -->
    <header class="cbox" style="margin-bottom:1.75rem;">
        <div class="cbox-inner">
            <div class="fui-header">
                <div class="fui-header-inner">

                    <div>
                        <p class="fui-eyebrow">Inventory dashboard</p>
                        <h1 class="fui-title">
                            {{ config('app.name', 'Product Management') }}
                        </h1>
                        <p class="fui-desc">
                            A polished inventory workspace for tracking products,
                            categories, and stock across your store.
                        </p>
                    </div>

                    <nav class="fui-nav">
                        <a href="{{ route('products.index') }}"    class="fui-nav-btn">Products</a>
                        <a href="{{ route('categories.index') }}"  class="fui-nav-btn">Categories</a>
                        <a href="{{ route('products.create') }}"   class="fui-nav-btn fui-nav-btn--sky">Add product</a>
                        <a href="{{ route('categories.create') }}" class="fui-nav-btn fui-nav-btn--magenta">Add category</a>
                    </nav>

                </div>
            </div>
        </div>
    </header>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="fui-alert fui-alert--success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if($errors->any())
        <div class="fui-alert fui-alert--error">
            <p class="fui-alert-title">Fix the errors below:</p>
            <ul class="fui-error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <main class="cbox">
        <div class="cbox-inner">
            <div class="fui-main">
                <div class="fui-panel-bar">
                    <span class="fui-dot fui-dot--cyan"></span>
                    <span class="fui-dot fui-dot--red"></span>
                    <span class="fui-dot fui-dot--green"></span>
                    <span class="fui-panel-label">Content Module :: Active</span>
                </div>
                @yield('content')
            </div>
        </div>
    </main>

</div>

</body>
</html>