<?php
/**
 * UMBRELLA CORP – ZOMBIE SURVIVAL GEAR
 * PAGE 1: Founder / Lead Developer Profile
 * ICT600 Individual Assignment
 *
 * Student : Muhammad Alif Husaini Bin Suhairi
 * Matric  : 2024973967
 * Group   : ICT600 – RCDCS2405B
 */

$pageTitle = "Founder Profile";
require_once 'includes/header.php';
?>

<!-- ╔══ MAIN ═════════════════════════════════════════════════╗ -->
<main>

  <!-- Hero -->
  <section class="page-hero" aria-label="Page Title">
    <span class="hero-tag">PERSONNEL FILE &nbsp;–&nbsp; CLEARANCE LEVEL 4</span>
    <h1 class="page-title glitch" data-text="FOUNDER PROFILE">
      FOUNDER <span class="accent">PROFILE</span>
    </h1>
    <p class="page-subtitle">
      UMBRELLA CORP SURVIVAL DIVISION &nbsp;|&nbsp; LEAD ARCHITECT &amp; KIOSK DEVELOPER
    </p>
  </section>

  <!-- Profile Grid -->
  <section class="profile-grid" aria-label="Founder Information">

    <!-- ── Left: ID Card ──────────────────────────────────── -->
    <div class="profile-card" aria-label="Identification Card">
      <span class="id-tag">// IDENTIFICATION CARD – UC-0076</span>

      <!-- Photo -->
      <div class="profile-photo-wrap">
        <!--
          ====================================================
          HOW TO ADD YOUR PHOTO:
          1. Create a folder called "images" in your project root.
          2. Copy your photo into that folder and name it photo.jpg
             (or photo.png / photo.jpeg — just match the src below).
          3. Delete the placeholder div below.
          4. Uncomment the <img> tag below.

          Your folder structure should look like:
          zombie-survival/
          ├── images/
          │   └── photo.jpg   ← your photo here
          ├── css/
          ├── js/
          ├── index.php
          ...
          ====================================================
        -->


          <img src="images/h1.png"
               alt="Profile photo of Muhammad Alif Husaini Bin Suhairi"
               class="profile-photo" />
        
      </div>

      <!-- Name -->
      <h2 class="profile-name">MUHAMMAD ALIF HUSAINI BIN SUHAIRI</h2>

      <!-- Metadata -->
      <ul class="profile-meta" aria-label="Student Details">
        <li>
          <span class="key">Matric No.</span>
          <span class="val">2024973967</span>
        </li>
        <li>
          <span class="key">Class Group</span>
          <span class="val">RCDCS2405B</span>
        </li>
        <li>
          <span class="key">Programme</span>
          <span class="val">ICT600</span>
        </li>
        <li>
          <span class="key">Role</span>
          <span class="val">Lead Developer</span>
        </li>
        <li>
          <span class="key">Division</span>
          <span class="val">Survival Systems</span>
        </li>
        <li>
          <span class="key">Clearance</span>
          <span class="val">ALPHA-RED</span>
        </li>
        <li>
          <span class="key">Status</span>
          <span class="val">ACTIVE</span>
        </li>
      </ul>
    </div>
    <!-- ── End ID Card ────────────────────────────────────── -->

    <!-- ── Right: Info Panels ─────────────────────────────── -->
    <div class="info-stack">

      <!-- Mission Pitch -->
      <div class="info-panel" aria-label="Mission Statement">
        <p class="panel-label">// MISSION BRIEFING</p>
        <h3 class="panel-heading">ABOUT UMBRELLA CORP SURVIVAL</h3>
        <p class="panel-text">
          In a world overrun by the undead, survival is not luck — it is
          <strong>engineering</strong>. Umbrella Corp Survival is the premier
          post-apocalyptic gear repair and procurement kiosk, designed to keep
          humanity's last defenders operational. Our proprietary
          <strong>Repair Quote Generator</strong> calculates precise restoration
          costs for any field equipment — from decades-old firearms to heavily
          damaged tactical armour — ensuring survivors never face the hordes
          unprepared.
        </p>
        <p class="panel-text" style="margin-top: 1rem;">
          Built on the ashes of Raccoon City, this platform bridges
          <strong>cutting-edge web technology</strong> and frontline survival
          logistics. No bureaucracy. No delays. Just results.
        </p>
      </div>

      <!-- Developer Info -->
      <div class="info-panel" aria-label="Developer Information">
        <p class="panel-label">// DEVELOPER INTEL</p>
        <h3 class="panel-heading">FIELD COMMANDER DETAILS</h3>
        <p class="panel-text">
          <strong>Muhammad Alif Husaini Bin Suhairi</strong> is the lead architect
          behind the Umbrella Corp Survival Kiosk — a classified web platform built
          using <strong>HTML5, CSS3, JavaScript</strong>, and <strong>PHP 8</strong>.
          Operating under clearance level ALPHA-RED, this developer engineered the
          full-stack system from the ground up, integrating real-time client-side
          validation, server-side processing, and encrypted session management to
          ensure <strong>zero data leakage</strong> in hostile environments.
        </p>
      </div>

      <!-- Stats -->
      <div class="info-panel" aria-label="Statistics">
        <p class="panel-label">// OPERATIONAL METRICS</p>
        <div class="stat-grid" aria-label="Survival Stats">
          <div class="stat-item">
            <span class="stat-num">847</span>
            <span class="stat-lbl">Gear Repaired</span>
          </div>
          <div class="stat-item">
            <span class="stat-num">99%</span>
            <span class="stat-lbl">Survival Rate</span>
          </div>
          <div class="stat-item">
            <span class="stat-num">24H</span>
            <span class="stat-lbl">Rush Turnaround</span>
          </div>
        </div>
      </div>

      <!-- Skills -->
      <div class="info-panel" aria-label="Developer Skills">
        <p class="panel-label">// DEVELOPER SKILL MATRIX</p>
        <div class="skill-tags" role="list" aria-label="Technical skills">
          <span class="skill-tag" role="listitem">HTML5</span>
          <span class="skill-tag" role="listitem">CSS3</span>
          <span class="skill-tag" role="listitem">JavaScript</span>
          <span class="skill-tag" role="listitem">PHP 8</span>
          <span class="skill-tag" role="listitem">Session Management</span>
          <span class="skill-tag" role="listitem">Form Validation</span>
          <span class="skill-tag" role="listitem">Responsive Design</span>
          <span class="skill-tag" role="listitem">Semantic HTML</span>
        </div>
      </div>

    </div>
    <!-- ── End Info Panels ───────────────────────────────── -->

  </section>

</main>
<!-- ╚════════════════════════════════════════════════════════╝ -->

<?php require_once 'includes/footer.php'; ?>
