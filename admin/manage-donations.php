
<?php
require_once "../auth/admin-auth.php";
require_once __DIR__ . "/../config/db_connect.php";

// DELETE DONATION
if (isset($_GET['delete'])) {
    $donation_id = intval($_GET['delete']);
    $conn->query("DELETE FROM Donations WHERE donation_id = $donation_id");
    header("Location: manage-donations.php");
    exit();
}

// GET ALL DONATIONS
$result = $conn->query("
    SELECT d.donation_id, u.first_name, u.last_name, u.email, p.program_name, d.amount, d.created_at
    FROM Donations d
    JOIN Users u ON d.user_id = u.user_id
    JOIN Programs p ON d.program_id = p.program_id
    ORDER BY d.created_at ASC
");

if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Donations</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-page">

<!-- SIDEBAR -->
<?php include '../partials/sidebar.php'; ?>

<!-- MAIN CONTENT -->
<div class="admin-main">
    <div class="admin-topbar">
        <h1>Manage Donations</h1>
        <div class="admin-user"><i class="fa fa-user-circle"></i> <?php echo $_SESSION['name'] ?? 'Admin'; ?></div>
    </div>

    <!-- DONATIONS TABLE -->
    <div class="admin-table">
        <h2>All Donations</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Donor Name</th>
                <th>Email</th>
                <th>Program</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['donation_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['program_name']); ?></td>
                        <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo date("M d, Y H:i", strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="manage-donations.php?delete=<?php echo $row['donation_id']; ?>" 
                               onclick="return confirm('Delete this donation?')" 
                               style="color:red;font-weight:bold;">
                               <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No donations found</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>


<!-- ACCESSIBILITY -->
<?php include '../partials/accessibility.php'; ?>

</body>
</html>