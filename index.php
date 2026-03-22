<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueTaste - Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-section">
            <img src="truetastelogo.png" alt="Logo" class="header-logo">
            <span class="logo-text">TrueTaste</span>
        </div>
        <nav><a href="#">Products</a><a href="#">What's New</a><a href="#">FAQs</a></nav>
        <div class="header-right">
            <i class="fa-solid fa-cart-shopping cart-icon"></i>
            
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Value">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
            </div>
            
            <button class="sign-in-btn">Sign in</button>
        </div>
    </header>

    <form action="payment.php" method="POST">
        <div class="container">
            <div class="left-col">
                <h2>Customer Information</h2>
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>

                <h2>Delivery Address</h2>
                <input type="text" name="street" placeholder="Street" required>
                <input type="text" name="city" placeholder="City" required>
                <div class="address-grid">
                    <input type="text" name="province" placeholder="Province">
                    <input type="text" name="zip" placeholder="Zip Code">
                </div>
            </div>

            <div class="right-col">
                <h2>Delivery Address</h2>
                <div style="font-size: 22px; line-height: 2;">
                    <label><input type="radio" name="shipping" value="Standard" checked> <b>Standard Shipping (3-5 Days)</b></label><br>
                    <label><input type="radio" name="shipping" value="Express"> <b>Express Shipping (1-2 Days)</b></label>
                </div>
                
                <div class="delivery-box">
                    Estimated Delivery: [Date]
                </div>

                <button type="submit" class="btn-large">Continue to Payment</button>
            </div>
        </div>
    </form>
</body>
</html>