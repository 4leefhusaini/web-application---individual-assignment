<?php
/**
 * UMBRELLA CORP – ZOMBIE SURVIVAL GEAR
 * PAGE 2: Repair Quote Generator Kiosk
 * ICT600 Individual Assignment
 * Function: Repair Quote Generator (last-2nd digit = 6)
 */

$pageTitle = "Repair Kiosk";
require_once 'includes/header.php';

$currentYear = date('Y');
?>

<!-- ╔══ MAIN ═════════════════════════════════════════════════╗ -->
<main>

  <!-- Hero -->
  <section class="page-hero" aria-label="Page Title">
    <span class="hero-tag">// FIELD EQUIPMENT REPAIR ASSESSMENT TERMINAL</span>
    <h1 class="page-title glitch" data-text="REPAIR KIOSK">
      REPAIR <span class="accent">KIOSK</span>
    </h1>
    <p class="page-subtitle">
      SUBMIT GEAR DETAILS &nbsp;&rarr;&nbsp; RECEIVE QUOTE &nbsp;&rarr;&nbsp; SURVIVE ANOTHER DAY
    </p>
  </section>

  <div class="form-wrapper">

    <!-- Alert -->
    <div class="alert-banner" role="alert">
      <span>&#9888;</span>
      <span>
        ALL SUBMISSIONS ARE ENCRYPTED AND PROCESSED BY UMBRELLA CORP FIELD TECHNICIANS.
        ENSURE ACCURACY OF FIELD DATA.
      </span>
    </div>

    <!-- ── REPAIR FORM ──────────────────────────────────────── -->
    <form
      id="repairForm"
      method="POST"
      action="process.php"
      novalidate
      aria-label="Repair Quote Form"
    >

      <!-- SECTION 1: Survivor Identity -->
      <p class="form-section-title">// SECTION 01 &ndash; SURVIVOR IDENTIFICATION</p>

      <div class="kiosk-form">
        <div class="form-row">

          <div class="form-group">
            <label for="survivor_name">
              Survivor Callsign / Name <span class="req" aria-label="required">*</span>
            </label>
            <input
              type="text"
              id="survivor_name"
              name="survivor_name"
              placeholder="e.g. Leon S. Kennedy"
              maxlength="100"
              autocomplete="name"
              aria-describedby="nameErr"
              aria-required="true"
            />
            <span class="field-error" id="nameErr" role="alert"></span>
          </div>

          <div class="form-group">
            <label for="survivor_email">
              Communication Channel (Email) <span class="req" aria-label="required">*</span>
            </label>
            <input
              type="email"
              id="survivor_email"
              name="survivor_email"
              placeholder="e.g. survivor@umbrella.corp"
              maxlength="150"
              autocomplete="email"
              aria-describedby="emailErr"
              aria-required="true"
            />
            <span class="field-error" id="emailErr" role="alert"></span>
          </div>

        </div>
      </div>

      <!-- SECTION 2: Equipment Details -->
      <p class="form-section-title">// SECTION 02 &ndash; EQUIPMENT DETAILS</p>

      <div class="kiosk-form">
        <div class="form-row">

          <div class="form-group">
            <label for="equipment_type">
              Equipment Category <span class="req" aria-label="required">*</span>
            </label>
            <select
              id="equipment_type"
              name="equipment_type"
              aria-describedby="equipErr"
              aria-required="true"
            >
              <option value="">-- SELECT CATEGORY --</option>
              <option value="firearm">&#9760; Firearm / Ranged Weapon</option>
              <option value="melee">&#9876; Melee / Bladed Weapon</option>
              <option value="armor">&#9632; Tactical Armour / Vest</option>
              <option value="vehicle">&#9993; Escape Vehicle / APC</option>
              <option value="electronics">&#9888; Electronic / Communication Device</option>
              <option value="medical">&#10010; Medical Equipment</option>
              <option value="other">&#8734; Other Survival Gear</option>
            </select>
            <span class="field-error" id="equipErr" role="alert"></span>
          </div>

          <div class="form-group">
            <label for="item_name">Item Model / Description</label>
            <input
              type="text"
              id="item_name"
              name="item_name"
              placeholder="e.g. Magnum Revolver Mk.II"
              maxlength="120"
            />
          </div>

        </div>

        <div class="form-row">

          <div class="form-group">
            <label for="item_year">
              Year of Manufacture <span class="req" aria-label="required">*</span>
            </label>
            <input
              type="number"
              id="item_year"
              name="item_year"
              placeholder="e.g. 2008"
              min="1900"
              max="<?php echo $currentYear; ?>"
              aria-describedby="yearErr"
              aria-required="true"
            />
            <span class="field-error" id="yearErr" role="alert"></span>
          </div>

          <div class="form-group">
            <label for="broken_parts">
              Number of Broken / Damaged Parts <span class="req" aria-label="required">*</span>
            </label>
            <input
              type="number"
              id="broken_parts"
              name="broken_parts"
              placeholder="e.g. 3"
              min="1"
              max="50"
              aria-describedby="partsErr"
              aria-required="true"
            />
            <span class="field-error" id="partsErr" role="alert"></span>
          </div>

        </div>

        <div class="form-group full">
          <label for="damage_level">
            Overall Damage Level <span class="req" aria-label="required">*</span>
          </label>
          <select
            id="damage_level"
            name="damage_level"
            aria-describedby="damageErr"
            aria-required="true"
          >
            <option value="">-- SELECT DAMAGE ASSESSMENT --</option>
            <option value="light">Light — Minor scratches, cosmetic damage only (×1.0)</option>
            <option value="moderate">Moderate — Functional but degraded performance (×1.5)</option>
            <option value="severe">Severe — Major component failure, hazardous use (×2.0)</option>
            <option value="critical">Critical — Total system failure, barely salvageable (×3.0)</option>
          </select>
          <span class="field-error" id="damageErr" role="alert"></span>
        </div>

      </div>

      <!-- SECTION 3: Service Options -->
      <p class="form-section-title">// SECTION 03 &ndash; SERVICE OPTIONS</p>

      <div class="kiosk-form">

        <div class="form-group">
          <label class="check-row" for="rush_delivery">
            <input type="checkbox" id="rush_delivery" name="rush_delivery" value="1" />
            <span class="check-label">
              &#9889; PRIORITY RUSH DELIVERY — 24-Hour Emergency Processing
              <strong>(+40% surcharge)</strong>
            </span>
          </label>
        </div>

        <div class="form-group" style="margin-top: 1rem;">
          <label for="special_notes">Special Instructions / Field Notes</label>
          <textarea
            id="special_notes"
            name="special_notes"
            rows="3"
            placeholder="Describe any special conditions, zombie bite residue, acid damage, radiation exposure..."
            maxlength="500"
            style="resize: vertical;"
          ></textarea>
        </div>

        <!-- Live Preview -->
        <div
          style="margin-top: 1rem; padding: 1rem; background: rgba(204,0,0,0.05); border: 1px solid #2a2a2a; font-family: 'Share Tech Mono', monospace; font-size: 0.85rem; color: #cc0000;"
          aria-live="polite"
          aria-label="Live price estimate"
        >
          <span style="color:#444; font-size:0.65rem; letter-spacing:0.15em; display:block; margin-bottom:0.3rem;">
            // REAL-TIME ESTIMATE
          </span>
          <span id="price-preview">AWAITING INPUT...</span>
        </div>

      </div>

      <!-- Actions -->
      <div class="form-actions">
        <button type="submit" class="btn-primary">
          &#8811; SUBMIT ASSESSMENT
        </button>
        <button type="reset" class="btn-reset" onclick="document.getElementById('price-preview').textContent='AWAITING INPUT...'">
          RESET FIELDS
        </button>
      </div>

    </form>
    <!-- ── END FORM ──────────────────────────────────────────── -->

  </div>

</main>
<!-- ╚════════════════════════════════════════════════════════╝ -->

<?php require_once 'includes/footer.php'; ?>
