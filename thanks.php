<?php 
session_start(); 
$address = $_SESSION['user_data']['street'] . ", " . $_SESSION['user_data']['city'];
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-section"><span class="logo-text">TrueTaste</span></div>
        <nav><a href="#">Products</a><a href="#">What's New</a><a href="#">FAQs</a></nav>
    </header>

    <div class="thanks-container">
        <div class="check-icon">✓</div>
        <h1 style="font-size: 48px; margin: 20px 0;">Thank You for Your Order!</h1>
        <h2 style="font-weight: normal;">Order Number : #123456</h2>
        <p>Shipping to: <strong><?php echo $address; ?></strong></p>
        <p>Payment: <strong>Cash on Delivery</strong></p>
        
        <br><br>
        <button onclick="location.href='index.php'" class="pay-btn" style="width: 300px; background: var(--header-tan);">Back to Home</button>
    </div>
</body>
</html>