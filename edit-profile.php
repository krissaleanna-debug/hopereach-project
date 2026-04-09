<?php
session_start();
require_once "config/db_connect.php";

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// FETCH USER
$stmt = $conn->prepare("SELECT first_name, last_name, email, profile_image FROM users WHERE user_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$success = "";
$error = "";

/* =========================
   REMOVE PROFILE IMAGE
========================= */
if (isset($_POST['remove_image'])) {

    if (!empty($user['profile_image'])) {
        $filePath = "assets/images/profiles/" . $user['profile_image'];

        if (file_exists($filePath)) {
            unlink($filePath); // delete file
        }
    }

    $stmt = $conn->prepare("UPDATE users SET profile_image = NULL WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    unset($_SESSION['profile_image']);

    header("Location: edit-profile.php");
    exit();
}

/* =========================
   UPDATE PROFILE
========================= */
if (isset($_POST['update_profile'])) {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $image      = $_FILES['profile_image']['name'];

    $imagePath = $user['profile_image'];

    // IMAGE UPLOAD
    if (!empty($image)) {

        $targetDir = "assets/images/profiles/";

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $filename = time() . "_" . basename($image);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
            $imagePath = $filename;

            // ✅ update session for navbar
            $_SESSION['profile_image'] = $filename;
        } else {
            $error = "Image upload failed.";
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("
            UPDATE users 
            SET first_name = ?, last_name = ?, email = ?, profile_image = ?
            WHERE user_id = ?
        ");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssssi", $first_name, $last_name, $email, $imagePath, $user_id);

        if ($stmt->execute()) {
            $success = "Profile updated successfully.";
            $_SESSION['name'] = $first_name;
        } else {
            $error = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="section">

    <h2>Edit Profile</h2>

    <?php if ($success): ?>
        <p class="form-message success"><?php echo $success; ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="form-message error"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- PROFILE IMAGE -->
    <div class="profile-container">
        <div class="profile-preview">
            <?php if (!empty($user['profile_image']) && file_exists("assets/images/profiles/" . $user['profile_image'])): ?>
                <img src="assets/images/profiles/<?php echo $user['profile_image']; ?>" class="profile-image">
            <?php else: ?>
                <div class="profile-placeholder">No Image</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FORM -->
    <form method="POST" enctype="multipart/form-data">

        <label>First Name:</label>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>Profile Picture:</label>
        <input type="file" name="profile_image" accept="image/*">

        <button type="submit" name="update_profile">Update Profile</button>

        <!-- REMOVE BUTTON -->
        <button type="submit" name="remove_image" onclick="return confirm('Remove your profile picture?')" style="background:#777;">
            Remove Profile Picture
        </button>

    </form>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>