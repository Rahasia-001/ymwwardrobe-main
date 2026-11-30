<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YMW Wardrobe — Showcase & Video Demo Interaktif</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-dark:    #0D0B0A;
            --bg-panel:   #181513;
            --bg-card:    #221E1B;
            --brown:      #8B5E3C;
            --brown-dark: #643F24;
            --gold:       #D4AF37;
            --gold-light: #E8D397;
            --stone-400:  #A8A29E;
            --stone-300:  #D6D3D1;
            --stone-100:  #F5F5F4;
            --border:     rgba(255, 255, 255, 0.08);
            --border-hl:  rgba(212, 175, 55, 0.35);
        }

        body {
            background: var(--bg-dark);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
            height: 100vh;
            width: 100vw;
            user-select: none;
        }

        /* ─── STAGE CONTAINER ─── */
        #demo-stage {
            position: relative;
            width: 100vw;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at 50% 20%, #1F1916 0%, #0D0B0A 75%);
        }

        /* ─── TOP APP BAR ─── */
        header.demo-header {
            height: 64px;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: rgba(13, 11, 10, 0.85);
            backdrop-filter: blur(16px);
            z-index: 50;
            flex-shrink: 0;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-box img {
            height: 38px;
            width: auto;
            object-contain: contain;
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.4));
        }

        .brand-badge {
            font-size: 0.65rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            background: rgba(139, 94, 60, 0.25);
            color: var(--gold-light);
            border: 1px solid var(--border-hl);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--stone-300);
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-color: rgba(255,255,255,0.2);
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--brown), var(--gold));
            color: #fff;
            border: none;
            box-shadow: 0 4px 14px rgba(139, 94, 60, 0.35);
        }

        .btn-gold:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }

        /* ─── MAIN WORKSPACE ─── */
        main.demo-body {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 420px;
            overflow: hidden;
            position: relative;
        }

        @media (max-width: 1080px) {
            main.demo-body {
                grid-template-columns: 1fr;
                grid-template-rows: 1fr auto;
            }
        }

        /* ─── PREVIEW STAGE (LEFT) ─── */
        .preview-pane {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 2rem 5.5rem 2rem;
            overflow: hidden;
        }

        .browser-mockup {
            width: 100%;
            max-width: 980px;
            height: calc(100vh - 170px);
            max-height: 720px;
            background: #1A1715;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.14);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.75), 0 0 0 1px rgba(212, 175, 55, 0.15);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            transition: transform 0.4s ease;
        }

        .browser-chrome {
            height: 42px;
            background: #231F1C;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 1rem;
            gap: 1rem;
            flex-shrink: 0;
            z-index: 10;
        }

        .mac-dots {
            display: flex;
            gap: 6px;
        }

        .mac-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }

        .mac-dot.red { background: #FF5F56; }
        .mac-dot.yellow { background: #FFBD2E; }
        .mac-dot.green { background: #27C93F; }

        .url-bar {
            flex: 1;
            height: 26px;
            background: #141211;
            border-radius: 6px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 0.75rem;
            gap: 0.5rem;
            font-size: 0.72rem;
            color: var(--stone-400);
            font-family: monospace;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .url-bar svg {
            width: 12px;
            height: 12px;
            color: #27C93F;
            flex-shrink: 0;
        }

        .chrome-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .scroll-indicator-chip {
            font-size: 0.65rem;
            color: var(--gold-light);
            background: rgba(212, 175, 55, 0.15);
            padding: 0.15rem 0.5rem;
            border-radius: 4px;
            border: 1px solid rgba(212, 175, 55, 0.25);
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .scroll-indicator-chip span.pulse {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gold);
            animation: pulseDot 1.5s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 0.4; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        /* ─── SCREENSHOT DISPLAY ─── */
        .browser-viewport {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
            background: #0D0B0A;
            scroll-behavior: smooth;
        }

        .browser-viewport::-webkit-scrollbar {
            width: 8px;
        }
        .browser-viewport::-webkit-scrollbar-track {
            background: #141211;
        }
        .browser-viewport::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.18);
            border-radius: 4px;
        }
        .browser-viewport::-webkit-scrollbar-thumb:hover {
            background: var(--brown);
        }

        .screenshot-wrap {
            width: 100%;
            position: relative;
        }

        .screenshot-img {
            width: 100%;
            height: auto;
            display: block;
            image-rendering: -webkit-optimize-contrast;
            transition: opacity 0.4s ease;
        }

        .dual-image-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 12px;
            background: #141211;
        }

        .dual-image-grid .dual-col {
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .dual-image-grid .col-header {
            padding: 8px 12px;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--gold-light);
            background: #1D1A18;
            border-bottom: 1px solid var(--border);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ─── SIDE PANEL (RIGHT) ─── */
        aside.info-pane {
            background: rgba(22, 19, 17, 0.95);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2rem 2.2rem 5.5rem 2.2rem;
            backdrop-filter: blur(20px);
            overflow-y: auto;
            position: relative;
            z-index: 20;
        }

        .info-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .scene-badge {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .scene-badge::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 2px;
            transform: rotate(45deg);
        }

        .h-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem;
            line-height: 1.2;
            color: #fff;
            margin-bottom: 0.85rem;
            font-weight: 700;
        }

        .h-desc {
            font-size: 0.86rem;
            line-height: 1.65;
            color: var(--stone-300);
            margin-bottom: 1.75rem;
            font-weight: 300;
        }

        /* Feature Bullets */
        .feature-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .feature-box h4 {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--gold-light);
            margin-bottom: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .feature-list li {
            font-size: 0.8rem;
            color: var(--stone-300);
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            line-height: 1.45;
        }

        .feature-list li svg {
            width: 14px;
            height: 14px;
            color: var(--gold);
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Voiceover Narration Subtitle Box */
        .narration-box {
            background: linear-gradient(145deg, rgba(139, 94, 60, 0.12), rgba(212, 175, 55, 0.06));
            border: 1px solid rgba(212, 175, 55, 0.25);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .narration-box .narr-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--gold);
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.6rem;
        }

        .narration-box p {
            font-size: 0.82rem;
            line-height: 1.6;
            color: #F5EFEB;
            font-style: italic;
        }

        .info-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: auto;
        }

        .btn-live-page {
            flex: 1;
            padding: 0.85rem 1rem;
            background: #fff;
            color: #1A1715;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-live-page:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        /* ─── BOTTOM CONTROL BAR ─── */
        footer.demo-controls {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 72px;
            background: rgba(18, 15, 14, 0.95);
            border-top: 1px solid var(--border);
            backdrop-filter: blur(20px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 100;
        }

        /* Timeline Progress */
        #timeline-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.1);
            cursor: pointer;
        }

        #timeline-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--brown), var(--gold));
            width: 0%;
            transition: width 0.1s linear;
        }

        .ctrl-group {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .ctrl-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .ctrl-btn:hover {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        .ctrl-btn.play-btn {
            width: 46px;
            height: 46px;
            background: var(--gold);
            color: #0D0B0A;
            border: none;
            box-shadow: 0 4px 18px rgba(212, 175, 55, 0.4);
        }

        .ctrl-btn.play-btn:hover {
            filter: brightness(1.15);
            transform: scale(1.08);
        }

        .ctrl-btn.active {
            background: rgba(212, 175, 55, 0.2);
            color: var(--gold);
            border-color: var(--gold);
        }

        .scene-counter-display {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--stone-300);
            letter-spacing: 0.05em;
            min-width: 75px;
            text-align: center;
        }

        .speed-badge {
            font-size: 0.72rem;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            color: var(--stone-300);
            cursor: pointer;
            font-weight: 600;
        }

        .speed-badge:hover {
            color: #fff;
            border-color: var(--gold);
        }

        /* ─── SCENE DRAWER MODAL ─── */
        #scene-drawer {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        #scene-drawer.open {
            opacity: 1;
            pointer-events: auto;
        }

        .drawer-box {
            background: #181513;
            border: 1px solid var(--border-hl);
            border-radius: 16px;
            width: 100%;
            max-width: 1050px;
            max-height: 85vh;
            overflow-y: auto;
            padding: 2rem;
            box-shadow: 0 40px 100px rgba(0,0,0,0.9);
        }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .drawer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 1rem;
        }

        .scene-card {
            background: #201C19;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
        }

        .scene-card:hover {
            border-color: var(--gold);
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }

        .scene-card.current {
            border-color: var(--gold);
            background: #2A2420;
            box-shadow: 0 0 0 2px var(--gold);
        }

        .scene-card-thumb {
            height: 120px;
            background: #110F0E;
            overflow: hidden;
            position: relative;
        }

        .scene-card-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            transition: transform 0.3s ease;
        }

        .scene-card:hover .scene-card-thumb img {
            transform: scale(1.05);
        }

        .scene-card-body {
            padding: 0.85rem;
        }

        .scene-card-body .num {
            font-size: 0.65rem;
            color: var(--gold);
            font-weight: 800;
            text-transform: uppercase;
        }

        .scene-card-body .name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            margin-top: 0.2rem;
            line-height: 1.3;
        }

        /* ─── INTRO CURTAIN ─── */
        #intro-curtain {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at center, #211B17 0%, #0D0B0A 80%);
            z-index: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            padding: 2rem;
            text-align: center;
            transition: opacity 0.8s ease, visibility 0.8s;
        }

        #intro-curtain.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .intro-logo-glow {
            max-width: 220px;
            height: auto;
            filter: drop-shadow(0 0 35px rgba(212, 175, 55, 0.45));
            animation: breathe 3s ease-in-out infinite;
        }

        @keyframes breathe {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        .intro-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            color: #fff;
            margin-top: 0.5rem;
        }

        .intro-subtitle {
            font-size: clamp(0.85rem, 2vw, 1.05rem);
            color: var(--stone-300);
            max-width: 620px;
            line-height: 1.7;
            font-weight: 300;
        }

        .intro-chips {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .intro-chip {
            font-size: 0.72rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            color: var(--gold-light);
            font-weight: 600;
        }

        .intro-start-btn {
            padding: 1.1rem 3rem;
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--gold), #B38F2D);
            color: #0D0B0A;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .intro-start-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6);
        }

        /* ─── FLOATING SHORTCUT TOOLTIP ─── */
        .shortcut-hint {
            font-size: 0.7rem;
            color: var(--stone-400);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .kbd {
            background: #2A2420;
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 2px 6px;
            font-family: monospace;
            font-size: 0.68rem;
            color: var(--gold-light);
        }
    </style>
</head>
<body>

    <!-- ════════════════════════════════════════════════════════ -->
    <!--                   INTRO CURTAIN                          -->
    <!-- ════════════════════════════════════════════════════════ -->
    <div id="intro-curtain">
        <img src="{{ asset('images/logo.png') }}" alt="YMW Wardrobe" class="intro-logo-glow">
        <div class="intro-chips">
            <span class="intro-chip">PJBL #5 Full-Stack Showcase</span>
            <span class="intro-chip">Laravel 13 • PHP 8.4 • Tailwind CSS</span>
            <span class="intro-chip">8 Scene Storyboard Promosi</span>
        </div>
        <h1 class="intro-title">Interactive Video Demo & Walkthrough</h1>
        <p class="intro-subtitle">
            Selamat datang di demonstrasi interaktif sistem e-commerce <strong>YMW Wardrobe</strong>.
            Sistem dirancang dengan arsitektur quiet-luxury, katalog produk terkurasi, manajemen checkout terpadu,
            pelacakan pesanan real-time, dan panel admin berbasis hak akses.
        </p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;margin-top:0.5rem">
            <button class="intro-start-btn" id="btn-start-demo" style="margin-top:0">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                Putar di Browser
            </button>
            <a href="{{ asset('video/ymw-wardrobe-demo.mp4') }}" download="Video Demo - YMW Wardrobe.mp4" class="intro-start-btn" style="margin-top:0;background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.3);text-decoration:none">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Video MP4 (1080p)
            </a>
        </div>
        <div class="shortcut-hint">
            <span>Tekan <span class="kbd">Spasi</span> untuk Play/Pause</span>
            <span>•</span>
            <span><span class="kbd">←</span> <span class="kbd">→</span> Ganti Scene</span>
            <span>•</span>
            <span><span class="kbd">F</span> Layar Penuh</span>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════ -->
    <!--                     STAGE WRAPPER                        -->
    <!-- ════════════════════════════════════════════════════════ -->
    <div id="demo-stage">

        <!-- Top Header Bar -->
        <header class="demo-header">
            <div class="brand-box">
                <a href="{{ route('home') }}" title="Kembali ke Beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="YMW Wardrobe">
                </a>
                <span class="brand-badge">PJBL Showcase Demo</span>
            </div>

            <div class="header-actions">
                <a href="{{ asset('video/ymw-wardrobe-demo.mp4') }}" download="Video Demo - YMW Wardrobe.mp4" class="btn-ghost btn-gold" title="Unduh File Video MP4 Full HD">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh MP4</span>
                </a>
                <button class="btn-ghost" id="btn-open-drawer" title="Buka Daftar Halaman">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Pilih Scene (1-8)
                </button>
                <button class="btn-ghost" id="btn-voiceover" title="Nyalakan Narasi Suara Bahasa Indonesia">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="voice-icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                    <span id="voice-text">Suara Narasi: OFF</span>
                </button>
                <button class="btn-ghost" id="btn-bgm" title="Musik Latar Belakang (Procedural Web Audio)">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                    <span id="bgm-text">BGM: OFF</span>
                </button>
                <a href="{{ route('home') }}" class="btn-ghost">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Website Utama
                </a>
            </div>
        </header>

        <!-- Main Body: Split View -->
        <main class="demo-body">

            <!-- LEFT: Browser Mockup Display -->
            <section class="preview-pane">
                <div class="browser-mockup">
                    <div class="browser-chrome">
                        <div class="mac-dots">
                            <span class="mac-dot red"></span>
                            <span class="mac-dot yellow"></span>
                            <span class="mac-dot green"></span>
                        </div>
                        <div class="url-bar">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                            <span id="mockup-url">https://ymwwardrobe.test/</span>
                        </div>
                        <div class="chrome-right">
                            <div class="scroll-indicator-chip" id="chip-autoscroll">
                                <span class="pulse"></span>
                                <span id="autoscroll-label">Auto-Panning</span>
                            </div>
                        </div>
                    </div>

                    <div class="browser-viewport" id="viewport-container">
                        <div class="screenshot-wrap" id="screenshot-holder">
                            <!-- Injected dynamically via JavaScript -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- RIGHT: Information, Narration & Technical Highlights -->
            <aside class="info-pane">
                <div>
                    <div class="info-header">
                        <span class="scene-badge" id="scene-badge-text">Scene 01 / 10 • Landing Page</span>
                        <span style="font-size:0.7rem;color:var(--stone-400);" id="scene-duration-label">Durasi: 12 detik</span>
                    </div>

                    <h2 class="h-title" id="scene-title">Beranda Utama & Identitas Brand</h2>
                    <p class="h-desc" id="scene-desc">
                        Halaman muka YMW Wardrobe yang memadukan estetika kontemporer dengan navigasi responsif,
                        koleksi unggulan terkurasi, serta dukungan dwibahasa (Bahasa Indonesia & English).
                    </p>

                    <!-- Feature Box -->
                    <div class="feature-box">
                        <h4>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Kapabilitas & Fitur Utama
                        </h4>
                        <ul class="feature-list" id="feature-list">
                            <!-- Items injected via JS -->
                        </ul>
                    </div>

                    <!-- Voiceover Script / Subtitle Box -->
                    <div class="narration-box">
                        <div class="narr-label">
                            <span>Naskah Narasi Presenter</span>
                            <span style="font-size:0.6rem;opacity:0.7">VO / Audio Script</span>
                        </div>
                        <p id="scene-narration">
                            "Selamat datang di YMW Wardrobe. Ini adalah halaman Beranda yang menjadi gerbang utama pelanggan mengeksplorasi koleksi busana kami."
                        </p>
                    </div>
                </div>

                <!-- Action Button to Live Laravel Route -->
                <div class="info-actions">
                    <a href="{{ route('home') }}" target="_blank" class="btn-live-page" id="btn-live-page">
                        <span>Buka Halaman Langsung</span>
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </aside>
        </main>

        <!-- Bottom Controller Bar -->
        <footer class="demo-controls">
            <!-- Timeline Progress Bar -->
            <div id="timeline-bar" title="Klik untuk melompat durasi scene">
                <div id="timeline-fill"></div>
            </div>

            <!-- Left Controls: Play / Prev / Next / Replay -->
            <div class="ctrl-group">
                <button class="ctrl-btn" id="btn-prev" title="Scene Sebelumnya (Panah Kiri)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button class="ctrl-btn play-btn" id="btn-play-pause" title="Play / Pause (Spasi)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" id="icon-play-svg" style="display:none"><path d="M8 5v14l11-7z"/></svg>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" id="icon-pause-svg"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                </button>

                <button class="ctrl-btn" id="btn-next" title="Scene Berikutnya (Panah Kanan)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button class="ctrl-btn" id="btn-restart" title="Ulangi dari Awal (R)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>

                <div class="scene-counter-display">
                    <span id="counter-current">01</span> / <span id="counter-total">10</span>
                </div>
            </div>

            <!-- Right Controls: Auto-Scroll Toggle, Speed, Fullscreen -->
            <div class="ctrl-group">
                <button class="ctrl-btn active" id="btn-toggle-scroll" title="Toggle Auto-Scroll Tangkapan Layar">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </button>

                <button class="speed-badge" id="btn-speed-toggle" title="Ubah Kecepatan">1.0x</button>

                <button class="ctrl-btn" id="btn-fs" title="Layar Penuh (F)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                </button>
            </div>
        </footer>
    </div>

    <!-- ════════════════════════════════════════════════════════ -->
    <!--                   SCENE DRAWER MODAL                     -->
    <!-- ════════════════════════════════════════════════════════ -->
    <div id="scene-drawer">
        <div class="drawer-box">
            <div class="drawer-header">
                <div>
                    <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;color:#fff">Daftar Scene Halaman YMW Wardrobe</h3>
                    <p style="font-size:0.78rem;color:var(--stone-400);margin-top:0.2rem">Pilih halaman mana pun untuk langsung memeriksa antarmuka dan penjelasannya.</p>
                </div>
                <button class="btn-ghost" id="btn-close-drawer">Tutup ✕</button>
            </div>

            <div class="drawer-grid" id="drawer-grid">
                <!-- Injected via JavaScript -->
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════ -->
    <!--                   CORE SCRIPTDATA & ENGINE               -->
    <!-- ════════════════════════════════════════════════════════ -->
    <script>
    (() => {
        // ─── SCENE DATA BASELINE SINKRONISASI 8 SCENE (PANDUAN VIDEO DEMO) ───
        const SCENES = [
            {
                id: 1,
                tag: 'Scene 01 • Brand Intro',
                title: 'Opening / Brand Intro',
                desc: 'Logo YMW Wardrobe muncul perlahan dengan efek scale-up halus di tengah latar belakang gelap kontemporer, memperkenalkan identitas brand fashion quiet-luxury.',
                narration: 'Selamat datang di YMW Wardrobe — Curated Contemporary Fashion. Menyajikan busana pilihan dengan estetika quiet-luxury dan kenyamanan paripurna.',
                url: 'https://ymwwardrobe.test/',
                routeUrl: "{{ route('home') }}",
                duration: 7000,
                type: 'single',
                image: "{{ asset('images/logo.png') }}",
                features: [
                    'Logo YMW Wardrobe scale-up halus dengan subtle glow',
                    'Tipografi elegan: Curated Contemporary Fashion',
                    'Transisi keluar halus Fade-out menuju Halaman Utama',
                    'Musik instrumental Lo-Fi mulai gradual (volume 30%)'
                ]
            },
            {
                id: 2,
                tag: 'Scene 02 • Beranda Utama',
                title: 'Halaman Utama (Home)',
                desc: 'Eksplorasi antarmuka Home mulai dari Hero section "Elevate Your Style", aksi kursor hover di tombol Jelajahi Koleksi, hingga smooth scroll ke Trio Collection Banners dan Editor\'s Pick.',
                narration: 'Di halaman Home, pelanggan disuguhkan navigasi modern dengan hero lookbook, brand statement, dan kurasi koleksi terpopuler.',
                url: 'https://ymwwardrobe.test/',
                routeUrl: "{{ route('home') }}",
                duration: 13000,
                type: 'single',
                image: "{{ asset('images/screenshots/home.png') }}",
                features: [
                    'Hero Section "Elevate Your Style" dengan tombol CTA interaktif',
                    'Aksi kursor halus dengan efek hover tombol Jelajahi Koleksi',
                    'Smooth scroll ke Brand Statement & Trio Collection Banners',
                    'Kurasi Editor\'s Pick "What to Wear Now"'
                ]
            },
            {
                id: 3,
                tag: 'Scene 03 • Shop & Katalog',
                title: 'Halaman Shop & Katalog',
                desc: 'Eksplorasi katalog produk busana lengkap dengan filter kategori pakaian, opsi sorting harga terendah, serta tampilan grid 8 item disertai badge diskon dan harga transparan.',
                narration: 'Halaman Shop memudahkan penyaringan pakaian berdasarkan kategori dan rentang harga dengan hasil instan.',
                url: 'https://ymwwardrobe.test/shop',
                routeUrl: "{{ route('shop') }}",
                duration: 13000,
                type: 'single',
                image: "{{ asset('images/screenshots/shop.png') }}",
                features: [
                    'Penyaringan kategori busana (Baju, Celana, Tas, Hijab)',
                    'Sorting dinamis harga terendah untuk belanja hemat',
                    'Grid produk 8 item responsif dengan badge potongan harga',
                    'Aksi kursor interaktif pada tombol filter dan pengurutan'
                ]
            },
            {
                id: 4,
                tag: 'Scene 04 • Detail Produk',
                title: 'Halaman Detail Produk',
                desc: 'Tampilan detail lengkap produk busana mencakup foto besar resolusi tinggi, nama busana, harga normal dan harga coret diskon, badge hemat, rating ulasan, serta rekomendasi produk terkait.',
                narration: 'Setiap produk dilengkapi spesifikasi material kain, rating pembeli, panduan ukuran, dan kurasi busana terkait.',
                url: 'https://ymwwardrobe.test/product/wool-cashmere-sweater-coat',
                routeUrl: "{{ route('shop') }}",
                duration: 11000,
                type: 'single',
                image: "{{ asset('images/screenshots/product-detail.png') }}",
                features: [
                    'Visual produk resolusi tinggi dengan thumbnail multi-sudut',
                    'Kalkulasi harga diskon transparan (hemat 20%) & harga coret',
                    'Rating pembeli bintang 5 (4.9 / 5.0) dan indikator stok',
                    'Rekomendasi busana terkait dan spesifikasi bahan'
                ]
            },
            {
                id: 5,
                tag: 'Scene 05 • Wishlist & Cart',
                title: 'Wishlist & Keranjang Belanja',
                desc: 'Interaksi mulus penambahan produk ke Wishlist (ikon hati ❤️) yang memunculkan drawer slide-in dari kanan, dilanjutkan pemindahan ke Cart Drawer dengan pengaturan kuantitas (+/-) dan kalkulasi subtotal instan.',
                narration: 'Pelanggan dapat menyimpan busana favorit ke Wishlist, memindahkannya ke Keranjang Belanja, dan mengubah jumlah item dengan kalkulasi subtotal instan.',
                url: 'https://ymwwardrobe.test/wishlist & cart',
                routeUrl: "{{ route('shop') }}",
                duration: 13000,
                type: 'single',
                image: "{{ asset('images/screenshots/cart-drawer.png') }}",
                features: [
                    'Wishlist Drawer slide-in saat menekan tombol hati ❤️',
                    'Aksi satu klik "Pindahkan ke Keranjang"',
                    'Cart Drawer interaktif dengan pengatur kuantitas (+/-)',
                    'Subtotal pesanan terhitung otomatis secara real-time'
                ]
            },
            {
                id: 6,
                tag: 'Scene 06 • Checkout Form',
                title: 'Formulir Checkout & Pengiriman',
                desc: 'Formulir checkout 2-kolom terintegrasi: pengisian identitas pembeli dan alamat pengiriman, pemilihan Kurir Lokal YMW (GRATIS), metode pembayaran QRIS All Payment, serta panel sticky ringkasan belanja.',
                narration: 'Proses checkout dirancang cepat dan transparan dengan pilihan kurir lokal gratis dan pembayaran QRIS seluruh e-wallet.',
                url: 'https://ymwwardrobe.test/checkout',
                routeUrl: "{{ route('checkout') }}",
                duration: 16000,
                type: 'single',
                image: "{{ asset('images/screenshots/checkout-filled.png') }}",
                features: [
                    'Formulir identitas pembeli dan alamat tujuan terverifikasi',
                    'Pilihan jasa pengiriman: Kurir Lokal YMW (Bebas Ongkir)',
                    'Metode bayar QRIS All Payment (BCA, GoPay, OVO, ShopeePay)',
                    'Panel ringkasan pesanan sticky dengan total tagihan akurat'
                ]
            },
            {
                id: 7,
                tag: 'Scene 07 • Konfirmasi & Invoice',
                title: 'Konfirmasi Pembayaran & Invoice',
                desc: 'Halaman sukses pesanan dengan penerbitan nomor invoice unik, petunjuk pembayaran QRIS lengkap, tombol konfirmasi instan via WhatsApp, dan tombol download bukti transaksi.',
                narration: 'Setelah checkout, pelanggan menerima nomor invoice resmi dengan kode QRIS dan kemudahan konfirmasi via WhatsApp.',
                url: 'https://ymwwardrobe.test/orders/YMW-20261016-0842',
                routeUrl: "{{ route('checkout') }}",
                duration: 13000,
                type: 'single',
                image: "{{ asset('images/screenshots/invoice.png') }}",
                features: [
                    'Notifikasi sukses dan nomor invoice unik pesanan',
                    'Tampilan QRIS Standar Nasional untuk pembayaran mudah',
                    'Tombol langsung konfirmasi pemesanan ke WhatsApp resmi',
                    'Fitur unduh bukti transaksi (PNG) untuk arsip pembeli'
                ]
            },
            {
                id: 8,
                tag: 'Scene 08 • Closing CTA',
                title: 'Closing / Call to Action',
                desc: 'Penutup video demo promosi dengan logo YMW Wardrobe, ajakan bertransaksi di website resmi ymwwardrobe.id, akun media sosial @ymw_colection, serta musik Lo-Fi yang memudar perlahan.',
                narration: 'Belanja busana pilihan kontemporer sekarang di ymwwardrobe.id dan ikuti media sosial kami di @ymw_colection. Terima kasih.',
                url: 'https://ymwwardrobe.test/journey',
                routeUrl: "{{ route('journey') }}",
                duration: 7000,
                type: 'single',
                image: "{{ asset('images/screenshots/journey.png') }}",
                features: [
                    'Tampilan identitas brand YMW Wardrobe & domain resmi',
                    'Kanal media sosial resmi: Instagram, TikTok, dan Shopee',
                    'Musik Lo-Fi fade-out perlahan hingga hening',
                    'Transisi fade-out ke hitam penutup video'
                ]
            }
        ];

        // ─── STATE MANAGEMENT ───
        let currentIdx = 0;
        let isPlaying = false;
        let autoScrollEnabled = true;
        let voiceoverEnabled = false;
        let bgmEnabled = false;
        let speed = 1.0;
        let sceneTimer = null;
        let progressInterval = null;
        let sceneStartTime = 0;
        let scrollAnimFrame = null;

        // Web Audio Synthesizer BGM
        let audioCtx = null;
        let bgmInterval = null;

        // Elements
        const viewport = document.getElementById('viewport-container');
        const holder = document.getElementById('screenshot-holder');
        const mockupUrl = document.getElementById('mockup-url');
        const badgeText = document.getElementById('scene-badge-text');
        const titleText = document.getElementById('scene-title');
        const descText = document.getElementById('scene-desc');
        const narrText = document.getElementById('scene-narration');
        const featureList = document.getElementById('feature-list');
        const btnLivePage = document.getElementById('btn-live-page');
        const timelineFill = document.getElementById('timeline-fill');
        const iconPlay = document.getElementById('icon-play-svg');
        const iconPause = document.getElementById('icon-pause-svg');
        const counterCurrent = document.getElementById('counter-current');
        const counterTotal = document.getElementById('counter-total');
        const durationLabel = document.getElementById('scene-duration-label');
        const speedBtn = document.getElementById('btn-speed-toggle');
        const toggleScrollBtn = document.getElementById('btn-toggle-scroll');
        const autoscrollLabel = document.getElementById('autoscroll-label');
        const chipAutoscroll = document.getElementById('chip-autoscroll');
        const drawerModal = document.getElementById('scene-drawer');
        const drawerGrid = document.getElementById('drawer-grid');

        counterTotal.textContent = String(SCENES.length).padStart(2, '0');

        // ─── BUILD DRAWER GRID ───
        SCENES.forEach((sc, idx) => {
            const card = document.createElement('div');
            card.className = `scene-card ${idx === 0 ? 'current' : ''}`;
            card.dataset.idx = idx;

            const thumbImg = sc.type === 'single' ? sc.image : sc.leftImage;
            card.innerHTML = `
                <div class="scene-card-thumb">
                    <img src="${thumbImg}" alt="${sc.title}" loading="lazy">
                </div>
                <div class="scene-card-body">
                    <div class="num">Scene ${String(idx + 1).padStart(2, '0')}</div>
                    <div class="name">${sc.title}</div>
                </div>
            `;
            card.addEventListener('click', () => {
                closeDrawer();
                goToScene(idx, isPlaying);
            });
            drawerGrid.appendChild(card);
        });

        // ─── SMOOTH AUTO-SCROLL ENGINE ───
        function startAutoScroll(durationMs) {
            cancelAnimationFrame(scrollAnimFrame);
            viewport.scrollTop = 0;
            if (!autoScrollEnabled) return;

            // Wait 1.2s before start scrolling so user can inspect top
            const delay = 1200;
            const scrollDuration = Math.max(2000, durationMs - delay - 1000);
            const startTime = performance.now() + delay;

            function step(now) {
                if (now < startTime) {
                    scrollAnimFrame = requestAnimationFrame(step);
                    return;
                }
                const maxScroll = viewport.scrollHeight - viewport.clientHeight;
                if (maxScroll <= 0) return;

                const elapsed = now - startTime;
                const progress = Math.min(elapsed / scrollDuration, 1);
                // Ease-in-out smooth easing
                const ease = progress < 0.5 ? 2 * progress * progress : -1 + (4 - 2 * progress) * progress;
                viewport.scrollTop = maxScroll * ease;

                if (progress < 1) {
                    scrollAnimFrame = requestAnimationFrame(step);
                }
            }
            scrollAnimFrame = requestAnimationFrame(step);
        }

        function stopAutoScroll() {
            cancelAnimationFrame(scrollAnimFrame);
        }

        // ─── SPEECH SYNTHESIS (VOICEOVER ID) ───
        function speakNarration(text) {
            if (!voiceoverEnabled || !('speechSynthesis' in window)) return;
            window.speechSynthesis.cancel();

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 1.0 * speed;
            utterance.pitch = 1.0;

            // Try to find Indonesian voice
            const voices = window.speechSynthesis.getVoices();
            const idVoice = voices.find(v => v.lang.includes('id') || v.lang.includes('ID'));
            if (idVoice) utterance.voice = idVoice;

            window.speechSynthesis.speak(utterance);
        }

        // ─── RENDER SCENE ───
        function renderScene(idx) {
            const sc = SCENES[idx];
            counterCurrent.textContent = String(idx + 1).padStart(2, '0');
            badgeText.textContent = `Scene ${String(idx + 1).padStart(2, '0')} / ${SCENES.length} • ${sc.tag}`;
            titleText.textContent = sc.title;
            descText.textContent = sc.desc;
            narrText.textContent = `"${sc.narration}"`;
            mockupUrl.textContent = sc.url;
            btnLivePage.href = sc.routeUrl;
            durationLabel.textContent = `Durasi: ${Math.round((sc.duration / 1000) / speed)} detik`;

            // Feature list
            featureList.innerHTML = sc.features.map(f => `
                <li>
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    <span>${f}</span>
                </li>
            `).join('');

            // Image holder injection
            if (sc.type === 'single') {
                holder.innerHTML = `
                    <img src="${sc.image}" alt="${sc.title}" class="screenshot-img" loading="eager">
                `;
            } else {
                holder.innerHTML = `
                    <div class="dual-image-grid">
                        <div class="dual-col">
                            <div class="col-header">${sc.leftTitle}</div>
                            <img src="${sc.leftImage}" alt="${sc.leftTitle}" class="screenshot-img" loading="eager">
                        </div>
                        <div class="dual-col">
                            <div class="col-header">${sc.rightTitle}</div>
                            <img src="${sc.rightImage}" alt="${sc.rightTitle}" class="screenshot-img" loading="eager">
                        </div>
                    </div>
                `;
            }

            // Update Drawer active card
            document.querySelectorAll('.scene-card').forEach((c, i) => {
                c.classList.toggle('current', i === idx);
            });
        }

        // ─── GOTO SCENE ───
        function goToScene(idx, continuePlaying = true) {
            if (idx < 0) idx = 0;
            if (idx >= SCENES.length) idx = 0;

            currentIdx = idx;
            clearTimeout(sceneTimer);
            clearInterval(progressInterval);
            stopAutoScroll();

            renderScene(currentIdx);

            const durationMs = SCENES[currentIdx].duration / speed;
            timelineFill.style.transition = 'none';
            timelineFill.style.width = '0%';

            // Trigger Voiceover
            speakNarration(SCENES[currentIdx].narration);

            // Trigger Auto-Scroll
            startAutoScroll(durationMs);

            if (continuePlaying) {
                sceneStartTime = Date.now();
                progressInterval = setInterval(() => {
                    const elapsed = Date.now() - sceneStartTime;
                    const pct = Math.min((elapsed / durationMs) * 100, 100);
                    timelineFill.style.width = pct + '%';
                    if (pct >= 100) {
                        clearInterval(progressInterval);
                    }
                }, 50);

                sceneTimer = setTimeout(() => {
                    if (isPlaying) {
                        goToScene((currentIdx + 1) % SCENES.length, true);
                    }
                }, durationMs);
            }
        }

        // ─── PLAY / PAUSE ───
        function setPlayState(playing) {
            isPlaying = playing;
            iconPlay.style.display = playing ? 'none' : '';
            iconPause.style.display = playing ? '' : 'none';

            if (playing) {
                goToScene(currentIdx, true);
            } else {
                clearTimeout(sceneTimer);
                clearInterval(progressInterval);
                stopAutoScroll();
                if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            }
        }

        // ─── PROCEDURAL WEB AUDIO BGM ───
        function initAudio() {
            if (!audioCtx) {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                audioCtx = new AudioContext();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
        }

        function playSoftChord() {
            if (!bgmEnabled || !audioCtx) return;
            // Peaceful ambient triad chord: F#m9 / Amaj7
            const chordFreqs = [
                [220.00, 261.63, 329.63, 392.00], // Am7
                [196.00, 246.94, 293.66, 369.99], // Gmaj7
                [174.61, 220.00, 261.63, 329.63], // Fmaj7
                [164.81, 207.65, 246.94, 329.63]  // E7
            ];
            const freqs = chordFreqs[Math.floor(Math.random() * chordFreqs.length)];
            const now = audioCtx.currentTime;

            freqs.forEach((f, i) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(f, now);

                gain.gain.setValueAtTime(0.001, now);
                gain.gain.exponentialRampToValueAtTime(0.02, now + 1.2 + (i * 0.1));
                gain.gain.exponentialRampToValueAtTime(0.0001, now + 4.8);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 5.0);
            });
        }

        function toggleBgm() {
            initAudio();
            bgmEnabled = !bgmEnabled;
            const btn = document.getElementById('btn-bgm');
            const txt = document.getElementById('bgm-text');

            if (bgmEnabled) {
                btn.classList.add('btn-gold');
                txt.textContent = 'BGM: ON';
                playSoftChord();
                bgmInterval = setInterval(playSoftChord, 4500);
            } else {
                btn.classList.remove('btn-gold');
                txt.textContent = 'BGM: OFF';
                clearInterval(bgmInterval);
            }
        }

        // ─── DRAWER CONTROLS ───
        function openDrawer() {
            drawerModal.classList.add('open');
        }
        function closeDrawer() {
            drawerModal.classList.remove('open');
        }

        // ─── EVENT LISTENERS ───
        document.getElementById('btn-start-demo').addEventListener('click', () => {
            const curtain = document.getElementById('intro-curtain');
            curtain.classList.add('hidden');
            initAudio();
            setPlayState(true);
        });

        document.getElementById('btn-play-pause').addEventListener('click', () => {
            setPlayState(!isPlaying);
        });

        document.getElementById('btn-prev').addEventListener('click', () => {
            goToScene(currentIdx - 1 < 0 ? SCENES.length - 1 : currentIdx - 1, isPlaying);
        });

        document.getElementById('btn-next').addEventListener('click', () => {
            goToScene((currentIdx + 1) % SCENES.length, isPlaying);
        });

        document.getElementById('btn-restart').addEventListener('click', () => {
            goToScene(0, true);
        });

        document.getElementById('btn-open-drawer').addEventListener('click', openDrawer);
        document.getElementById('btn-close-drawer').addEventListener('click', closeDrawer);
        drawerModal.addEventListener('click', (e) => {
            if (e.target === drawerModal) closeDrawer();
        });

        // Speed Toggle
        const SPEEDS = [1.0, 1.25, 1.5, 0.75];
        let speedIdx = 0;
        speedBtn.addEventListener('click', () => {
            speedIdx = (speedIdx + 1) % SPEEDS.length;
            speed = SPEEDS[speedIdx];
            speedBtn.textContent = speed + 'x';
            goToScene(currentIdx, isPlaying);
        });

        // Toggle Auto-Scroll
        toggleScrollBtn.addEventListener('click', () => {
            autoScrollEnabled = !autoScrollEnabled;
            toggleScrollBtn.classList.toggle('active', autoScrollEnabled);
            chipAutoscroll.style.display = autoScrollEnabled ? 'flex' : 'none';
            if (autoScrollEnabled) {
                startAutoScroll((SCENES[currentIdx].duration / speed));
            } else {
                stopAutoScroll();
            }
        });

        // Voiceover Toggle
        const voiceBtn = document.getElementById('btn-voiceover');
        const voiceTxt = document.getElementById('voice-text');
        voiceBtn.addEventListener('click', () => {
            voiceoverEnabled = !voiceoverEnabled;
            voiceBtn.classList.toggle('btn-gold', voiceoverEnabled);
            voiceTxt.textContent = voiceoverEnabled ? 'Suara Narasi: ON' : 'Suara Narasi: OFF';
            if (voiceoverEnabled) {
                speakNarration(SCENES[currentIdx].narration);
            } else if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
        });

        // BGM Toggle
        document.getElementById('btn-bgm').addEventListener('click', toggleBgm);

        // Fullscreen
        document.getElementById('btn-fs').addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else {
                document.exitFullscreen();
            }
        });

        // Timeline Bar Click to skip
        document.getElementById('timeline-bar').addEventListener('click', (e) => {
            const rect = e.currentTarget.getBoundingClientRect();
            const pct = (e.clientX - rect.left) / rect.width;
            timelineFill.style.width = (pct * 100) + '%';
        });

        // Keyboard Shortcuts
        document.addEventListener('keydown', (e) => {
            if (drawerModal.classList.contains('open') && e.key === 'Escape') {
                closeDrawer();
                return;
            }
            if (e.key === ' ' || e.code === 'Space') {
                e.preventDefault();
                setPlayState(!isPlaying);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                goToScene((currentIdx + 1) % SCENES.length, isPlaying);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goToScene(currentIdx - 1 < 0 ? SCENES.length - 1 : currentIdx - 1, isPlaying);
            } else if (e.key === 'r' || e.key === 'R') {
                goToScene(0, isPlaying);
            } else if (e.key === 'f' || e.key === 'F') {
                document.getElementById('btn-fs').click();
            } else if (e.key === 'm' || e.key === 'M') {
                toggleBgm();
            }
        });

        // Initial preview render before play
        renderScene(0);
    })();
    </script>
</body>
</html>
