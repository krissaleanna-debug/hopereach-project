<?php
require_once "config/db_connect.php";
session_start();

/* CHECK ADMIN */
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

/* LOAD CONTENT */
$content = [];
$result = $conn->query("SELECT section, content FROM PageContent WHERE page='home'");
while ($row = $result->fetch_assoc()) {
    $content[$row['section']] = $row['content'];
}

/* LOAD PROGRAMS (FIXED BASED ON YOUR DB) */
$programs = [];
$resultPrograms = $conn->query("
    SELECT program_name, description, image 
    FROM Programs 
    WHERE is_deleted = 0 
    ORDER BY program_id ASC 
    LIMIT 5
");

if ($resultPrograms && $resultPrograms->num_rows > 0) {
    while ($row = $resultPrograms->fetch_assoc()) {
        $programs[] = $row;
    }
}

/* HELPER */
function getContent($content, $key, $default = '') {
    return htmlspecialchars($content[$key] ?? $default);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HopeReach | Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include 'partials/navbar.php'; ?>

<!-- HERO -->
<div class="hero cms-section">

    <?php if ($isAdmin): ?>
        <div class="cms-actions">
            <button class="edit-btn">✏️</button>
            <button class="save-btn" style="display:none;">💾</button>
        </div>
    <?php endif; ?>

    <!-- ✅ SLIDESHOW -->
    <div class="slideshow">

        <?php if (!empty($programs)): ?>
            <?php foreach ($programs as $program): ?>
                <div class="slides fade">

                    <?php if (!empty($program['image'])): ?>
                        <img src="assets/images/programs/<?php echo htmlspecialchars($program['image']); ?>" alt="Program">
                    <?php else: ?>
                        <img src="assets/images/default.jpg" alt="No Image">
                    <?php endif; ?>

                    <div class="caption">
                        <strong><?php echo htmlspecialchars($program['program_name']); ?></strong><br>
                        <?php echo htmlspecialchars($program['description']); ?>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="slides fade">
                <img src="assets/images/default.jpg" alt="No Programs">
                <div class="caption">No programs available</div>
            </div>
        <?php endif; ?>

    </div>

    <!-- HERO TEXT -->
    <div class="hero-content">

        <h1 class="editable" contenteditable="false" data-section="hero_title">
            <?php echo getContent($content, 'hero_title'); ?>
        </h1>

        <p class="editable" contenteditable="false" data-section="hero_desc">
            <?php echo getContent($content, 'hero_desc'); ?>
        </p>

        <a href="auth/account.php?donate=true" class="btn btn-secondary">
            Donate Now
        </a>

    </div>
</div>

<!-- ABOUT -->
<div class="section cms-section">
    <?php if ($isAdmin): ?>
        <div class="cms-actions">
            <button class="edit-btn">✏️</button>
            <button class="save-btn" style="display:none;">💾</button>
        </div>
    <?php endif; ?>

    <h2>About HopeReach</h2>

    <p class="editable center-text" contenteditable="false" data-section="about">
        <?php echo getContent($content, 'about'); ?>
    </p>
</div>

<!-- FEATURES -->
<div class="section">
    <h2>What We Do</h2>

    <div class="features">

        <div class="feature cms-section">
            <?php if ($isAdmin): ?>
                <div class="cms-actions">
                    <button class="edit-btn">✏️</button>
                    <button class="save-btn" style="display:none;">💾</button>
                </div>
            <?php endif; ?>

            💳
            <h3 class="editable" contenteditable="false" data-section="feature1_title">
                <?php echo getContent($content, 'feature1_title', 'Digital Donations'); ?>
            </h3>
            <p class="editable" contenteditable="false" data-section="feature1_desc">
                <?php echo getContent($content, 'feature1_desc'); ?>
            </p>
        </div>

        <div class="feature cms-section">
            <?php if ($isAdmin): ?>
                <div class="cms-actions">
                    <button class="edit-btn">✏️</button>
                    <button class="save-btn" style="display:none;">💾</button>
                </div>
            <?php endif; ?>

            🤝
            <h3 class="editable" contenteditable="false" data-section="feature2_title">
                <?php echo getContent($content, 'feature2_title', 'Community Support'); ?>
            </h3>
            <p class="editable" contenteditable="false" data-section="feature2_desc">
                <?php echo getContent($content, 'feature2_desc'); ?>
            </p>
        </div>

        <div class="feature cms-section">
            <?php if ($isAdmin): ?>
                <div class="cms-actions">
                    <button class="edit-btn">✏️</button>
                    <button class="save-btn" style="display:none;">💾</button>
                </div>
            <?php endif; ?>

            📊
            <h3 class="editable" contenteditable="false" data-section="feature3_title">
                <?php echo getContent($content, 'feature3_title', 'Transparency'); ?>
            </h3>
            <p class="editable" contenteditable="false" data-section="feature3_desc">
                <?php echo getContent($content, 'feature3_desc'); ?>
            </p>
        </div>

    </div>
</div>

<!-- SOLUTION -->
<div class="section cms-section">
    <?php if ($isAdmin): ?>
        <div class="cms-actions">
            <button class="edit-btn">✏️</button>
            <button class="save-btn" style="display:none;">💾</button>
        </div>
    <?php endif; ?>

    <h2>Our Solution</h2>

    <p class="editable center-text" contenteditable="false" data-section="solution">
        <?php echo getContent($content, 'solution'); ?>
    </p>
</div>

<?php include 'partials/footer.php'; ?>
<?php include 'partials/accessibility.php'; ?>

<!-- CMS SCRIPT -->
<?php if ($isAdmin): ?>
<script>
document.querySelectorAll(".cms-section").forEach(section => {

    const editBtn = section.querySelector(".edit-btn");
    const saveBtn = section.querySelector(".save-btn");
    const editableFields = section.querySelectorAll(".editable");

    let editMode = false;

    if (editBtn) {
        editBtn.addEventListener("click", () => {
            editMode = !editMode;

            editableFields.forEach(el => {
                el.contentEditable = editMode;
            });

            editBtn.innerText = editMode ? "❌" : "✏️";

            if (!editMode) {
                saveBtn.style.display = "none";
            }
        });
    }

    editableFields.forEach(el => {
        el.addEventListener("input", () => {
            if (editMode) {
                saveBtn.style.display = "inline-block";
            }
        });
    });

    if (saveBtn) {
        saveBtn.addEventListener("click", () => {

            let data = {};

            editableFields.forEach(el => {
                data[el.dataset.section] = el.innerText.trim();
            });

            fetch("save-content.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(data)
            })
            .then(res => res.text())
            .then(() => {
                alert("✅ Saved!");
                saveBtn.style.display = "none";
                editMode = false;

                editableFields.forEach(el => el.contentEditable = false);
                editBtn.innerText = "✏️";
            })
            .catch(() => alert("❌ Error saving"));
        });
    }

});
</script>
<?php endif; ?>

<!-- ✅ SLIDESHOW SCRIPT -->
<script>
let slideIndex = 0;
showSlides();

function showSlides() {
    let slides = document.querySelectorAll(".slides");

    if (slides.length === 0) return;

    slides.forEach(slide => slide.style.display = "none");

    slideIndex++;
    if (slideIndex > slides.length) {
        slideIndex = 1;
    }

    slides[slideIndex - 1].style.display = "block";

    setTimeout(showSlides, 4000);
}
</script>

</body>
</html>