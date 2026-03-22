<?php 
session_start();
// This captures the data from the first page (index.php)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['user_data'] = $_POST; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueTaste - Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-section"><span class="logo-text">TrueTaste</span></div>
        <nav>
            <a href="#">Products</a>
            <a href="#">What's New</a>
            <a href="#">FAQs</a>
        </nav>
        <div class="header-right">
            <input type="text" class="search-bar" placeholder="Value">
            <button class="sign-in-btn">Sign in</button>
        </div>
    </header>

    <form action="thanks.php" method="POST">
        <div class="container">
            <div class="left-col">
                <h2>Payment Method</h2>
                <div class="payment-options">
                    <button type="button" class="pay-btn active" id="btn-cod" onclick="selectPayment('Cash on Delivery', 'btn-cod')">Cash on Delivery</button>
                    <button type="button" class="pay-btn" id="btn-wallet" onclick="selectPayment('E-wallet', 'btn-wallet')">E-wallet</button>
                    <button type="button" class="pay-btn" id="btn-online" onclick="selectPayment('Online Payment', 'btn-online')">Online Payment</button>
                </div>

                <input type="hidden" name="payment_method" id="selected-payment" value="Cash on Delivery">
                
                <h2>Card Details (if applicable)</h2>
                <input type="text" name="card_info" placeholder="Enter details here..." style="height: 60px; background: white; border-radius: 10px; width: 100%; border: 1px solid #fff; padding: 10px; box-sizing: border-box;">
            </div>

            <div class="right-col">
                <h1 style="font-family: serif; font-size: 36px; margin-top: 0;">Order Summary</h1>
                <div style="line-height: 2;">
                    <p>Item 1 (Qty: 1) <span style="float:right;">- [Price]</span></p>
                    <p>Item 2 (Qty: 2) <span style="float:right;">- [Price]</span></p>
                    <hr>
                    <p>Subtotal</p>
                    <p>Shipping Fee</p>
                    <hr>
                    <h2 style="font-size: 32px;">TOTAL: <span style="float:right;">[AMOUNT]</span></h2>
                </div>
                <button type="submit" class="btn-large">Place Order</button>
            </div>
        </div>
    </form>

    <script>
    function selectPayment(methodName, buttonId) {
        // 1. Remove 'active' class from all buttons
        const allButtons = document.querySelectorAll('.pay-btn');
        allButtons.forEach(btn => btn.classList.remove('active'));

        // 2. Add 'active' class to the one we just clicked
        document.getElementById(buttonId).classList.add('active');

        // 3. Update the hidden input so PHP knows what was picked
        document.getElementById('selected-payment').value = methodName;
    }
    </script>
</body>
</html>