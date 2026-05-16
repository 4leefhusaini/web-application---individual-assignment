<?php
/**
 * UMBRELLA CORP – ZOMBIE SURVIVAL GEAR
 * process.php — Server-Side Form Processor
 * Handles: Validation, Calculation, Session Storage, Result Display
 * ICT600 Individual Assignment
 *
 * FORMULA:
 *   Base Rate       = RM 50.00
 *   Age Surcharge   = (currentYear - itemYear) × RM 5.00
 *   Parts Cost      = numberOfParts × RM 30.00
 *   Equip Surcharge = varies by category
 *   Damage Multiplier = light×1.0 | moderate×1.5 | severe×2.0 | critical×3.0
 *   Subtotal        = (Base + AgeCost + PartsCost + EquipSurcharge) × DmgMultiplier
 *   Rush Delivery   = Subtotal × 1.40 (if selected)
 *   Grand Total     = Final amount (RM)
 */

session_start();

/* ── Only accept POST ──────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kiosk.php');
    exit;
}

/* ─────────────────────────────────────────────────────────── *
 *  1. SANITISE & RETRIEVE INPUT
 * ─────────────────────────────────────────────────────────── */
function sanitise(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

$survivorName   = sanitise($_POST['survivor_name']   ?? '');
$survivorEmail  = sanitise($_POST['survivor_email']  ?? '');
$equipmentType  = sanitise($_POST['equipment_type']  ?? '');
$itemName       = sanitise($_POST['item_name']       ?? '');
$itemYearRaw    = $_POST['item_year']     ?? '';
$brokenPartsRaw = $_POST['broken_parts'] ?? '';
$damageLevel    = sanitise($_POST['damage_level']    ?? '');
$rushDelivery   = isset($_POST['rush_delivery']) && $_POST['rush_delivery'] === '1';
$specialNotes   = sanitise($_POST['special_notes']   ?? '');

$currentYear = (int) date('Y');
$errors      = [];

/* ─────────────────────────────────────────────────────────── *
 *  2. SERVER-SIDE VALIDATION
 * ─────────────────────────────────────────────────────────── */

/* Survivor name */
if (strlen($survivorName) < 2) {
    $errors[] = 'Survivor Callsign must be at least 2 characters.';
}

/* Email */
if (!filter_var($_POST['survivor_email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

/* Equipment type */
$validEquipTypes = ['firearm', 'melee', 'armor', 'vehicle', 'electronics', 'medical', 'other'];
if (!in_array($equipmentType, $validEquipTypes, true)) {
    $errors[] = 'Invalid equipment category selected.';
}

/* Item year */
$itemYear = filter_var($itemYearRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1900, 'max_range' => $currentYear],
]);
if ($itemYear === false) {
    $errors[] = 'Year of manufacture must be between 1900 and ' . $currentYear . '.';
}

/* Broken parts */
$brokenParts = filter_var($brokenPartsRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 50],
]);
if ($brokenParts === false) {
    $errors[] = 'Number of broken parts must be between 1 and 50.';
}

/* Damage level */
$validDamageLevels = ['light', 'moderate', 'severe', 'critical'];
if (!in_array($damageLevel, $validDamageLevels, true)) {
    $errors[] = 'Invalid damage level selected.';
}

/* ─────────────────────────────────────────────────────────── *
 *  3. REDIRECT BACK WITH ERRORS (if any)
 * ─────────────────────────────────────────────────────────── */
if (!empty($errors)) {
    $_SESSION['form_errors']  = $errors;
    $_SESSION['form_refill']  = $_POST; // preserve user input
    header('Location: kiosk.php');
    exit;
}

/* ─────────────────────────────────────────────────────────── *
 *  4. REPAIR QUOTE CALCULATION
 * ─────────────────────────────────────────────────────────── */
define('BASE_RATE', 50.00);
define('PER_YEAR',  5.00);
define('PER_PART',  30.00);

/* Age surcharge */
$itemAge        = $currentYear - (int) $itemYear;
$ageCost        = $itemAge * PER_YEAR;

/* Parts cost */
$partsCost      = (int) $brokenParts * PER_PART;

/* Equipment type surcharge */
$equipSurchargeMap = [
    'firearm'     => 200.00,
    'melee'       => 80.00,
    'armor'       => 150.00,
    'vehicle'     => 500.00,
    'electronics' => 120.00,
    'medical'     => 60.00,
    'other'       => 40.00,
];
$equipSurcharge = $equipSurchargeMap[$equipmentType] ?? 40.00;

/* Damage multiplier */
$damageMultiplierMap = [
    'light'    => 1.0,
    'moderate' => 1.5,
    'severe'   => 2.0,
    'critical' => 3.0,
];
$damageMultiplier = $damageMultiplierMap[$damageLevel] ?? 1.0;

/* Base subtotal */
$subtotal        = (BASE_RATE + $ageCost + $partsCost + $equipSurcharge) * $damageMultiplier;
$rushFee         = 0.00;

/* Rush delivery surcharge */
if ($rushDelivery) {
    $rushFee   = $subtotal * 0.40;
    $subtotal += $rushFee;
}

$grandTotal = round($subtotal, 2);

/* Equipment display labels */
$equipLabels = [
    'firearm'     => 'Firearm / Ranged Weapon',
    'melee'       => 'Melee / Bladed Weapon',
    'armor'       => 'Tactical Armour / Vest',
    'vehicle'     => 'Escape Vehicle / APC',
    'electronics' => 'Electronic / Communication Device',
    'medical'     => 'Medical Equipment',
    'other'       => 'Other Survival Gear',
];

$damageLabelMap = [
    'light'    => 'Light (×1.0)',
    'moderate' => 'Moderate (×1.5)',
    'severe'   => 'Severe (×2.0)',
    'critical' => 'Critical (×3.0)',
];

/* ─────────────────────────────────────────────────────────── *
 *  5. SESSION STORAGE
 * ─────────────────────────────────────────────────────────── */
$_SESSION['uc_survivor_name']  = $survivorName;
$_SESSION['uc_survivor_email'] = $survivorEmail;
$_SESSION['uc_quote_total']    = $grandTotal;
$_SESSION['uc_quote_ref']      = 'UC-' . strtoupper(substr(md5($survivorEmail . time()), 0, 8));
$_SESSION['uc_quote_time']     = date('d M Y, H:i:s');

/* ─────────────────────────────────────────────────────────── *
 *  6. OUTPUT RESULT PAGE
 * ─────────────────────────────────────────────────────────── */
$pageTitle = "Repair Quote Result";
require_once 'includes/header.php';
?>

<!-- ╔══ MAIN ═════════════════════════════════════════════════╗ -->
<main>

  <!-- Hero -->
  <section class="page-hero" aria-label="Page Title">
    <span class="hero-tag">// ASSESSMENT COMPLETE &nbsp;|&nbsp; QUOTE GENERATED</span>
    <h1 class="page-title">
      REPAIR <span class="accent">QUOTE</span>
    </h1>
    <p class="page-subtitle">UMBRELLA CORP FIELD REPAIR &amp; RESTORATION SERVICES</p>
  </section>

  <div class="result-container">

    <!-- Session Welcome Banner -->
    <?php if (isset($_SESSION['uc_survivor_name'])): ?>
    <div class="session-welcome" role="status" aria-live="polite">
      &#9654; WELCOME BACK, <strong><?php echo $_SESSION['uc_survivor_name']; ?></strong>.
      YOUR QUOTE REFERENCE IS
      <strong><?php echo $_SESSION['uc_quote_ref']; ?></strong>.
      A CONFIRMATION WILL BE DISPATCHED TO
      <strong><?php echo $_SESSION['uc_survivor_email']; ?></strong>.
    </div>
    <?php endif; ?>

    <!-- Result Card -->
    <article class="result-card" aria-label="Quote Summary">

      <header class="result-header">
        <div class="result-icon" aria-hidden="true">&#9760;</div>
        <div class="result-title-block">
          <span class="small">// REPAIR ASSESSMENT REPORT</span>
          <h2>Quote Summary</h2>
        </div>
      </header>

      <!-- Survivor Info -->
      <div class="result-row">
        <span class="rkey">Survivor</span>
        <span class="rval"><?php echo $survivorName; ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Reference No.</span>
        <span class="rval rval--mono"><?php echo $_SESSION['uc_quote_ref']; ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Processed</span>
        <span class="rval"><?php echo $_SESSION['uc_quote_time']; ?></span>
      </div>

      <!-- Equipment Info -->
      <div class="result-row">
        <span class="rkey">Equipment Category</span>
        <span class="rval"><?php echo htmlspecialchars($equipLabels[$equipmentType] ?? $equipmentType); ?></span>
      </div>
      <?php if (!empty($itemName)): ?>
      <div class="result-row">
        <span class="rkey">Item Model</span>
        <span class="rval"><?php echo $itemName; ?></span>
      </div>
      <?php endif; ?>
      <div class="result-row">
        <span class="rkey">Year of Manufacture</span>
        <span class="rval"><?php echo (int) $itemYear; ?> <span style="color:#555;">(<?php echo $itemAge; ?> yrs old)</span></span>
      </div>
      <div class="result-row">
        <span class="rkey">Broken Parts</span>
        <span class="rval rval highlight"><?php echo (int) $brokenParts; ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Damage Level</span>
        <span class="rval"><?php echo htmlspecialchars($damageLabelMap[$damageLevel] ?? $damageLevel); ?></span>
      </div>

      <!-- Cost Breakdown -->
      <div class="result-row">
        <span class="rkey">Base Rate</span>
        <span class="rval">RM <?php echo number_format(BASE_RATE, 2); ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Age Surcharge (<?php echo $itemAge; ?> yrs × RM <?php echo number_format(PER_YEAR, 2); ?>)</span>
        <span class="rval">RM <?php echo number_format($ageCost, 2); ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Parts Cost (<?php echo (int) $brokenParts; ?> × RM <?php echo number_format(PER_PART, 2); ?>)</span>
        <span class="rval">RM <?php echo number_format($partsCost, 2); ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Equipment Type Surcharge</span>
        <span class="rval">RM <?php echo number_format($equipSurcharge, 2); ?></span>
      </div>
      <div class="result-row">
        <span class="rkey">Damage Multiplier (×<?php echo number_format($damageMultiplier, 1); ?>)</span>
        <span class="rval" style="color: var(--biohazard);">Applied</span>
      </div>
      <?php if ($rushDelivery): ?>
      <div class="result-row">
        <span class="rkey">Rush Delivery Surcharge (+40%)</span>
        <span class="rval" style="color: var(--biohazard);">RM <?php echo number_format($rushFee, 2); ?></span>
      </div>
      <?php endif; ?>
      <?php if (!empty($specialNotes)): ?>
      <div class="result-row" style="flex-direction: column; align-items: flex-start; gap: 0.3rem;">
        <span class="rkey">Field Notes</span>
        <span class="rval" style="font-size: 0.8rem; color: #888; max-width: 100%;"><?php echo $specialNotes; ?></span>
      </div>
      <?php endif; ?>

      <!-- Grand Total -->
      <div class="total-block" aria-label="Grand total">
        <span class="total-label">Grand Total</span>
        <span class="total-price">RM <?php echo number_format($grandTotal, 2); ?></span>
      </div>

      <!-- Back Link -->
      <a href="kiosk.php" class="back-link" aria-label="Submit another assessment">
        &#171; SUBMIT ANOTHER ASSESSMENT
      </a>

    </article>
  </div>

</main>
<!-- ╚════════════════════════════════════════════════════════╝ -->

<?php require_once 'includes/footer.php'; ?>
