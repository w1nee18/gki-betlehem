<?php
$data = json_decode(file_get_contents('scratch/erd_computed_layout.json'), true);
$tables = $data['tables'];
$relationships = $data['relationships'];
$cleanData = $data['clean_data'];

$canvasW = 2950;
$canvasH = 2100;

function getTableCardAnchor($table, $side = 'center') {
    $x = $table['x'];
    $y = $table['y'];
    $w = $table['w'];
    $h = $table['h'];
    
    switch ($side) {
        case 'top':    return ['x' => $x + ($w / 2), 'y' => $y];
        case 'bottom': return ['x' => $x + ($w / 2), 'y' => $y + $h];
        case 'left':   return ['x' => $x, 'y' => $y + ($h / 2)];
        case 'right':  return ['x' => $x + $w, 'y' => $y + ($h / 2)];
        default:       return ['x' => $x + ($w / 2), 'y' => $y + ($h / 2)];
    }
}

// Custom anchor overrides for optimal non-overlapping lines
$routeOverrides = [
    'users->role' => ['top', 'bottom'],
    'konten->users' => ['right', 'left'],
    'sektor->phmj' => ['right', 'left'],
    'phmj->phmj_jabatan' => ['top', 'bottom'],
    'phmj->jemaat' => ['left', 'top'],
    'jemaat->users' => ['left', 'right'],
    'jemaat->sektor' => ['top', 'bottom'],
    'kebaktian->kategorial' => ['top', 'bottom'],
    'kebaktian->sektor' => ['left', 'bottom'],
    'kebaktian->jemaat' => ['left', 'right'],
    'kebaktian->users' => ['left', 'right'],
    'kebaktian_detail->kebaktian' => ['top', 'bottom'],
    'petugas_kebaktian->phmj' => ['top', 'bottom'],
    'petugas_kebaktian->kebaktian' => ['right', 'left'],
    'keuangan->kategori_keuangan' => ['top', 'bottom'],
    'keuangan->users' => ['right', 'left'],
    'inventaris->kategori_inventaris' => ['top', 'bottom'],
    'inventaris->users' => ['right', 'left'],
    'surat_keterangan->jemaat' => ['top', 'bottom'],
    'surat_keterangan->users' => ['top', 'bottom'],
    'pengajuan_sakramen->jemaat' => ['top', 'bottom'],
    'pengajuan_sakramen->users' => ['left', 'bottom'],
    'detail_pernikahan->pengajuan_sakramen' => ['top', 'bottom'],
    'detail_pemakaman->pengajuan_sakramen' => ['top', 'bottom'],
    'kegiatan->users' => ['top', 'bottom'],
    'pendaftaran_kegiatan->kegiatan' => ['top', 'bottom'],
    'pendaftaran_kegiatan->jemaat' => ['left', 'bottom'],
];

function formatColumnType($type) {
    if (strpos($type, 'enum(') === 0) {
        return 'enum';
    }
    return $type;
}

ob_start();
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 <?= $canvasW ?> <?= $canvasH ?>" width="<?= $canvasW ?>" height="<?= $canvasH ?>" style="background: #090d16; font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;">
  <defs>
    <!-- Background Grid Pattern -->
    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
      <circle cx="20" cy="20" r="1" fill="#1e293b" />
    </pattern>
    
    <!-- Glow filter -->
    <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="0" dy="4" stdDeviation="8" flood-color="#000" flood-opacity="0.6"/>
    </filter>

    <!-- Markers for Crow's Foot & 1:N relations -->
    <marker id="marker-one" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="10" markerHeight="10" orient="auto-start-reverse">
      <circle cx="6" cy="6" r="4" fill="#38bdf8" stroke="#090d16" stroke-width="1.5" />
    </marker>
    <marker id="marker-many" viewBox="0 0 16 16" refX="14" refY="8" markerWidth="12" markerHeight="12" orient="auto-start-reverse">
      <path d="M 2 2 L 14 8 L 2 14 M 14 2 L 14 14" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </marker>
    
    <marker id="marker-one-gold" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="10" markerHeight="10" orient="auto-start-reverse">
      <circle cx="6" cy="6" r="4" fill="#f59e0b" stroke="#090d16" stroke-width="1.5" />
    </marker>
    <marker id="marker-many-gold" viewBox="0 0 16 16" refX="14" refY="8" markerWidth="12" markerHeight="12" orient="auto-start-reverse">
      <path d="M 2 2 L 14 8 L 2 14 M 14 2 L 14 14" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </marker>
    
    <marker id="marker-one-emerald" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="10" markerHeight="10" orient="auto-start-reverse">
      <circle cx="6" cy="6" r="4" fill="#10b981" stroke="#090d16" stroke-width="1.5" />
    </marker>
    <marker id="marker-many-emerald" viewBox="0 0 16 16" refX="14" refY="8" markerWidth="12" markerHeight="12" orient="auto-start-reverse">
      <path d="M 2 2 L 14 8 L 2 14 M 14 2 L 14 14" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </marker>
  </defs>

  <!-- Background -->
  <rect width="100%" height="100%" fill="#090d16" />
  <rect width="100%" height="100%" fill="url(#grid)" />

  <!-- HEADER -->
  <g id="diagram-header" transform="translate(80, 40)">
    <rect x="0" y="0" width="<?= $canvasW - 160 ?>" height="78" rx="12" fill="#131b2e" stroke="#1e293b" stroke-width="1.5" filter="url(#glow)"/>
    <text x="35" y="34" fill="#f8fafc" font-size="21" font-weight="800" letter-spacing="1">ENTITY RELATIONSHIP DIAGRAM (ERD) — GKI BETLEHEM DOK II JAYAPURA</text>
    <text x="35" y="59" fill="#94a3b8" font-size="13">Skema Database Relasional Lengkap &amp; Terverifikasi • Sistem Informasi Gereja, Pelayanan Sakramen, Rekomendasi, Administrasi &amp; Kas</text>
    
    <!-- Badges in Header -->
    <g transform="translate(<?= $canvasW - 680 ?>, 23)">
      <rect x="0" y="0" width="150" height="32" rx="16" fill="#1e293b" stroke="#3b82f6" stroke-width="1"/>
      <text x="75" y="21" fill="#60a5fa" font-size="12" font-weight="700" text-anchor="middle">22 ENTITAS AKTIF</text>

      <rect x="165" y="0" width="165" height="32" rx="16" fill="#1e293b" stroke="#10b981" stroke-width="1"/>
      <text x="247" y="21" fill="#34d399" font-size="12" font-weight="700" text-anchor="middle">27 RELASI LENGKAP</text>

      <rect x="345" y="0" width="135" height="32" rx="16" fill="#1e293b" stroke="#f59e0b" stroke-width="1"/>
      <text x="412" y="21" fill="#fbbf24" font-size="12" font-weight="700" text-anchor="middle">MYSQL INNODB</text>
    </g>
  </g>

  <!-- LEGEND BAR (2 Rows for pristine spacing) -->
  <g id="diagram-legend" transform="translate(80, 130)">
    <rect x="0" y="0" width="<?= $canvasW - 160 ?>" height="64" rx="10" fill="#0f172a" stroke="#1e293b" stroke-width="1"/>
    
    <!-- Row 1: Keys & Relation Notation -->
    <g transform="translate(30, 24)" font-size="12" fill="#cbd5e1">
      <circle cx="8" cy="-4" r="5" fill="#f59e0b" />
      <text x="20" y="0" font-weight="700" fill="#fbbf24">PK: Primary Key</text>

      <circle cx="160" cy="-4" r="5" fill="#38bdf8" />
      <text x="172" y="0" font-weight="700" fill="#38bdf8">FK: Foreign Key</text>

      <line x1="300" y1="-4" x2="330" y2="-4" stroke="#38bdf8" stroke-width="2" marker-start="url(#marker-many)" marker-end="url(#marker-one)"/>
      <text x="342" y="0" fill="#94a3b8">Relasi One-to-Many (1 : N / Crow's Foot)</text>
    </g>

    <!-- Row 2: Color Module Categories -->
    <g transform="translate(30, 48)" font-size="11.5" fill="#94a3b8">
      <rect x="0" y="-9" width="12" height="12" rx="2" fill="#3b82f6"/>
      <text x="18" y="1" fill="#cbd5e1">User &amp; Akses</text>

      <rect x="140" y="-9" width="12" height="12" rx="2" fill="#14b8a6"/>
      <text x="158" y="1" fill="#cbd5e1">Jemaat (Core) &amp; Wilayah</text>

      <rect x="340" y="-9" width="12" height="12" rx="2" fill="#8b5cf6"/>
      <text x="358" y="1" fill="#cbd5e1">PHMJ / Pelayan</text>

      <rect x="500" y="-9" width="12" height="12" rx="2" fill="#0284c7"/>
      <text x="518" y="1" fill="#cbd5e1">Ibadah &amp; Kategorial</text>

      <rect x="680" y="-9" width="12" height="12" rx="2" fill="#10b981"/>
      <text x="698" y="1" fill="#cbd5e1">Sakramen</text>

      <rect x="800" y="-9" width="12" height="12" rx="2" fill="#f97316"/>
      <text x="818" y="1" fill="#cbd5e1">Kegiatan Gereja</text>

      <rect x="955" y="-9" width="12" height="12" rx="2" fill="#f43f5e"/>
      <text x="973" y="1" fill="#cbd5e1">Layanan Surat</text>

      <rect x="1090" y="-9" width="12" height="12" rx="2" fill="#eab308"/>
      <text x="1108" y="1" fill="#cbd5e1">Keuangan</text>

      <rect x="1205" y="-9" width="12" height="12" rx="2" fill="#ec4899"/>
      <text x="1223" y="1" fill="#cbd5e1">Inventaris &amp; Aset</text>

      <rect x="1365" y="-9" width="12" height="12" rx="2" fill="#64748b"/>
      <text x="1383" y="1" fill="#cbd5e1">Publikasi &amp; Konten</text>
    </g>
  </g>

  <!-- RELATIONSHIP LINES -->
  <g id="relationship-lines">
    <?php
    foreach ($relationships as $rel) {
        $fromT = $rel['from_table'];
        $toT = $rel['to_table'];
        $key = "$fromT->$toT";

        $sides = $routeOverrides[$key] ?? ['center', 'center'];
        $fromPt = getTableCardAnchor($tables[$fromT], $sides[0]);
        $toPt = getTableCardAnchor($tables[$toT], $sides[1]);

        $x1 = $fromPt['x'];
        $y1 = $fromPt['y'];
        $x2 = $toPt['x'];
        $y2 = $toPt['y'];

        // Choose marker color
        $strokeColor = "#38bdf8";
        $markerOne = "url(#marker-one)";
        $markerMany = "url(#marker-many)";
        
        if (in_array($fromT, ['keuangan', 'kategori_keuangan'])) {
            $strokeColor = "#eab308";
            $markerOne = "url(#marker-one-gold)";
            $markerMany = "url(#marker-many-gold)";
        } elseif (in_array($fromT, ['pengajuan_sakramen', 'detail_pernikahan', 'detail_pemakaman'])) {
            $strokeColor = "#10b981";
            $markerOne = "url(#marker-one-emerald)";
            $markerMany = "url(#marker-many-emerald)";
        }

        $dx = abs($x2 - $x1);
        $dy = abs($y2 - $y1);
        
        if ($sides[0] === 'top' && $sides[1] === 'bottom') {
            $path = "M $x1 $y1 C $x1 " . ($y1 - $dy * 0.45) . ", $x2 " . ($y2 + $dy * 0.45) . ", $x2 $y2";
        } elseif ($sides[0] === 'bottom' && $sides[1] === 'top') {
            $path = "M $x1 $y1 C $x1 " . ($y1 + $dy * 0.45) . ", $x2 " . ($y2 - $dy * 0.45) . ", $x2 $y2";
        } elseif ($sides[0] === 'left' && $sides[1] === 'right') {
            $path = "M $x1 $y1 C " . ($x1 - $dx * 0.45) . " $y1, " . ($x2 + $dx * 0.45) . " $y2, $x2 $y2";
        } elseif ($sides[0] === 'right' && $sides[1] === 'left') {
            $path = "M $x1 $y1 C " . ($x1 + $dx * 0.45) . " $y1, " . ($x2 - $dx * 0.45) . " $y2, $x2 $y2";
        } else {
            $cx1 = $x1 + ($x2 - $x1) * 0.3;
            $cy1 = $y1;
            $cx2 = $x1 + ($x2 - $x1) * 0.7;
            $cy2 = $y2;
            $path = "M $x1 $y1 C $cx1 $cy1, $cx2 $cy2, $x2 $y2";
        }
    ?>
      <path d="<?= $path ?>" 
            fill="none" 
            stroke="<?= $strokeColor ?>" 
            stroke-width="2" 
            stroke-opacity="0.85" 
            marker-start="<?= $markerMany ?>" 
            marker-end="<?= $markerOne ?>" />
    <?php } ?>
  </g>

  <!-- TABLE CARDS -->
  <g id="table-cards">
    <?php foreach ($tables as $tKey => $t): 
        $cols = $cleanData[$tKey]['columns'] ?? [];
        $headerColor = $t['color'];
        $headerBg = $t['bg_header'];
        $x = $t['x'];
        $y = $t['y'];
        $w = $t['w'];
        $h = $t['h'];
    ?>
    <g class="table-card" transform="translate(<?= $x ?>, <?= $y ?>)" filter="url(#glow)">
      <!-- Main Card Container -->
      <rect x="0" y="0" width="<?= $w ?>" height="<?= $h ?>" rx="8" fill="#111827" stroke="<?= $headerColor ?>" stroke-width="1.8" />
      
      <!-- Card Header -->
      <path d="M 0 8 Q 0 0 8 0 L <?= $w - 8 ?> 0 Q <?= $w ?> 0 <?= $w ?> 8 L <?= $w ?> 40 L 0 40 Z" fill="<?= $headerBg ?>" />
      <text x="14" y="25" fill="#ffffff" font-size="14" font-weight="700" letter-spacing="0.5"><?= htmlspecialchars($t['title']) ?></text>
      
      <!-- Category Badge on Header -->
      <g transform="translate(<?= $w - 118 ?>, 10)">
        <rect x="0" y="0" width="106" height="20" rx="4" fill="rgba(0,0,0,0.35)" />
        <text x="53" y="14" fill="#e2e8f0" font-size="9.5" font-weight="600" text-anchor="middle"><?= htmlspecialchars($t['category']) ?></text>
      </g>
      
      <!-- Columns List -->
      <g transform="translate(0, 48)">
        <?php 
        $rowY = 16;
        foreach ($cols as $idx => $c): 
            $isPk = $c['pk'];
            $isFk = $c['fk'];
            $displayType = formatColumnType($c['type']);
            $bgRow = ($idx % 2 === 0) ? 'rgba(255,255,255,0.02)' : 'transparent';
        ?>
        <rect x="2" y="<?= $rowY - 14 ?>" width="<?= $w - 4 ?>" height="22" fill="<?= $bgRow ?>" />
        
        <?php if ($isPk): ?>
          <!-- PK Column -->
          <circle cx="16" cy="<?= $rowY - 3 ?>" r="5" fill="#f59e0b" />
          <text x="16" y="<?= $rowY ?>" font-size="7" font-weight="900" fill="#000" text-anchor="middle">P</text>
          <text x="28" y="<?= $rowY ?>" fill="#fbbf24" font-size="12" font-weight="700"><?= htmlspecialchars($c['name']) ?></text>
          <text x="<?= $w - 14 ?>" y="<?= $rowY ?>" fill="#94a3b8" font-size="10.5" text-anchor="end"><?= htmlspecialchars($displayType) ?></text>
        <?php elseif ($isFk): ?>
          <!-- FK Column -->
          <circle cx="16" cy="<?= $rowY - 3 ?>" r="5" fill="#38bdf8" />
          <text x="16" y="<?= $rowY ?>" font-size="7" font-weight="900" fill="#000" text-anchor="middle">F</text>
          <text x="28" y="<?= $rowY ?>" fill="#38bdf8" font-size="12" font-weight="600"><?= htmlspecialchars($c['name']) ?></text>
          <text x="<?= $w - 14 ?>" y="<?= $rowY ?>" fill="#94a3b8" font-size="10.5" text-anchor="end"><?= htmlspecialchars($displayType) ?></text>
        <?php else: ?>
          <!-- Normal Column -->
          <circle cx="16" cy="<?= $rowY - 3 ?>" r="2.5" fill="#475569" />
          <text x="28" y="<?= $rowY ?>" fill="#e2e8f0" font-size="11.5"><?= htmlspecialchars($c['name']) ?></text>
          <text x="<?= $w - 14 ?>" y="<?= $rowY ?>" fill="#64748b" font-size="10" text-anchor="end"><?= htmlspecialchars($displayType) ?></text>
        <?php endif; ?>
        
        <?php 
            $rowY += 22;
        endforeach; 
        ?>
      </g>
    </g>
    <?php endforeach; ?>
  </g>
</svg>
<?php
$svgContent = ob_get_clean();

file_put_contents('public/images/erd_gki_betlehem.svg', $svgContent);
file_put_contents('scratch/render_erd_canvas.html', $svgContent);
echo "Updated SVG saved successfully!\n";
