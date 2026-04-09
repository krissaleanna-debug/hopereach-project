<?php
session_start();

require_once __DIR__ . "/config/db_connect.php";

// If the user isn't logged in, send them back to login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/account.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Get total donations */
$stmt = $conn->prepare("
    SELECT SUM(amount) AS total_donations,
           COUNT(DISTINCT program_id) AS programs_supported
    FROM Donations
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

$total_donations = $data['total_donations'] ?? 0;
$programs_supported = $data['programs_supported'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HopeReach | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="dashboard-layout">

    <!-- LEFT SIDEBAR -->
    <div class="account-sidebar">
        <h2>Account</h2>

        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>

        <a href="edit-profile.php">
            <i class="fa-solid fa-user"></i> Edit Profile
        </a>

        <a href="contact_info.php">
            <i class="fa-solid fa-envelope"></i> Contact Info
        </a>

        <a href="payment_methods.php">
            <i class="fa-solid fa-credit-card"></i> Payment Methods
        </a>

        <a href="impact.php">
            <i class="fa-solid fa-chart-line"></i> Impact of Donations
        </a>

        <a href="messages.php">
            <i class="fa-solid fa-bell"></i> Messages & Notifications
        </a>
    </div>


    <!-- RIGHT CONTENT -->
    <div class="dashboard-main">

        <!-- DASHBOARD HERO -->
        <div class="section dashboard-hero">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
            <p>Your generosity has helped <strong>12 families</strong> this month.</p>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="dashboard-summary">
            <div class="summary-card">
                <div class="icon">💰</div>
                <h3>₱<?php echo number_format($total_donations, 2); ?></h3>
                <p>Total Donations</p>
            </div>

            <div class="summary-card">
                <div class="icon">🌍</div>
                <h3><?php echo $programs_supported; ?></h3>
                <p>Programs Supported</p>
            </div>

            <div class="summary-card">
                <div class="icon">✅</div>
                <h3>Active</h3>
                <p>Account Status</p>
            </div>
        </div>

    </div>

</div>

<?php include 'partials/accessibility.php'; ?>

</body>
</html>