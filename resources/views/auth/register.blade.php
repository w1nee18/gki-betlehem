<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Pembuatan Akun Jemaat - GKI Betlehem DOK II</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bronze: #7C5832;
            --bronze-dark: #5E4123;
            --bronze-light: #9A7248;
            --linen: #FAF7F2;
            --sand: #F3ECE2;
            --border: #E5DDD2;
            --ink: #1E293B;
            --muted: #64748B;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--linen);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        .reg-shell {
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background:
                radial-gradient(circle at 10% 15%, rgba(124, 88, 50, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 90% 85%, rgba(124, 88, 50, 0.07) 0%, transparent 40%),
                var(--linen);
        }

        .reg-card {
            width: 100%;
            max-width: 1020px;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 22px 48px -16px rgba(60, 42, 24, 0.14);
            display: grid;
            grid-template-columns: 340px 1fr;
            overflow: hidden;
        }

        /* ── Panel Kiri (Identitas & Layanan) ── */
        .reg-brand-panel {
            background: linear-gradient(160deg, #6E4D2B 0%, #8C643E 58%, #A2784E 100%);
            color: #FFFFFF;
            padding: 32px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .reg-brand-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .reg-brand-panel::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            bottom: -65px;
            left: -55px;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            width: fit-content;
        }

        .brand-hero {
            margin: 22px 0;
            position: relative;
            z-index: 1;
        }

        .brand-hero h2 {
            margin: 0 0 10px 0;
            font-size: 1.42rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .brand-hero p {
            margin: 0;
            font-size: 0.85rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        .step-list {
            display: grid;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 11px 12px;
            border-radius: 12px;
        }

        .step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--bronze-dark);
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .step-text strong {
            display: block;
            font-size: 0.81rem;
            margin-bottom: 2px;
        }

        .step-text span {
            display: block;
            font-size: 0.75rem;
            line-height: 1.45;
            color: rgba(255, 255, 255, 0.86);
        }

        /* ── Panel Kanan (Informasi Layanan ke Gereja) ── */
        .reg-form-panel {
            padding: 28px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reg-top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .back-home-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.79rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--linen);
            border: 1px solid var(--border);
            transition: all 0.18s ease;
        }

        .back-home-pill:hover {
            color: var(--bronze);
            border-color: var(--bronze-light);
            background: var(--sand);
        }

        .security-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.73rem;
            font-weight: 600;
            color: var(--bronze-dark);
            background: var(--sand);
            border: 1px solid var(--border);
            padding: 5px 11px;
            border-radius: 999px;
        }

        .reg-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .reg-header img {
            height: 44px;
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
        }

        .reg-header h1 {
            margin: 0 0 3px 0;
            font-size: 1.32rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .reg-header p {
            margin: 0;
            font-size: 0.84rem;
            color: var(--muted);
        }

        .info-banner {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            background: var(--linen);
            border: 1px solid var(--border);
            border-left: 4px solid var(--bronze);
            border-radius: 12px;
            padding: 13px 15px;
            font-size: 0.85rem;
            color: #4E3721;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .info-section {
            background: #FCFAF7;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 16px;
        }

        .info-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bronze);
            margin: 0 0 12px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }

        .guide-list {
            margin: 0;
            padding-left: 18px;
            font-size: 0.84rem;
            color: #334155;
            line-height: 1.65;
        }

        .guide-list li {
            margin-bottom: 8px;
        }

        .guide-list li:last-child {
            margin-bottom: 0;
        }

        .secretariat-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 12px;
        }

        .sec-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 13px;
        }

        .sec-card strong {
            display: block;
            font-size: 0.78rem;
            color: var(--bronze-dark);
            margin-bottom: 3px;
        }

        .sec-card span {
            display: block;
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.45;
        }

        .btn-register {
            width: 100%;
            height: 44px;
            margin-top: 4px;
            background: linear-gradient(135deg, var(--bronze) 0%, var(--bronze-dark) 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 20px -8px rgba(124, 88, 50, 0.55);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-register:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 24px -8px rgba(124, 88, 50, 0.65);
        }

        .login-footer {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #F1F5F9;
            text-align: center;
            font-size: 0.83rem;
            color: var(--muted);
        }

        .login-footer a {
            color: var(--bronze);
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* ── Responsif Tablet & Ponsel ── */
        @media (max-width: 920px) {
            .reg-card {
                grid-template-columns: 1fr;
                max-width: 640px;
            }
            .reg-brand-panel {
                display: none;
            }
            .reg-form-panel {
                padding: 26px 24px;
            }
        }

        @media (max-width: 600px) {
            .reg-shell {
                padding: 14px 12px;
            }
            .reg-form-panel {
                padding: 22px 16px;
            }
            .secretariat-box {
                grid-template-columns: 1fr;
            }
            .reg-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>

<body>
    <main class="reg-shell">
        <div class="reg-card">
            {{-- Panel Kiri: Informasi Alur Layanan --}}
            <section class="reg-brand-panel" aria-hidden="true">
                <div>
                    <div class="brand-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        Informasi Akun Jemaat
                    </div>

                    <div class="brand-hero">
                        <h2>Portal Layanan Jemaat Digital</h2>
                        <p>
                            Akses riwayat keanggotaan, pengajuan sakramen, surat keterangan gereja, serta pendaftaran
                            kegiatan jemaat secara terpadu.
                        </p>
                    </div>
                </div>

                <div class="step-list">
                    <div class="step-item">
                        <span class="step-num">1</span>
                        <div class="step-text">
                            <strong>Datang ke Sekretariat Gereja</strong>
                            <span>Sampaikan permohonan pembuatan akun jemaat kepada petugas Sekretariat PHMJ.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-num">2</span>
                        <div class="step-text">
                            <strong>Verifikasi Data Induk Jemaat</strong>
                            <span>Petugas mencocokkan NIK dan data keanggotaan pada buku induk GKI Betlehem.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-num">3</span>
                        <div class="step-text">
                            <strong>Terima Akun &amp; Mulai Masuk</strong>
                            <span>Setelah akun diterbitkan oleh Sekretaris, Anda dapat langsung login ke portal.</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Panel Kanan: Pemberitahuan Datang ke Gereja --}}
            <section class="reg-form-panel">
                <div class="reg-top-nav">
                    <a href="{{ url('/') }}" class="back-home-pill">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Beranda
                    </a>
                    <span class="security-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        Verifikasi Melalui Sekretariat
                    </span>
                </div>

                <div class="reg-header">
                    <img src="{{ asset('images/2.png') }}" alt="GKI Betlehem">
                    <div>
                        <h1>Informasi Pembuatan Akun Jemaat</h1>
                        <p>GKI Betlehem DOK II Jayapura</p>
                    </div>
                </div>

                <div class="info-banner">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7C5832" stroke-width="2.2" style="flex-shrink:0; margin-top:2px;">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <div>
                        <strong>Pendaftaran Akun Mandiri Ditiadakan:</strong> Untuk menjaga validitas dan keamanan data keanggotaan, pembuatan akun portal jemaat tidak dilakukan secara mandiri. Silakan <strong>datang langsung dan informasikan kepada Sekretariat Gereja (PHMJ)</strong> agar akun Anda dapat dibuatkan dan diaktifkan.
                    </div>
                </div>

                <div class="info-section">
                    <h2 class="info-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                        Hal yang Perlu Disiapkan Saat ke Gereja
                    </h2>

                    <ol class="guide-list">
                        <li>
                            <strong>Data Identitas Jemaat:</strong> Siapkan <strong>NIK (16 digit)</strong>, Nama Lengkap sesuai KTP/data jemaat, serta informasi Wilayah Sektor Anda.
                        </li>
                        <li>
                            <strong>Kontak Aktif untuk Akun:</strong> Informasikan alamat <strong>Email aktif</strong> dan <strong>Nomor Telepon / WhatsApp</strong> yang akan ditautkan ke akun login Anda.
                        </li>
                        <li>
                            <strong>Penerbitan Kredensial:</strong> Petugas Sekretariat PHMJ akan memverifikasi data keanggotaan Anda dan memberikan informasi akun untuk masuk ke sistem.
                        </li>
                    </ol>

                    <div class="secretariat-box">
                        <div class="sec-card">
                            <strong>Lokasi Layanan</strong>
                            <span>Kantor Sekretariat PHMJ GKI Betlehem DOK II Jayapura</span>
                        </div>
                        <div class="sec-card">
                            <strong>Pendampingan Sektor</strong>
                            <span>Dapat juga berkoordinasi melalui Koordinator Sektor masing-masing</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('login') }}" class="btn-register">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    <span>MASUK KE HALAMAN LOGIN</span>
                </a>

                <div class="login-footer">
                    <span>Sudah dibuatkan akun oleh Sekretariat Gereja?</span>
                    <a href="{{ route('login') }}">Masuk di sini →</a>
                </div>
            </section>
        </div>
    </main>
</body>

</html>
