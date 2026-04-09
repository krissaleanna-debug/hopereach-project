
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="topbar">
    <div class="logo">HopeReach</div>
    <div class="nav">
        <a href="home.php">Home</a>
        <a href="about.php"> About Us </a>
        <a href="programs.php">Programs</a>
        <a href="update.php">Updates</a>
        <a href="contact.php">Contact Us</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Avatar with dropdown for logged-in users -->
            <div class="avatar-dropdown">
                <?php if (!empty($_SESSION['profile_image']) && file_exists("assets/images/profiles/" . $_SESSION['profile_image'])): ?>
                 <img src="assets/images/profiles/<?php echo $_SESSION['profile_image']; ?>" class="navbar-avatar">
                <?php else: ?>
                 <div class="navbar-avatar-placeholder">
                    <i class="fa fa-user"></i>
                 </div>
                <?php endif; ?>
                <div class="dropdown-content">
                    <a href="dashboard.php">Dashboard</a>
                    <a href="edit-profile.php">Edit Profile</a>
                    <a href="contact_info.php">Contact Info</a>
                    <a href="payment_methods.php">Payment Methods</a>
                    <a href="impact.php">My Impact</a>
                    <a href="messages.php">Messages & Notifications</a>

                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>

                     <a href="admin/dashboard.php">Admin Panel</a>

                    <?php endif; ?>
                    <a href="auth/logout.php" style="color: #e63946;">Logout</a>
                </div>
            </div>

        <?php else: ?>
            <!-- Show login/register buttons if not logged in -->
            <a href="auth/account.php">Login / Register</a>
        <?php endif; ?>
    </div>
</div>