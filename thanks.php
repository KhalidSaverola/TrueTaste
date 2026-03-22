<?php 
session_start(); 
$name = $_SESSION['user_data']['full_name'] ?? "Customer";
$address = ($_SESSION['user_data']['street'] ?? "[Address]") . ", " . ($_SESSION['user_data']['city'] ?? "");
$payment = $_POST['payment_method'] ?? "Not Selected";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueTaste - Thank You</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-section">
            <img src="truetastelogo.png" alt="Logo" class="header-logo">
            <span class="logo-text">TrueTaste</span>
        </div>
        <nav><a href="#">Products</a><a href="#">What's New</a><a href="#">FAQs</a></nav>
    </header>

    <div class="container" style="background-color: var(--sidebar-tan); justify-content: center;">
        <div class="thanks-container">
            <div class="check-circle">✓</div>
            <h1 style="font-size: 55px; font-weight: 900; margin: 10px 0;">Thank You for Your Order!</h1>
            <h2 style="font-size: 28px; font-weight: normal; margin-bottom: 30px;">Order Number : #123456</h2>
            
            <p style="font-size: 22px;">Shipping to: <b><?php echo $address; ?></b></p>
            <p style="font-size: 22px;">Payment: <b><?php echo $payment; ?></b></p>
            
            <br><br>
            <button onclick="location.href='index.php'" class="pay-btn" style="width: 350px; background: var(--header-tan); border: 1px solid #ccc;">Back to Home</button>
        </div>
    </div>
</body>
</html>