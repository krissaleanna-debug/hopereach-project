<?php
// about.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HopeReach | About Us</title>

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include 'partials/navbar.php'; ?>


<!-- ABOUT INTRO -->
<div class="about-header">

    <h1>About HopeReach</h1>

    <p>
        HopeReach is a high-impact digital ecosystem designed to bridge the gap between global
        resources and local needs. We believe that poverty is a logistics problem as much as
        a financial one. By leveraging real-time data and a transparent giving infrastructure,
        we connect donors and volunteers directly to the front lines of poverty alleviation.

        Our platform ensures that essential aid such as food, water, and shelter are never
        stalled by bureaucracy, reaching those who need it most with efficiency,
        accountability, and transparency.
    </p>

</div>


<!-- MISSION AND VISION -->
<div class="section mission-vision">

    <div class="mv-container">

        <div class="mv-card">
            <i class="fa-solid fa-hand-holding-heart"></i>

            <h3>Our Mission</h3>

            <p>
                To democratize the fight against poverty by providing a transparent platform
                that equips donors and volunteers to deliver life-sustaining resources
                directly to underserved communities, ensuring dignity and equal access
                for all.
            </p>
        </div>


        <div class="mv-card">
            <i class="fa-solid fa-globe"></i>

            <h3>Our Vision</h3>

            <p>
                A world where socioeconomic barriers no longer dictate access to essential
                human needs, and where technology empowers a global community to achieve
                a future of zero poverty through radical transparency and collective action.
            </p>
        </div>

    </div>

</div>


<!-- TEAM SECTION -->
<div class="section">

    <h2>Meet the Hope Crew</h2>

    <p style="text-align:center;">
        The team behind HopeReach dedicated to designing, building, and
        shaping the platform’s mission to create meaningful social impact.
    </p>

    <div class="team-container">

        <div class="team-member">
            <img src="assets/images/member1.jpg" alt="Ashley Mae Batulat">

            <h3>Ashley Mae Batulat</h3>

            <p>
                <i class="fa-solid fa-lightbulb role-icon"></i>
                Strategy, Goals & Problem-Definition Lead
            </p>

            <p><strong>Hustler</strong></p>
        </div>


        <div class="team-member">
            <img src="assets/images/member2.JPG" alt="Krissa Leanna Paraiso">

            <h3>Krissa Leanna Paraiso</h3>

            <p>
                <i class="fa-solid fa-code role-icon"></i>
                Technical Development Lead
            </p>

            <p><strong>Hacker</strong></p>
        </div>


        <div class="team-member">
            <img src="assets/images/member3.jpg" alt="Hyacinth Diwa">

            <h3>Hyacinth Diwa</h3>

            <p>
                <i class="fa-solid fa-palette role-icon"></i>
                Design & User Experience Lead
            </p>

            <p><strong>Hipster</strong></p>
        </div>

    </div>

</div>


<?php include 'partials/footer.php'; ?>

<!-- ACCESSIBILITY -->
<?php include 'partials/accessibility.php'; ?>

</body>
</html>