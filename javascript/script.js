/**
 * UMBRELLA CORP – ZOMBIE SURVIVAL GEAR
 * Client-Side Validation & Interactivity
 * ICT600 Individual Assignment
 * ============================================================
 */

"use strict";

/* ── Boot sequence on DOM ready ───────────────────────────── */
document.addEventListener("DOMContentLoaded", function () {
  initNavHighlight();
  initRepairForm();
  initHudClock();
  initGlitchTitle();
});

/* ── Highlight active nav link ────────────────────────────── */
function initNavHighlight() {
  var links = document.querySelectorAll("nav a");
  var path  = window.location.pathname.split("/").pop();
  links.forEach(function (link) {
    var href = link.getAttribute("href").split("/").pop();
    if (href === path || (path === "" && href === "index.php")) {
      link.classList.add("active");
    }
  });
}

/* ── Live HUD clock ───────────────────────────────────────── */
function initHudClock() {
  var el = document.getElementById("hud-clock");
  if (!el) return;
  function tick() {
    var now = new Date();
    var hh  = String(now.getHours()).padStart(2, "0");
    var mm  = String(now.getMinutes()).padStart(2, "0");
    var ss  = String(now.getSeconds()).padStart(2, "0");
    el.textContent = "SYS_TIME: " + hh + ":" + mm + ":" + ss;
  }
  tick();
  setInterval(tick, 1000);
}

/* ── Random glitch on title ───────────────────────────────── */
function initGlitchTitle() {
  var el = document.querySelector(".glitch");
  if (!el) return;
  el.setAttribute("data-text", el.textContent);
}

/* ─────────────────────────────────────────────────────────── *
 *  REPAIR FORM VALIDATION (Client-Side)                        *
 * ─────────────────────────────────────────────────────────── */
function initRepairForm() {
  var form = document.getElementById("repairForm");
  if (!form) return;

  /* Live preview calculation */
  var previewBox   = document.getElementById("price-preview");
  var liveInputs   = form.querySelectorAll("input, select");
  liveInputs.forEach(function (el) {
    el.addEventListener("change", updateLivePreview);
    el.addEventListener("input",  updateLivePreview);
  });

  /* Form submit */
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    if (validateRepairForm()) {
      if (confirm("⚠️ UMBRELLA CORP KIOSK\n\nSubmit repair assessment for processing?\n\nConfirm to proceed.")) {
        alert("✅ Assessment submitted!\n\nOur specialists will analyse your gear.\nProcessing your quote...");
        form.submit();
      }
    }
  });
}

/* ── Validate all fields ──────────────────────────────────── */
function validateRepairForm() {
  var valid = true;

  /* Survivor name */
  var name = document.getElementById("survivor_name");
  if (!name.value.trim() || name.value.trim().length < 2) {
    showError(name, "nameErr", "Survivor ID required (min 2 characters).");
    valid = false;
  } else {
    clearError(name, "nameErr");
  }

  /* Email */
  var email = document.getElementById("survivor_email");
  var emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email.value.trim() || !emailRx.test(email.value.trim())) {
    showError(email, "emailErr", "Valid email required for report delivery.");
    valid = false;
  } else {
    clearError(email, "emailErr");
  }

  /* Equipment type */
  var equip = document.getElementById("equipment_type");
  if (!equip.value) {
    showError(equip, "equipErr", "Select an equipment category.");
    valid = false;
  } else {
    clearError(equip, "equipErr");
  }

  /* Year of manufacture */
  var year = document.getElementById("item_year");
  var yearVal = parseInt(year.value, 10);
  var currentYear = new Date().getFullYear();
  if (!year.value || isNaN(yearVal) || yearVal < 1900 || yearVal > currentYear) {
    showError(year, "yearErr", "Enter a valid year between 1900 and " + currentYear + ".");
    valid = false;
  } else {
    clearError(year, "yearErr");
  }

  /* Broken parts */
  var parts = document.getElementById("broken_parts");
  var partsVal = parseInt(parts.value, 10);
  if (!parts.value || isNaN(partsVal) || partsVal < 1 || partsVal > 50) {
    showError(parts, "partsErr", "Enter 1–50 broken parts.");
    valid = false;
  } else {
    clearError(parts, "partsErr");
  }

  /* Damage level */
  var damage = document.getElementById("damage_level");
  if (!damage.value) {
    showError(damage, "damageErr", "Select a damage level.");
    valid = false;
  } else {
    clearError(damage, "damageErr");
  }

  if (!valid) {
    alert("⛔ SYSTEM ERROR\n\nOne or more fields contain invalid data.\nPlease review highlighted fields before resubmitting.");
  }

  return valid;
}

/* ── Show / clear error helpers ───────────────────────────── */
function showError(input, errId, msg) {
  input.classList.add("invalid");
  var errEl = document.getElementById(errId);
  if (errEl) {
    errEl.textContent = "// " + msg;
    errEl.classList.add("visible");
  }
}

function clearError(input, errId) {
  input.classList.remove("invalid");
  var errEl = document.getElementById(errId);
  if (errEl) errEl.classList.remove("visible");
}

/* ── Live price preview ───────────────────────────────────── */
function updateLivePreview() {
  var previewBox = document.getElementById("price-preview");
  if (!previewBox) return;

  var yearEl   = document.getElementById("item_year");
  var partsEl  = document.getElementById("broken_parts");
  var damageEl = document.getElementById("damage_level");
  var rushEl   = document.getElementById("rush_delivery");
  var equipEl  = document.getElementById("equipment_type");

  var year   = parseInt(yearEl ? yearEl.value : 0, 10);
  var parts  = parseInt(partsEl ? partsEl.value : 0, 10);
  var damage = damageEl ? damageEl.value : "";
  var rush   = rushEl ? rushEl.checked : false;
  var equip  = equipEl ? equipEl.value : "";

  if (!year || !parts || !damage || !equip) {
    previewBox.textContent = "AWAITING INPUT...";
    return;
  }

  var estimate = calculateEstimate(year, parts, damage, rush, equip);
  previewBox.textContent = "ESTIMATED TOTAL: RM " + estimate.toFixed(2);
}

/* ── Shared calculation logic (mirrors PHP) ───────────────── */
function calculateEstimate(year, parts, damageLevel, rush, equipType) {
  var BASE_RATE    = 50;
  var currentYear  = new Date().getFullYear();
  var age          = currentYear - year;

  /* Age surcharge: +RM5 per year of age */
  var ageCost      = age * 5;

  /* Parts cost: RM30 each */
  var partsCost    = parts * 30;

  /* Damage multiplier */
  var multiplierMap = { light: 1.0, moderate: 1.5, severe: 2.0, critical: 3.0 };
  var multiplier    = multiplierMap[damageLevel] || 1.0;

  /* Equipment type surcharge */
  var equipSurcharge = 0;
  switch (equipType) {
    case "firearm":     equipSurcharge = 200; break;
    case "melee":       equipSurcharge = 80;  break;
    case "armor":       equipSurcharge = 150; break;
    case "vehicle":     equipSurcharge = 500; break;
    case "electronics": equipSurcharge = 120; break;
    case "medical":     equipSurcharge = 60;  break;
    default:            equipSurcharge = 40;
  }

  var subtotal  = (BASE_RATE + ageCost + partsCost + equipSurcharge) * multiplier;

  /* Rush delivery: +40% */
  if (rush) subtotal *= 1.4;

  return subtotal;
}
