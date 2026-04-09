<?php
require_once "config/db_connect.php";

// Get program ID from query string
$program_id = $_GET['program'] ?? 0;

// Default name if not found
$program_name = "this program";

// Fetch program name from database
if($program_id) {
    $stmt = $conn->prepare("SELECT program_name FROM Programs WHERE program_id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $stmt->bind_result($name);
    if($stmt->fetch()) {
        $program_name = $name;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Volunteer for <?php echo htmlspecialchars($program_name); ?> | HopeReach</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="section volunteer-section">
    <h1>Volunteer for <?php echo htmlspecialchars($program_name); ?></h1>

    <?php if(isset($_GET['success'])): ?>

        <div class="volunteer-success-card">

            <i class="fa-solid fa-circle-check success-icon"></i>

            <h2>Thank You for Volunteering!</h2>

            <p>
                Your volunteer application has been successfully submitted.
                Our HopeReach team will contact you soon using the phone number you provided.
            </p>

            <a href="program.php" class="btn">Explore More Programs</a>

        </div>

    <?php else: ?>

    <!-- YOUR VOLUNTEER FORM HERE -->
   <form action="submit_volunteer.php" method="POST">
        <input type="hidden" name="program_id" value="<?php echo $program_id; ?>">

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" required>

        <button type="submit">Join Program</button>

    </form>
    <?php endif;?>
</div>

<?php include 'partials/footer.php'; ?>

<!-- ACCESSIBILITY -->
<?php include 'partials/accessibility.php'; ?>

</body>
</html>