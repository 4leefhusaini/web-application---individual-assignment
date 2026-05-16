<?php
// Start session to access variables
session_start();

// Ensure the session variables exist before displaying
if (!isset($_SESSION['customer_name']) || !isset($_SESSION['total_quote'])) {
    header("Location: kiosk.php");
    exit();
}

include 'includes/header.php';
?>

<section class="result-section">
    <h2>Repair Quote Generated</h2>
    <div class="quote-card">
        <p>Stay safe out there, <strong><?php echo $_SESSION['customer_name']; ?></strong>!</p>
        <p>The estimated cost to repair your gear is: <strong>RM<?php echo $_SESSION['total_quote']; ?></strong></p>
        <a href="kiosk.php" class="btn">Calculate Another Item</a>
    </div>
</section>

<?php
// Clear the session data if desired, or keep it.
session_unset();
include 'includes/footer.php';
?>