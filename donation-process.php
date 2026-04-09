<?php
session_start();
require_once __DIR__ . "/config/db_connect.php";

$program = $_POST['program'] ?? 'general';
$amount = $_POST['custom_amount'] ?? 0;
$payment = $_POST['payment_method'] ?? '';
$name = $_POST['donor_name'] ?? '';
$email = $_POST['donor_email'] ?? '';

$user_id = $_SESSION['user_id'] ?? null;

/* GET PROGRAM ID */
$stmt = $conn->prepare("SELECT program_id FROM Programs WHERE program_name = ?");
$stmt->bind_param("s", $program);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$program_id = $row['program_id'] ?? 1;

/* SAVE DONATION */
if ($user_id && $amount > 0) {

    $stmt = $conn->prepare("
        INSERT INTO Donations (user_id, program_id, amount)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iid", $user_id, $program_id, $amount);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Complete Donation</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="section" style="text-align:center">

<h1>Thank you <?php echo htmlspecialchars($name); ?>!</h1>
<p>Donation Amount: ₱<?php echo number_format($amount); ?></p>

<?php

if($payment == "gcash"){

?>

<h2>Pay using GCash</h2>

<p>Scan the QR code below using your GCash app.</p>

<img src="assets/images/gcash-qr.jpeg" width="250">

<p>Or send to:</p>

<strong>GCash Number: 09666473844</strong><br>
<strong>Account Name: HopeReach Foundation</strong>

<?php
}

elseif($payment == "paypal"){
?>

<h2>Pay with PayPal</h2>

<form action="https://www.paypal.com/donate" method="post" target="_top">

<input type="hidden" name="business" value="your-paypal-email@example.com">

<input type="hidden" name="amount" value="<?php echo $amount; ?>">

<input type="hidden" name="item_name" value="HopeReach Donation">

<button class="btn">Proceed to PayPal</button>

</form>

<?php
}

elseif($payment == "bank"){
?>

<h2>Bank Transfer</h2>

<p>Please transfer your donation to the bank account below:</p>

<strong>Bank: BDO</strong><br>
<strong>Account Name: HopeReach Foundation</strong><br>
<strong>Account Number: 987123654</strong>

<p>After payment, please email the receipt to:</p>

<strong>donations@hopereach.org</strong>

<?php
}
?>

<br><br>

<a href="home.php" class="btn">Return Home</a>

</div>

</body>
</html>