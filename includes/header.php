<?php
/**
 * UMBRELLA CORP – ZOMBIE SURVIVAL GEAR
 * Shared Header Include
 * ICT600 Individual Assignment
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | UMBRELLA CORP' : 'UMBRELLA CORP SURVIVAL'; ?></title>

  <!-- Google Fonts preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <!-- External CSS -->
  <link rel="stylesheet" href="css/style.css" />

  <!-- Favicon (inline SVG as data URI) -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%23cc0000'/><circle cx='50' cy='50' r='30' fill='%23080808'/><path d='M50 2 L50 98 M2 50 L98 50' stroke='%23cc0000' stroke-width='8'/></svg>" />
</head>
<body>

<!-- ╔══ HEADER ══════════════════════════════════════════════╗ -->
<header>
  <div class="header-inner">

    <!-- Logo -->
    <a href="index.php" class="logo">
      <div class="logo-umbrella">
        <!-- Umbrella Corp Inspired SVG Logo -->
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" aria-label="Umbrella Corp Logo">
          <circle cx="50" cy="50" r="48" fill="#cc0000"/>
          <circle cx="50" cy="50" r="30" fill="#080808"/>
          <line x1="50" y1="2"  x2="50" y2="98" stroke="#cc0000" stroke-width="8"/>
          <line x1="2"  y1="50" x2="98" y2="50" stroke="#cc0000" stroke-width="8"/>
          <line x1="15" y1="15" x2="85" y2="85" stroke="#cc0000" stroke-width="8"/>
          <line x1="85" y1="15" x2="15" y2="85" stroke="#cc0000" stroke-width="8"/>
          <circle cx="50" cy="50" r="48" fill="none" stroke="#8b0000" stroke-width="2"/>
        </svg>
      </div>
      <div class="logo-text">
        <span class="brand">UMBRELLA CORP</span>
        <span class="sub">ZOMBIE SURVIVAL GEAR &nbsp;|&nbsp; CLASSIFIED DIVISION</span>
      </div>
    </a>

    <!-- Navigation -->
    <nav aria-label="Main Navigation">
      <a href="index.php">&#8811; Founder Profile</a>
      <a href="kiosk.php">&#8811; Repair Kiosk</a>
    </nav>

    <!-- HUD Status -->
    <span class="status-bar" id="hud-clock">SYS_TIME: --:--:--</span>

  </div>
  <div class="danger-stripe"></div>
</header>
<!-- ╚════════════════════════════════════════════════════════╝ -->
