<?php
// program-details.php
require_once "config/db_connect.php";

$program_id = $_GET['program'] ?? '';

$title = $mission = $location = $impact = $image = "";

// Fetch program details from database
if(!empty($program_id)) {
    $stmt = $conn->prepare("SELECT * FROM Programs WHERE program_id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $program = $result->fetch_assoc();
        $title = $program['program_name'];
        $mission = $program['description']; // use the description column
        $location = $program['location'] ?? "Location info coming soon.";
        $impact = $program['impact'] ?? "Impact numbers coming soon.";
        $image = $program['image'] ?? "";
    } else {
        $title = "Program Not Found";
        $mission = "Sorry, we couldn't find details for this program.";
    }
} else {
    $title = "Program Not Specified";
    $mission = "Please select a program to see its details.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($title); ?> | HopeReach</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="section program-details-section">
    <h1><?php echo htmlspecialchars($title); ?></h1>

    <?php if(!empty($image) && file_exists("uploads/".$image)): ?>
        <img src="uploads/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($title); ?>" class="program-image">
    <?php endif; ?>

    <div class="program-details-container">

        <div class="program-info">
            <i class="fa-solid fa-bullseye fa-2x"></i>
            <h3>Mission</h3>
            <p><?php echo htmlspecialchars($mission); ?></p>
        </div>

        <div class="program-info">
            <i class="fa-solid fa-location-dot fa-2x"></i>
            <h3>Where We Operate</h3>
            <p><?php echo htmlspecialchars($location); ?></p>
        </div>

        <div class="program-info">
            <i class="fa-solid fa-chart-line fa-2x"></i>
            <h3>Impact Numbers</h3>
            <p><?php echo htmlspecialchars($impact); ?></p>
        </div>

    </div>

    <?php if(!empty($program_id)): ?>
    <div class="program-cta">
        <a href="donation.php?program=<?php echo $program_id; ?>" class="btn">Donate Now</a>
        <a href="volunteer.php?program=<?php echo $program_id; ?>" class="btn">Volunteer</a>
    </div>
    <?php endif; ?>

</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>