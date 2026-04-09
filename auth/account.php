<?php
session_start();
require_once __DIR__ . "/../config/db_connect.php";

// Redirect if already logged in
if(isset($_SESSION['user_id']) && isset($_GET['donate'])){
    header("Location: ../donation.php");
    exit();
} elseif(isset($_SESSION['user_id'])){
    header("Location: ../dashboard.php");
    exit();
}

$loginMessage = "";
$signupMessage = "";

// Handle Login
if(isset($_POST['action']) && $_POST['action'] === 'login'){
    $email = trim($_POST['login_email']);
    $password = $_POST['login_password'];

    $stmt = $conn->prepare("SELECT * FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password_hash'])){
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] === 'admin'){
                header("Location: ../home.php");
            } else {
                header("Location: ../home.php");
            }
            exit();
        } else {
            $loginMessage = "Incorrect password.";
        }
    } else {
        $loginMessage = "No account found with that email.";
    }
    $stmt->close();
}

// Handle Signup
if(isset($_POST['action']) && $_POST['action'] === 'signup'){
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];

    if(empty($first_name) || empty($last_name) || empty($email) || empty($password)){
        $signupMessage = "All fields are required!";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT * FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows > 0){
            $signupMessage = "Email already in use.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO Users (first_name,last_name,email,password_hash) VALUES (?,?,?,?)");
            $stmt2->bind_param("ssss",$first_name,$last_name,$email,$hashed_password);
            if($stmt2->execute()){
                $signupMessage = "Signup successful! You can now log in.";
            } else {
                $signupMessage = "Error: " . $stmt2->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HopeReach | Account</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-wrapper">
    <div class="auth-header">
        <h1>Join the Mission</h1>
        <p>Login or create an account to make a difference with HopeReach.</p>
    </div>

    <div class="auth-container">
        <!-- LOGIN CARD -->
        <div class="auth-card">
            <div class="card-title">Login</div>
            <?php if($loginMessage != ""): ?>
                <div class="error-box"><?php echo $loginMessage; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <input type="hidden" name="action" value="login">
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="login_email" placeholder="email@example.com" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="login_password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="auth-btn">Log In</button>
            </form>
        </div>

        <div class="auth-divider"><span>OR</span></div>

        <!-- SIGNUP CARD -->
        <div class="auth-card signup-card">
            <div class="card-title">Create Account</div>
            <?php if($signupMessage != ""): ?>
                <div class="error-box" style="background-color:#e6f4ea; color:#2e7d32;"><?php echo $signupMessage; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <input type="hidden" name="action" value="signup">
                <div class="input-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" placeholder="John" required>
                </div>
                <div class="input-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" placeholder="Doe" required>
                </div>
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="email@example.com" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Choose a strong password" required>
                </div>
                <button type="submit" class="auth-btn signup-btn">Create Account</button>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<?php include '../partials/footer.php'; ?>

<!-- ACCESSIBILITY -->
<?php include '../partials/accessibility.php'; ?>

</body>
</html>