<?php
require_once "../auth/admin-auth.php";
require_once __DIR__ . "/../config/db_connect.php";

/* PROMOTE USER TO ADMIN */
if (isset($_GET['make_admin'])) {

    $id = intval($_GET['make_admin']);

    $conn->query("UPDATE Users SET role='admin' WHERE user_id=$id");

    header("Location: manage-users.php");
    exit();
}

/* DEMOTE ADMIN TO USER */
if (isset($_GET['remove_admin'])) {

    $id = intval($_GET['remove_admin']);

    $conn->query("UPDATE Users SET role='user' WHERE user_id=$id");

    header("Location: manage-users.php");
    exit();
}

/* DELETE USER */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $conn->query("DELETE FROM Users WHERE user_id = $id AND role != 'admin'");

    header("Location: manage-users.php");
    exit();
}

/* GET USERS */
$result = $conn->query("
    SELECT user_id, first_name, last_name, email, role 
    FROM Users 
    ORDER BY user_id ASC
");
if(!$result){
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Users</title>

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

        <h1>Manage Users</h1>

        <div class="admin-user">
            <i class="fa fa-user-circle"></i>
            <?php echo $_SESSION['name'] ?? 'Admin'; ?>
        </div>

    </div>



    <!-- USERS TABLE -->
    <div class="admin-table">

        <h2>All Registered Users</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo $row['user_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['first_name']. " " . $row['last_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo ucfirst($row['role']); ?>
                        </td>

                        <td>
                            <?php if ($row['role'] == 'user'): ?>

                                <a href="manage-users.php?make_admin=<?php echo $row['user_id']; ?>" style="color:green;">
                                 <i class="fa fa-user-shield"></i> Make Admin
                                </a>

                            <?php elseif ($row['role'] == 'admin' && $row['user_id'] != $_SESSION['user_id']):  ?>

                                <a href="manage-users.php?remove_admin=<?php echo $row['user_id']; ?>">
                                 <i class="fa fa-user"></i> Remove Admin
                                </a>

                            <?php endif; ?>

                                <a href="manage-users.php?delete=<?php echo $row['user_id']; ?>"
                                 onclick="return confirm('Delete this user?')"
                                 style="color:red;font-weight:bold;">

                                 <i class="fa fa-trash"></i> Delete

                                </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">No users found</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>


<!-- ACCESSIBILITY -->
<?php include '../partials/accessibility.php'; ?>

</body>
</html>