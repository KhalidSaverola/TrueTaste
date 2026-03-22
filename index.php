<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo-section"><span class="logo-text">TrueTaste</span></div>
        <nav><a href="#">Products</a><a href="#">What's New</a><a href="#">FAQs</a></nav>
        <div class="header-right">
            <input type="text" class="search-bar" placeholder="Value">
            <button class="sign-in-btn">Sign in</button>
        </div>
    </header>

    <form action="payment.php" method="POST">
        <div class="container">
            <div class="left-col">
                <h2>Customer Information</h2>
                <input type="text" name="name" placeholder="Full Name" required>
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
                <h2>Delivery Address</h2> <div style="margin-bottom: 20px;">
                    <label><input type="radio" name="shipping" value="Standard" checked> Standard Shipping (3-5 Days)</label><br><br>
                    <label><input type="radio" name="shipping" value="Express"> Express Shipping (1-2 Days)</label>
                </div>
                <div style="background: var(--active-red); padding: 15px; opacity: 0.5;">
                    Estimated Delivery: [Date]
                </div>
                <button type="submit" class="btn-large">Continue to Payment</button>
            </div>
        </div>
    </form>
</body>
</html>