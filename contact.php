<?php
// contact.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HopeReach | Contact</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<!-- Hero Header -->
<div class="contact-header">
    <h1>Contact Us</h1>
    <p>We’d love to hear from you! Reach out for questions, suggestions, or support.</p>
</div>

<!-- Contact Form Section -->
<div class="contact-container">
    <div class="contact-card">
        <form action="contact_submit.php" method="POST">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" placeholder="Your full name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="you@example.com" required>

            <label for="message">Message</label>
            <textarea name="message" id="message" rows="6" placeholder="Write your message here..." required></textarea>

            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

<!-- ACCESSIBILITY -->
<?php include 'partials/accessibility.php'; ?>

</body>
</html>