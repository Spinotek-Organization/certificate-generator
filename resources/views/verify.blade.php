@php
    $clientName = $clientName ?? config('app.name', 'Portal Sertifikat');
    $clientTagline = $clientTagline ?? 'Portal Verifikasi Sertifikat Resmi';
    $clientWebsiteUrl = $clientWebsiteUrl ?? url('/');
    $inputValue = $certificate ? $certificate->certificate_number : $query;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Verifikasi Sertifikat — {{ $clientName }}</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232563eb'/%3E%3Cpath d='M9.5 16.5l4.2 4.2 8.8-8.9' fill='none' stroke='%23ffffff' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --vp-primary: #2563eb;
            --vp-primary-dark: #1d4ed8;
            --vp-bg: #f1f5f9;
            --vp-surface: #ffffff;
            --vp-border: #e2e8f0;
            --vp-text: #0f172a;
            --vp-muted: #64748b;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100dvh;
            background:
                radial-gradient(circle at 12% 0%, rgba(37, 99, 235, 0.1) 0%, transparent 42%),
                radial-gradient(circle at 88% 8%, rgba(99, 102, 241, 0.09) 0%, transparent 38%),
                var(--vp-bg);
            color: var(--vp-text);
            font: 0.9375rem/1.55 system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }

        .sc-wrap {
            max-width: 68rem;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 3.5rem;
            display: grid;
            gap: 1.25rem;
            overflow-wrap: anywhere;
        }

        /* Single Top Back Action (No Navbar, No Logo) */
        .sc-back-row {
            display: flex;
            align-items: center;
        }
        .sc-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.52rem 1.05rem;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid var(--vp-border);
            color: #334155;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: transform 140ms ease, background-color 140ms ease, border-color 140ms ease, color 140ms ease;
        }
        .sc-back-btn:hover {
            background: #ffffff;
            border-color: #94a3b8;
            color: var(--vp-text);
            transform: translateX(-2px);
        }

        .sc-card {
            background: var(--vp-surface);
            border: 1px solid var(--vp-border);
            border-radius: 1.15rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        /* Vibrant Modern Search Hero Card */
        .sc-search-card {
            position: relative;
            overflow: hidden;
            padding: clamp(1.5rem, 3.5vw, 2.25rem);
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #4f46e5 100%);
            border-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.16);
        }
        .sc-search-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
        }
        .sc-search-card > * { position: relative; z-index: 1; }

        .sc-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.78rem;
            font-weight: 650;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 0.26rem 0.78rem;
            border-radius: 999px;
            margin-bottom: 0.8rem;
        }
        h1 {
            margin: 0 0 0.4rem;
            font-size: clamp(1.45rem, 3.4vw, 1.95rem);
            font-weight: 750;
            color: #ffffff;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }
        .subtitle {
            margin: 0 0 1.35rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            max-width: 42rem;
        }

        .search-form { display: flex; gap: 0.65rem; flex-wrap: wrap; }
        .search-input-wrap { position: relative; flex: 1 1 18rem; }
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.92rem;
            pointer-events: none;
        }
        .search-form input {
            width: 100%;
            padding: 0.78rem 1rem 0.78rem 2.6rem;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 0.65rem;
            font: inherit;
            font-size: 0.94rem;
            background: rgba(255, 255, 255, 0.97);
            color: var(--vp-text);
        }
        .search-form input:focus {
            outline: none;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.28);
        }
        .search-form button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.78rem 1.4rem;
            border: 0;
            border-radius: 0.65rem;
            background: #ffffff;
            color: var(--vp-primary-dark);
            font: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
            transition: background-color 140ms ease, transform 140ms ease;
        }
        .search-form button:hover:not(:disabled) { background: #eff6ff; transform: translateY(-1px); }
        .search-form button:disabled { opacity: 0.75; cursor: wait; }

        /* Verification Result Card */
        .sc-result-card { overflow: hidden; }
        .sc-verify-banner {
            padding: 1.15rem clamp(1.25rem, 3.5vw, 1.85rem);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--vp-border);
        }
        .sc-verify-banner.is-valid {
            background: linear-gradient(90deg, #ecfdf5 0%, #f0fdfa 100%);
            border-bottom-color: #bbf7d0;
        }
        .sc-verify-banner.is-revoked {
            background: linear-gradient(90deg, #fef2f2 0%, #fff1f2 100%);
            border-bottom-color: #fecaca;
        }
        .sc-banner-left { display: flex; align-items: center; gap: 0.9rem; }
        .sc-shield {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .is-valid .sc-shield { background: #10b981; color: #ffffff; box-shadow: 0 6px 14px rgba(16, 185, 129, 0.28); }
        .is-revoked .sc-shield { background: #ef4444; color: #ffffff; box-shadow: 0 6px 14px rgba(239, 68, 68, 0.25); }
        .sc-banner-title { font-weight: 750; font-size: 1.06rem; color: var(--vp-text); }
        .sc-banner-sub { font-size: 0.84rem; color: #475569; }

        .sc-badges { display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.78rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .status-valid { color: #065f46; background: #d1fae5; border: 1px solid #a7f3d0; }
        .status-revoked { color: #991b1b; background: #fee2e2; border: 1px solid #fecaca; }
        .category-pill { color: #1d4ed8; background: #eff6ff; border: 1px solid #bfdbfe; }

        /* 2-Column Showcase: Preview + Details */
        .sc-result-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 0;
        }
        .sc-preview-pane {
            background-color: #eef2f7;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 16px 16px;
            padding: 1.5rem;
            border-right: 1px solid var(--vp-border);
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            align-items: center;
            justify-content: center;
        }
        .sc-cert-frame-wrap {
            width: 100%;
            cursor: zoom-in;
        }
        .sc-cert-sheet {
            position: relative;
            width: 100%;
            border-radius: 0.35rem;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16), 0 2px 6px rgba(15, 23, 42, 0.08);
            container-type: inline-size;
        }
        .sc-cert-bg, .sc-cert-frame, .sc-cert-nodes {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .sc-cert-bg { object-fit: fill; display: block; }
        .sc-cert-frame { pointer-events: none; }
        .sc-cert-frame-part { position: absolute; }
        .sc-cert-node {
            position: absolute;
            overflow: hidden;
            overflow-wrap: break-word;
            white-space: normal;
            line-height: 1.15;
            user-select: none;
        }
        .sc-cert-node.is-qr,
        .sc-cert-node.is-img {
            font-size: 0;
            line-height: 0;
        }
        .sc-cert-node.is-qr img,
        .sc-cert-node.is-img img {
            display: block;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            object-fit: contain;
        }
        .sc-cert-watermark {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            background: rgba(254, 242, 242, 0.45);
            z-index: 10;
            pointer-events: none;
        }
        .sc-cert-watermark span {
            transform: rotate(-18deg);
            font-size: 6cqw;
            font-weight: 800;
            letter-spacing: 0.12em;
            color: rgba(185, 28, 28, 0.72);
            border: 0.6cqw solid rgba(185, 28, 28, 0.68);
            padding: 0.8cqw 2.4cqw;
            border-radius: 1cqw;
            background: rgba(255, 255, 255, 0.85);
        }

        .sc-preview-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .sc-preview-caption { font-size: 0.8rem; color: var(--vp-muted); display: inline-flex; align-items: center; gap: 0.35rem; }
        .sc-zoom-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.44rem 0.9rem;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 140ms ease, border-color 140ms ease;
        }
        .sc-zoom-btn:hover { background: #f8fafc; border-color: var(--vp-primary); color: var(--vp-primary); }

        .sc-details-pane {
            padding: 1.5rem clamp(1.25rem, 3vw, 1.75rem);
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .sc-recipient-box {
            padding-bottom: 1.15rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .sc-label { font-size: 0.75rem; font-weight: 700; color: var(--vp-muted); text-transform: uppercase; letter-spacing: 0.05em; }
        .sc-recipient-name {
            margin: 0.28rem 0 0.4rem;
            font-size: clamp(1.35rem, 2.8vw, 1.75rem);
            font-weight: 750;
            color: var(--vp-text);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .sc-activity { font-size: 0.98rem; font-weight: 550; color: #334155; }

        .sc-meta-list { display: grid; gap: 0.95rem; }
        .sc-meta-row { display: flex; align-items: flex-start; gap: 0.75rem; }
        .sc-meta-icon {
            width: 2.15rem;
            height: 2.15rem;
            border-radius: 0.6rem;
            background: #eff6ff;
            color: var(--vp-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }
        .sc-meta-val { font-size: 0.94rem; font-weight: 600; color: var(--vp-text); margin-top: 0.12rem; }
        code {
            background: #f1f5f9;
            color: var(--vp-text);
            padding: 0.18rem 0.5rem;
            border-radius: 0.38rem;
            font-size: 0.86rem;
            font-weight: 650;
            display: inline-block;
        }

        .sc-revoke-note {
            padding: 0.9rem 1rem;
            border-radius: 0.65rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 0.88rem;
        }

        .not-found {
            padding: 1.25rem 1.4rem;
            border-radius: 0.95rem;
            background: #ffffff;
            border: 1px solid #fecaca;
            color: #991b1b;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            font-weight: 550;
        }
        .not-found i { font-size: 1.25rem; color: #ef4444; flex-shrink: 0; }

        /* Friendly Guide Strip on Initial State */
        .sc-guide-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
        .sc-guide-card {
            padding: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
        }
        .sc-guide-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
        .sc-guide-icon.blue { background: #eff6ff; color: #2563eb; }
        .sc-guide-icon.indigo { background: #eef2ff; color: #4f46e5; }
        .sc-guide-icon.green { background: #ecfdf5; color: #059669; }
        .sc-guide-title { font-size: 0.94rem; font-weight: 700; color: var(--vp-text); margin-bottom: 0.25rem; }
        .sc-guide-desc { font-size: 0.84rem; color: var(--vp-muted); line-height: 1.48; }

        /* Lightbox Modal for Certificate Preview */
        dialog.sc-zoom-modal {
            border: 1px solid var(--vp-border);
            border-radius: 1rem;
            padding: 0;
            width: min(95vw, 64rem);
            background: #ffffff;
            color: var(--vp-text);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        }
        dialog.sc-zoom-modal::backdrop {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
        }
        .sc-zoom-head {
            padding: 0.95rem 1.25rem;
            border-bottom: 1px solid var(--vp-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .sc-zoom-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
        .sc-zoom-close {
            border: 0;
            background: #f1f5f9;
            color: #475569;
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sc-zoom-close:hover { background: #e2e8f0; color: var(--vp-text); }
        .sc-zoom-body {
            padding: 1.25rem;
            background: #eef2f7;
        }

        .sc-foot {
            text-align: center;
            color: var(--vp-muted);
            font-size: 0.82rem;
            padding-top: 0.35rem;
        }

        @media (max-width: 56rem) {
            .sc-result-grid { grid-template-columns: 1fr; }
            .sc-preview-pane { border-right: 0; border-bottom: 1px solid var(--vp-border); }
            .sc-guide-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main class="sc-wrap">
    <div class="sc-back-row">
        <a href="{{ $clientWebsiteUrl }}" class="sc-back-btn">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>Kembali</span>
        </a>
    </div>

    <section class="sc-card sc-search-card">
        <span class="sc-eyebrow">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            <span>{{ $clientTagline }}</span>
        </span>
        <h1>Cek Keaslian Sertifikat</h1>
        <p class="subtitle">Pastikan keabsahan sertifikat resmi yang diterbitkan oleh <strong>{{ $clientName }}</strong> dengan memasukkan nomor sertifikat yang tertera pada dokumen.</p>

        <form method="GET" action="{{ route('spinotek.certificates.verify.index') }}" class="search-form" data-verify-form>
            <div class="search-input-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon" aria-hidden="true"></i>
                <input type="text" name="q" value="{{ $inputValue }}" placeholder="Masukkan nomor sertifikat (mis. CERT/EVT/2026/00001)" aria-label="Nomor sertifikat" required>
            </div>
            <button type="submit">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Cek Sertifikat</span>
            </button>
        </form>
    </section>

    @if ($searched && $certificate)
        <section class="sc-card sc-result-card">
            <div @class(['sc-verify-banner', 'is-valid' => $certificate->isValid(), 'is-revoked' => $certificate->isRevoked()])>
                <div class="sc-banner-left">
                    <span class="sc-shield" aria-hidden="true">
                        <i class="fa-solid {{ $certificate->isValid() ? 'fa-shield-check fa-circle-check' : 'fa-ban' }}"></i>
                    </span>
                    <div>
                        <div class="sc-banner-title">
                            {{ $certificate->isValid() ? 'Sertifikat Terverifikasi & Sah' : 'Sertifikat Telah Dicabut' }}
                        </div>
                        <div class="sc-banner-sub">
                            Tercatat resmi pada sistem verifikasi {{ $clientName }}
                        </div>
                    </div>
                </div>
                <div class="sc-badges">
                    <span @class(['badge', 'status-valid' => $certificate->isValid(), 'status-revoked' => $certificate->isRevoked()])>
                        <i class="fa-solid {{ $certificate->isValid() ? 'fa-check' : 'fa-xmark' }}" aria-hidden="true"></i>
                        <span>{{ $certificate->status }}</span>
                    </span>
                    <span class="badge category-pill">{{ $certificate->categoryLabel() }}</span>
                </div>
            </div>

            <div class="sc-result-grid">
                @if (! empty($preview))
                    <div class="sc-preview-pane">
                        <div class="sc-cert-frame-wrap" data-open-cert-zoom title="Klik untuk memperbesar preview sertifikat">
                            @include('spinotek-certificates::partials.certificate-sheet', [
                                'preview' => $preview,
                                'revoked' => $certificate->isRevoked(),
                            ])
                        </div>
                        <div class="sc-preview-actions">
                            <span class="sc-preview-caption">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                <span>Preview Dokumen Sertifikat</span>
                            </span>
                            <button type="button" class="sc-zoom-btn" data-open-cert-zoom>
                                <i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i>
                                <span>Perbesar Preview</span>
                            </button>
                        </div>
                    </div>
                @endif

                <div class="sc-details-pane">
                    <div class="sc-recipient-box">
                        <div class="sc-label">Diberikan Kepada</div>
                        <div class="sc-recipient-name">{{ $certificate->participant_name }}</div>
                        <div class="sc-activity">{{ $certificate->activity_title }}</div>
                    </div>

                    <div class="sc-meta-list">
                        <div class="sc-meta-row">
                            <span class="sc-meta-icon" aria-hidden="true"><i class="fa-solid fa-hashtag"></i></span>
                            <div>
                                <div class="sc-label">Nomor Sertifikat</div>
                                <div class="sc-meta-val"><code>{{ $certificate->certificate_number }}</code></div>
                            </div>
                        </div>

                        <div class="sc-meta-row">
                            <span class="sc-meta-icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                            <div>
                                <div class="sc-label">Penerbit</div>
                                <div class="sc-meta-val">{{ $certificate->issuer }}</div>
                            </div>
                        </div>

                        <div class="sc-meta-row">
                            <span class="sc-meta-icon" aria-hidden="true"><i class="fa-regular fa-calendar-check"></i></span>
                            <div>
                                <div class="sc-label">Tanggal Terbit</div>
                                <div class="sc-meta-val">{{ $certificate->issued_date?->format('d M Y') ?? $certificate->issued_date }}</div>
                            </div>
                        </div>

                        @foreach ($publicVariableLabels as $key => $label)
                            @if (! empty($certificate->variables[$key]))
                                <div class="sc-meta-row">
                                    <span class="sc-meta-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
                                    <div>
                                        <div class="sc-label">{{ $label }}</div>
                                        <div class="sc-meta-val">{{ $certificate->variables[$key] }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if ($certificate->isRevoked() && $certificate->revoked_reason)
                        <div class="sc-revoke-note">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                            <strong>Alasan Pencabutan:</strong> {{ $certificate->revoked_reason }}
                        </div>
                    @endif
                </div>
            </div>
        </section>

        @if (! empty($preview))
            <dialog id="preview-cert-modal" class="sc-zoom-modal" aria-labelledby="zoom-modal-title">
                <div class="sc-zoom-head">
                    <h2 id="zoom-modal-title">{{ $certificate->participant_name }} — {{ $certificate->certificate_number }}</h2>
                    <button type="button" class="sc-zoom-close" data-close-cert-zoom aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="sc-zoom-body">
                    @include('spinotek-certificates::partials.certificate-sheet', [
                        'preview' => $preview,
                        'revoked' => $certificate->isRevoked(),
                    ])
                </div>
            </dialog>
        @endif
    @elseif ($searched)
        <section class="not-found">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <div>
                Sertifikat dengan nomor <strong>{{ $query }}</strong> tidak ditemukan. Periksa kembali nomor yang tertera pada dokumen Anda.
            </div>
        </section>
    @else
        <section class="sc-guide-grid" aria-label="Cara verifikasi">
            <article class="sc-card sc-guide-card">
                <span class="sc-guide-icon blue" aria-hidden="true"><i class="fa-solid fa-keyboard"></i></span>
                <div>
                    <div class="sc-guide-title">Masukkan Nomor Sertifikat</div>
                    <div class="sc-guide-desc">Ketik nomor resmi yang tercetak pada dokumen sertifikat lalu klik Cek Sertifikat.</div>
                </div>
            </article>
            <article class="sc-card sc-guide-card">
                <span class="sc-guide-icon indigo" aria-hidden="true"><i class="fa-solid fa-qrcode"></i></span>
                <div>
                    <div class="sc-guide-title">Pindai QR Code</div>
                    <div class="sc-guide-desc">Arahkan kamera ponsel ke QR Code pada sertifikat untuk langsung membuka hasil validasi.</div>
                </div>
            </article>
            <article class="sc-card sc-guide-card">
                <span class="sc-guide-icon green" aria-hidden="true"><i class="fa-solid fa-award"></i></span>
                <div>
                    <div class="sc-guide-title">Cocokkan Preview &amp; Data</div>
                    <div class="sc-guide-desc">Bandingkan preview sertifikat beserta nama penerima, program, dan tanggal terbitnya.</div>
                </div>
            </article>
        </section>
    @endif

    <footer class="sc-foot">
        Verifikasi sertifikat digital resmi &copy; {{ date('Y') }} {{ $clientName }}
    </footer>
</main>

<script>
(() => {
    const form = document.querySelector('[data-verify-form]');
    form?.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>Memeriksa...</span>';
    });

    const zoomModal = document.getElementById('preview-cert-modal');
    document.querySelectorAll('[data-open-cert-zoom]').forEach((el) => {
        el.addEventListener('click', () => {
            if (!zoomModal) return;
            if (typeof zoomModal.showModal === 'function') {
                zoomModal.showModal();
            } else {
                zoomModal.setAttribute('open', '');
            }
        });
    });
    document.querySelectorAll('[data-close-cert-zoom]').forEach((btn) => {
        btn.addEventListener('click', () => zoomModal?.close?.());
    });
    zoomModal?.addEventListener('click', (e) => {
        if (e.target === zoomModal) zoomModal.close?.();
    });
})();
</script>
</body>
</html>
