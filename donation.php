<?php
$suggestedAmounts = [100, 250, 500, 1000];
$programs = ['General', 'Food Security Program', 'Clean Water Access', 'Shelter Assistance'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate | HopeReach</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="section donate-section">
    <h1>Make a Donation</h1>

    <form action="donation-process.php" method="POST" class="donation-form">

        <div class="form-group">
            <label for="program">Select Program</label>
            <select name="program" id="program" required>
                <?php foreach($programs as $prog): ?>
                    <option value="<?php echo strtolower($prog); ?>"><?php echo $prog; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select Amount</label>
            <div class="donation-amounts">
                <?php foreach($suggestedAmounts as $amt): ?>
                    <label class="amount-label" data-amount="<?php echo $amt; ?>">₱<?php echo number_format($amt); ?></label>
                <?php endforeach; ?>
            </div>
            <input type="number" name="custom_amount" id="custom_amount" placeholder="Or enter custom amount ₱0" min="1">
        </div>

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="donor_name" placeholder="Your Full Name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="donor_email" placeholder="Your Email" required>
        </div>

        <div class="form-group">
            <label>Select Payment Method</label>
            <div class="payment-container">
                <div class="payment-card" data-payment="gcash"><i class="fa-solid fa-mobile"></i><p>Gcash</p></div>
                <div class="payment-card" data-payment="paypal"><i class="fa-brands fa-paypal"></i><p>PayPal</p></div>
                <div class="payment-card" data-payment="bank"><i class="fa-solid fa-building-columns"></i><p>Bank Transfer</p></div>
            </div>
            <input type="hidden" name="payment_method" id="payment_method" required>
        </div>

        <button type="submit" class="btn">Donate Now</button>
    </form>
</div>

<?php include 'partials/footer.php'; ?>

<script>
// Amount selection
const amountLabels = document.querySelectorAll('.amount-label');
const customAmountInput = document.getElementById('custom_amount');

amountLabels.forEach(label => {
    label.addEventListener('click', () => {
        amountLabels.forEach(l => l.classList.remove('selected'));
        label.classList.add('selected');
        customAmountInput.value = label.dataset.amount;
    });
});

customAmountInput.addEventListener('input', () => {
    amountLabels.forEach(l => l.classList.remove('selected'));
});

// Payment selection
const paymentCards = document.querySelectorAll('.payment-card');
const paymentInput = document.getElementById('payment_method');

paymentCards.forEach(card => {
    card.addEventListener('click', () => {
        paymentCards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        paymentInput.value = card.dataset.payment;
    });
});

// Form validation
const donationForm = document.querySelector('.donation-form');
donationForm.addEventListener('submit', e => {
    const amount = parseFloat(customAmountInput.value);
    if (!amount || amount <= 0) {
        e.preventDefault();
        alert('Please enter a valid donation amount.');
        return;
    }
    if (!paymentInput.value) {
        e.preventDefault();
        alert('Please select a payment method.');
        return;
    }
});
</script>


<!-- ACCESSIBILITY -->
<?php include 'partials/accessibility.php'; ?>

</body>
</html>