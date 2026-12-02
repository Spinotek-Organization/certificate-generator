<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Certificate Generator — Template Sertifikat</title>
    @if ($logoDataUri = \Spinotek\CertificateGenerator\CertificateServiceProvider::logoDataUri())
        <link rel="icon" type="image/png" href="{{ $logoDataUri }}">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --cg-primary: #2563eb;
            --cg-primary-hover: #1d4ed8;
            --cg-primary-soft: #eff6ff;
            --cg-bg: #f1f5f9;
            --cg-surface: #ffffff;
            --cg-border: #e2e8f0;
            --cg-text: #0f172a;
            --cg-muted: #64748b;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--cg-bg);
            color: var(--cg-text);
            font: 0.9375rem/1.55 system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }

        /* Top Navigation Bar */
        .sc-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            height: 3.75rem;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--cg-border);
            padding: 0 1.5rem;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 1rem;
        }
        .sc-brand-wrap { display: flex; align-items: center; gap: 0.65rem; min-width: 0; text-decoration: none; }
        .sc-logo-badge { width: 1.85rem; height: 1.85rem; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sc-logo-img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .sc-brand { font-weight: 700; font-size: 1.05rem; color: var(--cg-text); letter-spacing: -0.02em; white-space: nowrap; }

        .sc-topnav { display: flex; align-items: center; gap: 0.3rem; background: #f1f5f9; padding: 0.28rem; border-radius: 0.65rem; }
        .sc-topnav a {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.42rem 0.95rem;
            border-radius: 0.45rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            transition: background-color 140ms ease, color 140ms ease, box-shadow 140ms ease;
        }
        .sc-topnav a:hover { color: var(--cg-text); }
        .sc-topnav a[aria-current="page"] {
            background: #ffffff;
            color: var(--cg-primary);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }

        .sc-top-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.6rem; }

        /* App Shell */
        .sc-shell {
            display: grid;
            grid-template-columns: 16.5rem minmax(0, 1fr);
            min-height: calc(100dvh - 3.75rem);
        }
        .sc-sidebar {
            background: var(--cg-surface);
            border-right: 1px solid var(--cg-border);
            padding: 1.35rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .sc-side-group { display: grid; gap: 0.25rem; }
        .sc-side-label {
            padding: 0 0.7rem 0.35rem;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
        }
        .sc-side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.55rem;
            width: 100%;
            border: 0;
            background: transparent;
            padding: 0.58rem 0.78rem;
            border-radius: 0.55rem;
            font: inherit;
            font-size: 0.9rem;
            font-weight: 550;
            color: #475569;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
            transition: background-color 140ms ease, color 140ms ease;
        }
        .sc-side-link-label { display: inline-flex; align-items: center; gap: 0.55rem; min-width: 0; }
        .sc-side-link-label i { width: 1rem; text-align: center; opacity: 0.82; }
        .sc-side-link:hover { background: #f1f5f9; color: var(--cg-text); }
        .sc-side-link.is-active { background: var(--cg-primary); color: #ffffff; font-weight: 600; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25); }
        .sc-side-link.is-active .sc-side-link-label i { opacity: 1; }
        .sc-side-count {
            font-size: 0.75rem;
            font-weight: 650;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.1rem 0.52rem;
            border-radius: 999px;
        }
        .sc-side-link.is-active .sc-side-count { background: rgba(255, 255, 255, 0.22); color: #ffffff; }
        .sc-side-item-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Main Workspace */
        .sc-main {
            padding: 1.25rem 1.75rem 3rem;
            display: grid;
            align-content: start;
            gap: 1rem;
            width: 100%;
            min-width: 0;
        }

        /* Compact Vibrant Hero Banner */
        .sc-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 54%, #4f46e5 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 0.9rem;
            padding: 1.15rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: nowrap;
            color: #ffffff;
            box-shadow: 0 10px 24px rgba(30, 58, 138, 0.14);
        }
        .sc-hero > div:first-child { min-width: 0; }
        .sc-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }
        .sc-hero::after {
            content: "";
            position: absolute;
            width: 14rem;
            height: 14rem;
            right: -3rem;
            top: -5rem;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .sc-hero > * { position: relative; z-index: 1; }
        .sc-hero h1 {
            margin: 0;
            font-size: 1.38rem;
            font-weight: 750;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .sc-hero-sub {
            margin: 0.25rem 0 0;
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.9);
        }
        .sc-hero-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-shrink: 0;
        }
        .sc-search-wrap {
            position: relative;
            width: min(100%, 17.5rem);
        }
        .sc-search-wrap i {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.84rem;
            pointer-events: none;
        }
        .sc-search {
            width: 100%;
            padding: 0.5rem 0.85rem 0.5rem 2.25rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.55rem;
            background: #ffffff;
            color: var(--cg-text);
            font: inherit;
            font-size: 0.875rem;
        }
        .sc-search:focus { outline: none; border-color: var(--cg-primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14); }
        .sc-btn-hero {
            background: #ffffff;
            border-color: #ffffff;
            color: #1d4ed8;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
        }
        .sc-btn-hero:hover { background: #eff6ff; border-color: #eff6ff; color: #1e40af; }

        /* KPI Summary Strip */
        .sc-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
        }
        .sc-stat-card {
            background: var(--cg-surface);
            border: 1px solid var(--cg-border);
            border-radius: 0.85rem;
            padding: 0.88rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.88rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .sc-stat-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.68rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
        .sc-stat-icon.blue { background: #eff6ff; color: #2563eb; }
        .sc-stat-icon.green { background: #ecfdf5; color: #059669; }
        .sc-stat-icon.amber { background: #fef3c7; color: #d97706; }
        .sc-stat-label { font-size: 0.78rem; font-weight: 600; color: var(--cg-muted); }
        .sc-stat-value { font-size: 1.28rem; font-weight: 750; color: var(--cg-text); line-height: 1.18; margin-top: 0.08rem; }
        .sc-stat-value.sm { font-size: 1rem; }
        .sc-stat-hint { font-size: 0.78rem; color: #64748b; margin-top: 0.12rem; }

        /* Section Header */
        .sc-section-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-top: 0.25rem;
        }
        .sc-section-tools {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .sc-section-title { margin: 0; font-size: 1.08rem; font-weight: 700; color: var(--cg-text); }
        .sc-section-count { font-size: 0.84rem; color: var(--cg-muted); font-weight: 550; white-space: nowrap; }

        /* Template Cards Grid */
        .sc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(21.5rem, 1fr));
            gap: 1.25rem;
        }
        .sc-card {
            background: var(--cg-surface);
            border: 1px solid var(--cg-border);
            border-radius: 0.95rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .sc-tpl {
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
        }
        .sc-tpl:hover {
            transform: translateY(-2px);
            border-color: #93c5fd;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.07);
        }
        .sc-tpl[hidden] { display: none; }

        /* Miniature Certificate Thumbnail Preview */
        .sc-preview-stage {
            background-color: #eef2f7;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 14px 14px;
            border-bottom: 1px solid var(--cg-border);
            padding: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 13.5rem;
            position: relative;
            text-decoration: none;
        }
        .sc-mini-sheet {
            position: relative;
            max-width: 100%;
            max-height: 100%;
            height: 100%;
            width: auto;
            border-radius: 0.35rem;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16), 0 1px 3px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: transform 180ms ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sc-tpl:hover .sc-mini-sheet { transform: scale(1.025); }
        .sc-mini-bg { width: 100%; height: 100%; object-fit: cover; display: block; }
        .sc-mini-frame {
            position: absolute;
            inset: 6%;
            border-width: 1.5px;
            border-style: solid;
            pointer-events: none;
        }
        .sc-mini-accent-bar {
            position: absolute;
            top: 12%;
            left: 50%;
            transform: translateX(-50%);
            width: 24%;
            height: 2.5px;
            border-radius: 999px;
        }
        .sc-mini-mock {
            position: relative;
            z-index: 2;
            width: 76%;
            text-align: center;
            display: grid;
            gap: 0.32rem;
            justify-items: center;
        }
        .sc-mini-eyebrow {
            font-size: 0.56rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            opacity: 0.85;
        }
        .sc-mini-title {
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1.15;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sc-mini-line {
            width: 58%;
            height: 4px;
            border-radius: 999px;
            opacity: 0.25;
        }
        .sc-mini-line.sm { width: 40%; height: 3px; opacity: 0.18; }
        .sc-mini-qr {
            position: absolute;
            right: 9%;
            bottom: 10%;
            width: 1.45rem;
            height: 1.45rem;
            border-radius: 0.2rem;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(15, 23, 42, 0.18);
            display: grid;
            place-items: center;
            font-size: 0.65rem;
            color: #334155;
        }

        .sc-tpl-body {
            padding: 1.2rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            flex: 1;
        }
        .sc-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 0.4rem; }
        .sc-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.76rem;
            font-weight: 650;
            padding: 0.2rem 0.62rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
        }
        .sc-badge-default { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .sc-badge-count { background: #f1f5f9; color: #475569; margin-left: auto; }

        .sc-tpl-name {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--cg-text);
            line-height: 1.3;
        }
        .sc-meta {
            color: #475569;
            font-size: 0.84rem;
            display: grid;
            gap: 0.35rem;
        }
        .sc-meta code {
            background: #f1f5f9;
            color: #0f172a;
            padding: 0.12rem 0.42rem;
            border-radius: 0.32rem;
            font-size: 0.8rem;
        }
        .sc-tpl-actions {
            display: grid;
            gap: 0.5rem;
            padding: 0.95rem 1.25rem;
            border-top: 1px solid #f1f5f9;
            background: #fafbfd;
        }
        .sc-tpl-actions-primary {
            width: 100%;
            white-space: nowrap;
        }
        .sc-tpl-actions-row {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .sc-tpl-actions-row form {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
        }
        .sc-tpl-actions-row .sc-btn {
            width: 100%;
            white-space: nowrap;
            padding: 0.46rem 0.65rem;
            font-size: 0.8125rem;
        }

        /* Buttons */
        .sc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.55rem;
            background: #ffffff;
            color: #334155;
            padding: 0.52rem 0.95rem;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 140ms ease, border-color 140ms ease, color 140ms ease, box-shadow 140ms ease, opacity 140ms ease;
        }
        .sc-btn:hover:not(:disabled) { background: #f8fafc; border-color: #94a3b8; color: var(--cg-text); }
        .sc-btn:disabled { cursor: wait; opacity: 0.72; }
        .sc-btn-primary {
            background: var(--cg-primary);
            border-color: var(--cg-primary);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
        }
        .sc-btn-primary:hover:not(:disabled) { background: var(--cg-primary-hover); border-color: var(--cg-primary-hover); color: #ffffff; }
        .sc-btn-danger { color: #dc2626; border-color: #fecaca; }
        .sc-btn-danger:hover:not(:disabled) { background: #fef2f2; border-color: #dc2626; color: #b91c1c; }
        .sc-btn-danger-solid {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.22);
        }
        .sc-btn-danger-solid:hover:not(:disabled) { background: #b91c1c; border-color: #b91c1c; color: #ffffff; }
        dialog.sc-confirm-modal { width: min(92vw, 27rem); }
        .sc-confirm-body { display: flex; align-items: flex-start; gap: 0.95rem; padding: 1.35rem 1.4rem; }
        .sc-confirm-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 999px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .sc-confirm-copy h3 { margin: 0 0 0.3rem; font-size: 1.02rem; font-weight: 700; color: var(--cg-text); }
        .sc-confirm-copy p { margin: 0; font-size: 0.88rem; color: #475569; line-height: 1.5; }

        /* Modal Dialog */
        dialog.sc-modal {
            border: 1px solid var(--cg-border);
            border-radius: 1rem;
            padding: 0;
            width: min(94vw, 40rem);
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.22);
            background: #ffffff;
            color: var(--cg-text);
        }
        dialog.sc-modal::backdrop {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(3px);
        }
        .sc-modal-head {
            padding: 1.15rem 1.4rem;
            border-bottom: 1px solid var(--cg-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .sc-modal-head h2 { margin: 0; font-size: 1.12rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem; }
        .sc-modal-close {
            border: 0;
            background: #f1f5f9;
            color: #475569;
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sc-modal-close:hover { background: #e2e8f0; color: #0f172a; }
        .sc-modal-body { padding: 1.35rem 1.4rem; display: grid; gap: 1rem; }
        .sc-form-2col { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
        .sc-modal-foot {
            padding: 1rem 1.4rem;
            border-top: 1px solid var(--cg-border);
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.65rem;
        }

        label.sc-field { display: grid; gap: 0.38rem; font-size: 0.85rem; font-weight: 600; color: #334155; }
        input[type=text], select {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 0.55rem;
            padding: 0.6rem 0.8rem;
            font: inherit;
            font-size: 0.9rem;
            background: #ffffff;
            color: var(--cg-text);
        }
        input[type=text]:focus, select:focus {
            outline: none;
            border-color: var(--cg-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .sc-alert { padding: 0.85rem 1.1rem; border-radius: 0.65rem; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-weight: 600; }
        .sc-empty { text-align: center; padding: 3rem 1.5rem; color: var(--cg-muted); font-size: 0.95rem; }

        @media (max-width: 48rem) {
            .sc-hero { flex-wrap: wrap; }
        }
        @media (max-width: 62rem) {
            .sc-stats { grid-template-columns: 1fr; }
            .sc-topbar { grid-template-columns: auto auto; }
            .sc-topnav { display: none; }
            .sc-shell { grid-template-columns: 1fr; }
            .sc-sidebar { border-right: 0; border-bottom: 1px solid var(--cg-border); padding: 0.9rem 1.25rem; }
            .sc-main { padding: 1.25rem 1rem 2.5rem; }
            .sc-form-2col { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<header class="sc-topbar">
    <a href="{{ route('spinotek.design.index') }}" class="sc-brand-wrap">
        @include('spinotek-certificates::partials.brand-logo')
        <span class="sc-brand">Certificate Generator</span>
    </a>
    <nav class="sc-topnav" aria-label="Menu utama">
        <a href="{{ route('spinotek.design.index') }}" aria-current="page">
            <i class="fa-solid fa-layer-group"></i>
            <span>Template</span>
        </a>
        @if ($firstDesign = $designs->first())
            <a href="{{ route('spinotek.design.edit', $firstDesign) }}">
                <i class="fa-solid fa-pen-ruler"></i>
                <span>Editor</span>
            </a>
        @endif
        <a href="{{ route('spinotek.certificates.verify.index') }}" target="_blank" rel="noopener">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Verifikasi</span>
            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:.72rem;opacity:.75;"></i>
        </a>
    </nav>
    <div class="sc-top-actions">
        <a href="{{ $backUrl }}" class="sc-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Aplikasi</span>
        </a>
    </div>
</header>

<div class="sc-shell">
    <aside class="sc-sidebar" aria-label="Navigasi template">
        <div class="sc-side-group">
            <div class="sc-side-label">Menu</div>
            <button type="button" class="sc-side-link is-active" data-filter-cat="all">
                <span class="sc-side-link-label"><i class="fa-solid fa-border-all"></i><span>Semua Template</span></span>
                <span class="sc-side-count">{{ $designs->count() }}</span>
            </button>
            <button type="button" class="sc-side-link" data-open-create>
                <span class="sc-side-link-label"><i class="fa-solid fa-plus-circle"></i><span>Buat Template Baru</span></span>
            </button>
            <a href="{{ route('spinotek.certificates.verify.index') }}" target="_blank" rel="noopener" class="sc-side-link">
                <span class="sc-side-link-label"><i class="fa-solid fa-qrcode"></i><span>Halaman Verifikasi</span></span>
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:.75rem;opacity:.7;"></i>
            </a>
        </div>

        <div class="sc-side-group">
            <div class="sc-side-label">Kategori Program</div>
            @foreach ($categories as $key => $label)
                @php
                    $catCount = $designs->filter(fn ($d) => ($d->category ?? 'general') === $key)->count();
                @endphp
                <button type="button" class="sc-side-link" data-filter-cat="{{ $key }}">
                    <span class="sc-side-link-label"><i class="fa-regular fa-folder"></i><span>{{ $label }}</span></span>
                    <span class="sc-side-count">{{ $catCount }}</span>
                </button>
            @endforeach
        </div>

        <div class="sc-side-group">
            <div class="sc-side-label">Akses Cepat Editor</div>
            @foreach ($designs->take(8) as $quickDesign)
                <a href="{{ route('spinotek.design.edit', $quickDesign) }}" class="sc-side-link" title="{{ $quickDesign->name }}">
                    <span class="sc-side-link-label" style="overflow:hidden;">
                        <i class="fa-solid fa-certificate" style="font-size:.82rem;"></i>
                        <span class="sc-side-item-text">{{ $quickDesign->name }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </aside>

    <main class="sc-main">
        <section class="sc-hero">
            <div>
                <h1>Certificate Creator</h1>
                <p class="sc-hero-sub">Kelola template sertifikat per kategori program, desain visual kanvas, dan pantau penerbitan sertifikat.</p>
            </div>
            <div class="sc-hero-actions">
                <button type="button" class="sc-btn sc-btn-hero" data-open-create>
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Template Baru</span>
                </button>
            </div>
        </section>

        @if (session('error'))
            <div class="sc-alert"><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}</div>
        @endif

        <section class="sc-stats" aria-label="Ringkasan Sertifikat">
            <div class="sc-card sc-stat-card">
                <span class="sc-stat-icon blue" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                <div>
                    <div class="sc-stat-label">Total Template</div>
                    <div class="sc-stat-value">{{ number_format($stats['total_templates']) }}</div>
                    <div class="sc-stat-hint">Tersedia di {{ count($categories) }} kategori program</div>
                </div>
            </div>
            <div class="sc-card sc-stat-card">
                <span class="sc-stat-icon green" aria-hidden="true"><i class="fa-solid fa-award"></i></span>
                <div>
                    <div class="sc-stat-label">Sertifikat Diterbitkan</div>
                    <div class="sc-stat-value">{{ number_format($stats['total_certificates']) }}</div>
                    <div class="sc-stat-hint">{{ number_format($stats['valid_certificates']) }} sertifikat berstatus Valid</div>
                </div>
            </div>
            <div class="sc-card sc-stat-card">
                <span class="sc-stat-icon amber" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
                <div style="min-width: 0;">
                    <div class="sc-stat-label">Template Default Utama</div>
                    <div class="sc-stat-value sm" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $stats['default_design']?->name ?? '-' }}</div>
                    @if ($stats['default_design'])
                        <div class="sc-stat-hint">
                            <a href="{{ route('spinotek.design.edit', $stats['default_design']) }}" style="color:#2563eb;text-decoration:none;font-weight:600;">
                                Buka di Editor <i class="fa-solid fa-arrow-right" style="font-size:.72rem;"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <div class="sc-section-bar">
            <div>
                <h2 class="sc-section-title">Daftar Template Sertifikat</h2>
            </div>
            <div class="sc-section-tools">
                <div class="sc-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="sc-search" data-template-search placeholder="Cari nama template atau slug..." aria-label="Cari template">
                </div>
                <span class="sc-section-count" data-visible-count>{{ $designs->count() }} template ditampilkan</span>
            </div>
        </div>

        <section class="sc-grid" data-template-grid>
            @foreach ($designs as $design)
                @php
                    $layout = $design->layout ?? [];
                    $w = (float) ($layout['page']['width'] ?? 297);
                    $h = (float) ($layout['page']['height'] ?? 210);
                    $orientation = $w >= $h ? 'Landscape' : 'Portrait';
                    $theme = \Spinotek\CertificateGenerator\CertificateDesign::resolveTheme($layout);
                    $bgImage = $layout['background'] ?? null;
                    $hasFrame = (bool) ($layout['frame'] ?? true) && empty($bgImage);
                @endphp
                <article class="sc-card sc-tpl"
                         data-tpl-card
                         data-category="{{ $design->category ?? 'general' }}"
                         data-search="{{ strtolower($design->name.' '.$design->slug.' '.$design->categoryLabel()) }}">
                    <a href="{{ route('spinotek.design.edit', $design) }}" class="sc-preview-stage" title="Buka {{ $design->name }} di Editor">
                        <div class="sc-mini-sheet" style="aspect-ratio: {{ $w }} / {{ $h }}; background: {{ $theme['background'] }}; color: {{ $theme['text'] }};">
                            @if (! empty($bgImage))
                                <img src="{{ $bgImage }}" alt="Preview {{ $design->name }}" class="sc-mini-bg">
                            @else
                                @if ($hasFrame)
                                    <div class="sc-mini-frame" style="border-color: {{ $theme['frame'] }};"></div>
                                    <div class="sc-mini-accent-bar" style="background: {{ $theme['accent'] }};"></div>
                                @endif
                                <div class="sc-mini-mock">
                                    <div class="sc-mini-eyebrow" style="color: {{ $theme['accent'] }};">Certificate</div>
                                    <div class="sc-mini-title">{{ $design->name }}</div>
                                    <div class="sc-mini-line" style="background: {{ $theme['text'] }};"></div>
                                    <div class="sc-mini-line sm" style="background: {{ $theme['text'] }};"></div>
                                </div>
                            @endif
                            <div class="sc-mini-qr"><i class="fa-solid fa-qrcode"></i></div>
                        </div>
                    </a>

                    <div class="sc-tpl-body">
                        <div class="sc-badges">
                            <span class="sc-badge">{{ $design->categoryLabel() }}</span>
                            @if ($design->is_default)
                                <span class="sc-badge sc-badge-default"><i class="fa-solid fa-check"></i> Default</span>
                            @endif
                            <span class="sc-badge sc-badge-count">{{ number_format($design->certificates_count ?? 0) }} terbit</span>
                        </div>
                        <h3 class="sc-tpl-name">{{ $design->name }}</h3>
                        <div class="sc-meta">
                            <div>Format Nomor: <code>{{ $design->number_format ?: $defaultNumberFormat }}</code></div>
                            <div>Ukuran: {{ (int) $w }} × {{ (int) $h }} mm ({{ $orientation }}) · {{ count($layout['elements'] ?? []) }} elemen</div>
                        </div>
                    </div>

                    <div class="sc-tpl-actions">
                        <a href="{{ route('spinotek.design.edit', $design) }}" class="sc-btn sc-btn-primary sc-tpl-actions-primary">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Buka Editor</span>
                        </a>
                        <div class="sc-tpl-actions-row">
                            <form method="POST" action="{{ route('spinotek.design.duplicate', $design) }}" data-loading-form data-loading-text="Menduplikasi...">
                                @csrf
                                <button type="submit" class="sc-btn">
                                    <i class="fa-regular fa-copy"></i>
                                    <span>Duplikat</span>
                                </button>
                            </form>
                            @unless ($design->is_default)
                                <form method="POST" action="{{ route('spinotek.design.default', $design) }}" data-loading-form data-loading-text="Menyimpan...">
                                    @csrf
                                    <button type="submit" class="sc-btn">
                                        <i class="fa-regular fa-star"></i>
                                        <span>Set Default</span>
                                    </button>
                                </form>
                            @endunless
                            @if ($designs->count() > 1)
                                <form method="POST" action="{{ route('spinotek.design.destroy', $design) }}"
                                      data-loading-form
                                      data-confirm="Hapus template &quot;{{ $design->name }}&quot;?"
                                      data-confirm-desc="Template yang dihapus tidak dapat dikembalikan, namun sertifikat yang sudah terbit tetap tersimpan."
                                      data-confirm-btn="Ya, Hapus"
                                      data-loading-text="Menghapus...">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sc-btn sc-btn-danger">
                                        <i class="fa-regular fa-trash-can"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="sc-card sc-empty" data-empty-filter hidden>
            <i class="fa-regular fa-folder-open" style="font-size:1.75rem;margin-bottom:.5rem;display:block;"></i>
            Tidak ada template yang cocok dengan filter atau pencarian Anda.
        </div>
    </main>
</div>

<dialog id="create-template-modal" class="sc-modal" aria-labelledby="create-modal-title">
    <form method="POST" action="{{ route('spinotek.design.store') }}" data-loading-form data-loading-text="Membuat Template...">
        @csrf
        <div class="sc-modal-head">
            <h2 id="create-modal-title"><i class="fa-solid fa-plus-circle" style="color:#2563eb;"></i> Buat Template Sertifikat Baru</h2>
            <button type="button" class="sc-modal-close" data-close-create aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="sc-modal-body">
            <label class="sc-field">
                Nama Template
                <input type="text" name="name" required placeholder="Contoh: Sertifikat Webinar Eksklusif">
            </label>

            <div class="sc-form-2col">
                <label class="sc-field">
                    Kategori Produk / Program
                    <select name="category">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="sc-field">
                    Format Nomor Sertifikat
                    <input type="text" name="number_format" value="{{ $defaultNumberFormat }}" placeholder="CERT/{CAT}/{YYYY}/{SEQ:5}">
                </label>
            </div>

            <label class="sc-field">
                Mode Awal Desain
                <select name="starter_mode">
                    <option value="blank">Kanvas Bersih (Hanya QR — cocok untuk Upload Gambar Dasar)</option>
                    <option value="default">Layout Lengkap Bawaan (Bingkai &amp; Teks Otomatis)</option>
                </select>
            </label>

            @if (! empty($backgroundPresets))
                <label class="sc-field">
                    Gambar Dasar Preset (Opsional)
                    <select name="preset_background">
                        <option value="">-- Tanpa Gambar Dasar (Pilih/Upload di Editor) --</option>
                        @foreach ($backgroundPresets as $preset)
                            <option value="{{ $preset['key'] }}">{{ $preset['label'] }} ({{ $preset['width'] }} × {{ $preset['height'] }})</option>
                        @endforeach
                    </select>
                </label>
            @endif

            <label style="display:flex;align-items:center;gap:0.55rem;font-size:0.9rem;font-weight:600;color:#1e293b;cursor:pointer;">
                <input type="checkbox" name="is_default" value="1" style="width:1.05rem;height:1.05rem;accent-color:#2563eb;">
                Jadikan template default untuk kategori ini
            </label>
        </div>
        <div class="sc-modal-foot">
            <button type="button" class="sc-btn" data-close-create>Batal</button>
            <button type="submit" class="sc-btn sc-btn-primary">
                <i class="fa-solid fa-plus"></i>
                <span>Buat &amp; Buka Editor</span>
            </button>
        </div>
    </form>
</dialog>

<dialog id="confirm-action-modal" class="sc-modal sc-confirm-modal" aria-labelledby="confirm-modal-title">
    <div class="sc-confirm-body">
        <span class="sc-confirm-icon" aria-hidden="true"><i class="fa-solid fa-triangle-exclamation"></i></span>
        <div class="sc-confirm-copy">
            <h3 id="confirm-modal-title" data-confirm-title>Konfirmasi Aksi</h3>
            <p data-confirm-message>Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        </div>
    </div>
    <div class="sc-modal-foot">
        <button type="button" class="sc-btn" data-confirm-cancel>Batal</button>
        <button type="button" class="sc-btn sc-btn-danger-solid" data-confirm-accept>Ya, Lanjutkan</button>
    </div>
</dialog>

<script>
(() => {
    const filterButtons = [...document.querySelectorAll('[data-filter-cat]')];
    const searchInput = document.querySelector('[data-template-search]');
    const cards = [...document.querySelectorAll('[data-tpl-card]')];
    const emptyState = document.querySelector('[data-empty-filter]');
    const countLabel = document.querySelector('[data-visible-count]');
    let activeCategory = 'all';

    function applyFilter() {
        const term = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;
        for (const card of cards) {
            const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchText = term === '' || (card.dataset.search || '').includes(term);
            const show = matchCat && matchText;
            card.hidden = !show;
            if (show) visible++;
        }
        if (emptyState) emptyState.hidden = visible > 0;
        if (countLabel) countLabel.textContent = `${visible} template ditampilkan`;
    }

    for (const btn of filterButtons) {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.filterCat || 'all';
            for (const other of filterButtons) {
                other.classList.toggle('is-active', other === btn);
            }
            applyFilter();
        });
    }

    searchInput?.addEventListener('input', applyFilter);

    const dialog = document.getElementById('create-template-modal');
    const nameInput = dialog?.querySelector('input[name="name"]');
    document.querySelectorAll('[data-open-create]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (!dialog) return;
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
            setTimeout(() => nameInput?.focus(), 40);
        });
    });
    document.querySelectorAll('[data-close-create]').forEach((closer) => {
        closer.addEventListener('click', () => dialog?.close?.());
    });
    dialog?.addEventListener('click', (e) => {
        if (e.target === dialog) dialog.close?.();
    });

    const confirmDialog = document.getElementById('confirm-action-modal');
    const confirmTitle = confirmDialog?.querySelector('[data-confirm-title]');
    const confirmMessage = confirmDialog?.querySelector('[data-confirm-message]');
    const confirmAcceptBtn = confirmDialog?.querySelector('[data-confirm-accept]');
    let pendingConfirmForm = null;

    const closeConfirmDialog = () => {
        pendingConfirmForm = null;
        if (confirmAcceptBtn) confirmAcceptBtn.disabled = false;
        confirmDialog?.close?.();
    };

    document.querySelectorAll('[data-confirm-cancel]').forEach((btn) => {
        btn.addEventListener('click', closeConfirmDialog);
    });
    confirmDialog?.addEventListener('click', (e) => {
        if (e.target === confirmDialog) closeConfirmDialog();
    });
    confirmAcceptBtn?.addEventListener('click', () => {
        const targetForm = pendingConfirmForm;
        if (!targetForm) return;
        const loadText = targetForm.dataset.loadingText || 'Memproses...';
        confirmAcceptBtn.disabled = true;
        confirmAcceptBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>${loadText}</span>`;
        targetForm.dataset.confirmed = '1';
        pendingConfirmForm = null;
        if (typeof targetForm.requestSubmit === 'function') {
            targetForm.requestSubmit();
        } else {
            targetForm.submit();
        }
    });

    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const confirmMsg = form.dataset.confirm;
            if (confirmMsg && form.dataset.confirmed !== '1') {
                e.preventDefault();
                if (!confirmDialog) return;
                pendingConfirmForm = form;
                if (confirmTitle) confirmTitle.textContent = confirmMsg;
                if (confirmMessage) confirmMessage.textContent = form.dataset.confirmDesc || 'Tindakan ini tidak dapat dibatalkan.';
                if (confirmAcceptBtn) {
                    confirmAcceptBtn.disabled = false;
                    confirmAcceptBtn.innerHTML = `<span>${form.dataset.confirmBtn || 'Ya, Lanjutkan'}</span>`;
                }
                if (typeof confirmDialog.showModal === 'function') {
                    confirmDialog.showModal();
                } else {
                    confirmDialog.setAttribute('open', '');
                }
                return;
            }
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) {
                e.preventDefault();
                return;
            }
            const label = form.dataset.loadingText || 'Memproses...';
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>${label}</span>`;
        });
    });
})();
</script>
</body>
</html>
