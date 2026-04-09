<?php
require_once "config/db_connect.php";

// Fetch programs
$result = $conn->query("SELECT * FROM Programs WHERE is_deleted = 0 ORDER BY program_id ASC");

$programs = [];
while($row = $result->fetch_assoc()) {
    $programs[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HopeReach | Programs</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include 'partials/navbar.php'; ?>

<div class="update-header">
    <h1>Our Programs</h1>
    <p style="max-width:700px; margin:10px auto 0; text-align:center;">
        HopeReach runs programs focused on delivering essential resources to communities experiencing poverty.
    </p>
</div>

<div class="section program-section">
    <div class="program-container">

    <?php if(!empty($programs)): ?>
        <?php foreach($programs as $program): ?>
            <div class="program-card">

                <?php if(!empty($program['image']) && file_exists("assets/images/programs/".$program['image'])): ?>
                    <img src="assets/images/programs/<?php echo $program['image']; ?>" 
                         alt="<?php echo htmlspecialchars($program['program_name']); ?>" 
                         class="program-image">
                <?php else: ?>
                    <div class="program-image-placeholder">No Image</div>
                <?php endif; ?>

                <h3><?php echo htmlspecialchars($program['program_name']); ?></h3>
                <p><?php echo htmlspecialchars($program['description']); ?></p>

                <a href="program-details.php?program=<?php echo $program['program_id']; ?>" class="btn">
                    Support Program
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No programs available at the moment.</p>
    <?php endif; ?>

    </div>
</div>

<div class="section impact-section">
    <h2>Our Impact</h2>

    <div class="impact-container">
        <div class="impact-card">
            <h3>1,200+</h3>
            <p>Meals Distributed</p>
        </div>

        <div class="impact-card">
            <h3>350+</h3>
            <p>Families Supported</p>
        </div>

        <div class="impact-card">
            <h3>50+</h3>
            <p>Active Volunteers</p>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
<?php include 'partials/accessibility.php'; ?>

</body>
</html>