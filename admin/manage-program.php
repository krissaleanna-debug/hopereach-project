<?php
require_once "../auth/admin-auth.php";
require_once __DIR__ . "/../config/db_connect.php";

// ADD PROGRAM
if (isset($_POST['add_program'])) {
    $name = trim($_POST['program_name']);
    $desc = trim($_POST['description']);

    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../assets/images/programs/";
        $image = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $image;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            die("Image upload failed.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO Programs (program_name, description, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $desc, $image);
    $stmt->execute();

    header("Location: manage-programs.php");
    exit();
}


// EDIT PROGRAM
if (isset($_POST['edit_program'])) {
    $id = intval($_POST['program_id']);
    $name = trim($_POST['program_name']);
    $desc = trim($_POST['description']);

    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../assets/images/programs/";
        $image = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $image;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            die("Image upload failed.");
        }

        $stmt = $conn->prepare("UPDATE Programs SET program_name = ?, description = ?, image = ? WHERE program_id = ?");
        $stmt->bind_param("sssi", $name, $desc, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE Programs SET program_name = ?, description = ? WHERE program_id = ?");
        $stmt->bind_param("ssi", $name, $desc, $id);
    }

    $stmt->execute();

    header("Location: manage-program.php");
    exit();
}


// DELETE PROGRAM (Soft delete)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("UPDATE Programs SET is_deleted = 1 WHERE program_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-program.php");
    exit();
}


// FETCH PROGRAMS
$result = $conn->query("SELECT * FROM Programs WHERE is_deleted = 0 ORDER BY program_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Programs</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-page">

<?php include '../partials/sidebar.php'; ?>

<div class="admin-main">
    <div class="admin-topbar">
        <h1>Manage Programs</h1>
        <div class="admin-user">
            <i class="fa fa-user-circle"></i> <?php echo $_SESSION['name'] ?? 'Admin'; ?>
        </div>
    </div>

    <!-- TABLE -->
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Program Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['program_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['program_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>

                            <td>
                                <?php if($row['image'] && file_exists("../assets/images/programs/".$row['image'])): ?>
                                    <img src="../assets/images/programs/<?php echo $row['image']; ?>" class="program-image">
                                <?php else: ?>
                                    <div class="program-image-placeholder">No Image</div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <button class="edit-toggle-btn" data-id="<?php echo $row['program_id']; ?>">Edit</button>

                                <a href="manage-programs.php?delete=<?php echo $row['program_id']; ?>"
                                   onclick="return confirm('Delete this program?')"
                                   style="color:red;">
                                   <i class="fa fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>

                        <!-- EDIT ROW -->
                        <tr id="edit-row-<?php echo $row['program_id']; ?>" style="display:none;">
                            <td colspan="5">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="program_id" value="<?php echo $row['program_id']; ?>">

                                    <input type="text" name="program_name" value="<?php echo htmlspecialchars($row['program_name']); ?>" required>
                                    <input type="text" name="description" value="<?php echo htmlspecialchars($row['description']); ?>" required>
                                    <input type="file" name="image">

                                    <button type="submit" name="edit_program">Save</button>
                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No programs found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ADD FORM -->
    <div class="admin-section">
        <h2>Add New Program</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="program_name" placeholder="Program Name" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="add_program">Add Program</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-toggle-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const row = document.getElementById(`edit-row-${id}`);
        row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
    });
});
</script>

<?php include '../partials/accessibility.php'; ?>

</body>
</html>