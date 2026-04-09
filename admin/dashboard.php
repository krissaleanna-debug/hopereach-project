<?php
require_once "../auth/admin-auth.php";
require_once __DIR__ . "/../config/db_connect.php";

/* Get statistics */

// Total Users
$userResult = $conn->query("SELECT COUNT(*) AS total_users FROM Users");
$totalUsers = $userResult ? $userResult->fetch_assoc()['total_users'] : 0;
$recentUsers = $conn->query("SELECT user_id, first_name, last_name, email, role FROM Users ORDER BY user_id ASC LIMIT 5");

// Total Programs
$programResult = $conn->query("SELECT COUNT(*) AS total_programs FROM Programs");
$totalPrograms = $programResult ? $programResult->fetch_assoc()['total_programs'] : 0;

// Total Donations
$donationResult = $conn->query("SELECT COUNT(*) AS total_donations FROM Donations");
$totalDonations = $donationResult ? $donationResult->fetch_assoc()['total_donations'] : 0;

// Total Amount Donated
$amountResult = $conn->query("SELECT SUM(amount) AS total_amount FROM Donations");
$totalAmount = $amountResult ? ($amountResult->fetch_assoc()['total_amount'] ?? 0) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>HopeReach Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="admin-page">

<!-- SIDEBAR -->
<?php include '../partials/sidebar.php'; ?>


<!-- MAIN CONTENT -->
<div class="admin-main">

    <!-- TOP BAR -->
    <div class="admin-topbar">

        <h1>Admin Dashboard</h1>

        <div class="admin-user">
            <i class="fa fa-user-circle"></i>
            Admin
        </div>

    </div>


    <!-- DASHBOARD CARDS -->
    <div class="admin-stats">

    <div class="stat-card">
        <i class="fa fa-users"></i>
        <h3>Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>

    <div class="stat-card">
        <i class="fa fa-hand-holding-heart"></i>
        <h3>Donations</h3>
        <p><?php echo $totalDonations; ?></p>
    </div>

    <div class="stat-card">
        <i class="fa fa-leaf"></i>
        <h3>Programs</h3>
        <p><?php echo $totalPrograms; ?></p>
    </div>

    <div class="stat-card">
        <i class="fa fa-peso-sign"></i>
        <h3>Total Raised</h3>
        <p>₱<?php echo number_format($totalAmount,2); ?></p>
    </div>

</div>


    <!-- RECENT USERS TABLE -->
    <div class="admin-table">

        <h2>Recent Users</h2>

        <table>

         <tr>
             <th>ID</th>
             <th>Name</th>
             <th>Email</th>
             <th>Role</th>
         </tr>

         <?php if($recentUsers && $recentUsers->num_rows > 0): ?>

         <?php while($user = $recentUsers->fetch_assoc()): ?>

         <tr>
             <td><?php echo $user['user_id']; ?></td>
             <td><?php echo $user['first_name'] . " " . $user['last_name']; ?></td>
             <td><?php echo $user['email']; ?></td>
             <td><?php echo ucfirst($user['role']); ?></td>
         </tr>

         <?php endwhile; ?>

         <?php else: ?>

         <tr>
             <td colspan="4">No users found</td>
         </tr>

         <?php endif; ?>

        </table>

    </div>

</div>

<!-- ACCESSIBILITY -->
<?php include '../partials/accessibility.php'; ?>

</body>
</html>