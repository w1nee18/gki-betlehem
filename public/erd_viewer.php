<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entity Relationship Diagram (ERD) — GKI Betlehem Dok II Jayapura</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #090d16;
            color: #f8fafc;
            overflow: hidden;
            height: 100vh;
            width: 100vw;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation Bar */
        .topbar {
            height: 60px;
            background: #0f172a;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 100;
            flex-shrink: 0;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-logo {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #1e3a8a;
            color: #60a5fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }
        .topbar-title h1 {
            font-size: 15px;
            font-weight: 700;
            color: #f1f5f9;
        }
        .topbar-title p {
            font-size: 11px;
            color: #94a3b8;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .btn-outline {
            background: #1e293b;
            color: #cbd5e1;
            border-color: #334155;
        }
        .btn-outline:hover {
            background: #334155;
            color: #fff;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* Canvas Viewport */
        .viewport {
            flex: 1;
            position: relative;
            overflow: hidden;
            cursor: grab;
            background: #090d16;
        }
        .viewport:active {
            cursor: grabbing;
        }

        #erd-container {
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: 0 0;
            user-select: none;
        }

        #erd-svg {
            display: block;
            width: 2950px;
            height: 2100px;
        }

        /* Floating Controls */
        .controls {
            position: absolute;
            bottom: 24px;
            right: 24px;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid #334155;
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 4px;
            gap: 4px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            z-index: 90;
        }
        .ctrl-btn {
            background: transparent;
            border: none;
            color: #cbd5e1;
            width: 34px;
            height: 34px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            transition: background 0.15s, color 0.15s;
        }
        .ctrl-btn:hover {
            background: #334155;
            color: #fff;
        }
        .zoom-text {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            padding: 0 8px;
            min-width: 50px;
            text-align: center;
        }

        /* Info Toast */
        .info-pill {
            position: absolute;
            bottom: 24px;
            left: 24px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #1e293b;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 90;
        }
        .info-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-logo">GKI</div>
            <div class="topbar-title">
                <h1>Entity Relationship Diagram (ERD) — GKI Betlehem Dok II Jayapura</h1>
                <p>22 Entitas Aktif • 27 Relasi Terintegrasi • Skema Database Terverifikasi</p>
            </div>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-outline" onclick="resetZoom()">Pusatkan Diagram</button>
            <a class="btn btn-outline" href="/images/erd_gki_betlehem.svg" download="ERD_GKI_Betlehem.svg">Unduh SVG</a>
            <a class="btn btn-primary" href="/images/erd_gki_betlehem.png" download="ERD_GKI_Betlehem.png">Unduh Gambar PNG</a>
        </div>
    </div>

    <div class="viewport" id="viewport">
        <div id="erd-container">
            <!-- EMBED SVG DIRECTLY -->
            <?php readfile('public/images/erd_gki_betlehem.svg'); ?>
        </div>

        <div class="info-pill">
            <span class="info-dot"></span>
            <span>Gunakan Scroll Mouse untuk Zoom in/out, Klik & Geser untuk Menggeser Diagram</span>
        </div>

        <div class="controls">
            <button class="ctrl-btn" onclick="zoomIn()" title="Perbesar">+</button>
            <span class="zoom-text" id="zoom-val">100%</span>
            <button class="ctrl-btn" onclick="zoomOut()" title="Perkecil">−</button>
            <button class="ctrl-btn" onclick="resetZoom()" title="Reset">⟲</button>
        </div>
    </div>

    <script>
        const container = document.getElementById('erd-container');
        const viewport = document.getElementById('viewport');
        const zoomVal = document.getElementById('zoom-val');

        let scale = 0.55;
        let posX = 40;
        let posY = 20;
        let isDragging = false;
        let startX = 0;
        let startY = 0;

        function updateTransform() {
            container.style.transform = `translate(${posX}px, ${posY}px) scale(${scale})`;
            zoomVal.textContent = Math.round(scale * 100) + '%';
        }

        // Fit initial view
        function resetZoom() {
            const vpW = viewport.clientWidth;
            const vpH = viewport.clientHeight;
            const svgW = 2950;
            const svgH = 2100;
            
            scale = Math.min(vpW / svgW, vpH / svgH) * 0.95;
            posX = (vpW - (svgW * scale)) / 2;
            posY = (vpH - (svgH * scale)) / 2;
            updateTransform();
        }

        function zoomIn() {
            scale = Math.min(scale * 1.2, 2.5);
            updateTransform();
        }

        function zoomOut() {
            scale = Math.max(scale / 1.2, 0.2);
            updateTransform();
        }

        // Mouse drag pan
        viewport.addEventListener('mousedown', (e) => {
            if (e.target.closest('.controls') || e.target.closest('.info-pill')) return;
            isDragging = true;
            startX = e.clientX - posX;
            startY = e.clientY - posY;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            posX = e.clientX - startX;
            posY = e.clientY - startY;
            updateTransform();
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        // Wheel zoom
        viewport.addEventListener('wheel', (e) => {
            e.preventDefault();
            const rect = viewport.getBoundingClientRect();
            const mouseX = e.clientX - rect.left;
            const mouseY = e.clientY - rect.top;

            const zoomFactor = e.deltaY < 0 ? 1.12 : 0.89;
            const newScale = Math.min(Math.max(scale * zoomFactor, 0.2), 2.5);

            // Zoom around mouse pointer
            posX = mouseX - (mouseX - posX) * (newScale / scale);
            posY = mouseY - (mouseY - posY) * (newScale / scale);
            scale = newScale;

            updateTransform();
        }, { passive: false });

        window.addEventListener('load', () => {
            resetZoom();
        });
        window.addEventListener('resize', () => {
            resetZoom();
        });
    </script>
</body>
</html>
