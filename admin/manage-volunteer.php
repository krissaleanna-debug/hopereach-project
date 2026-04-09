<?php
require_once "../auth/admin-auth.php"; // Ensure only admins can access
require_once "../config/db_connect.php";

// Fetch all volunteers and their programs
$sql = "SELECT v.volunteer_id, v.full_name, v.email, v.phone, p.program_name
        FROM Volunteers v
        JOIN Programs p ON v.program_id = p.program_id
        ORDER BY v.volunteer_id ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HopeReach | Manage Volunteers</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-page">

<!-- SIDEBAR -->
<?php include '../partials/sidebar.php'; ?>

<div class="admin-main">
    <h1>Manage Volunteers</h1>

    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Program</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['volunteer_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['program_name']); ?></td>
                    <td>
                        <a href="delete-volunteer.php?id=<?php echo $row['volunteer_id']; ?>" class="delete-link" onclick="return confirm('Are you sure you want to delete this volunteer?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No volunteers yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- ACCESSIBILITY -->
<?php include '../partials/accessibility.php'; ?>

</body>
</html>