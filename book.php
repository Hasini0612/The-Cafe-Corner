
<?php
session_start();

if (empty($_SESSION['order_token'])) {
    $_SESSION['order_token'] = bin2hex(random_bytes(32));
}

$orderErrors = $_SESSION['order_errors'] ?? [];
$orderValues = $_SESSION['order_values'] ?? [];
$orderSuccess = $_SESSION['order_success'] ?? '';
unset($_SESSION['order_errors'], $_SESSION['order_values'], $_SESSION['order_success']);

function escapeOrderValue($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>book</title>

    <!----swiper css link--->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>


    <!--font awesome cdn link--->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!------custom css file----->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!----header section starts---->

<section class="header">

<a href="home.php" class="logo">The Cafe Corner ☕🌿</a>

<nav class="navbar">
   <a href="index.php">home</a>
   <a href="about.php">About</a>
   <a href="package.php">Offers</a>
   <a href="book.php">Book</a>
</nav>

<div id="menu-btn" class="fas fa-bars" role="button" tabindex="0" aria-label="Toggle navigation" aria-expanded="false"></div>
</section>


<!----header section ends---->

<div class="heading" style="background:url(images/coffee-hero-takeaway.svg)no-repeat">
    <h1>Order now</h1>
</div>

<!--booking section starts--->

<section class="booking">

   <h2 class="heading-title">Order Your Coffee</h2>

   <?php if ($orderSuccess !== ''): ?>
      <p class="form-message success-message" role="status"><?= escapeOrderValue($orderSuccess) ?></p>
   <?php endif; ?>
   <?php if ($orderErrors): ?>
      <div class="form-message error-message" role="alert">
         <p>Please correct the following:</p>
         <ul>
            <?php foreach ($orderErrors as $error): ?>
               <li><?= escapeOrderValue($error) ?></li>
            <?php endforeach; ?>
         </ul>
      </div>
   <?php endif; ?>
   <p class="form-message privacy-notice" role="note">
      Demo only: this form stores order details in your local database. Use test information, not real customer data.
      <a href="privacy.php">Read the privacy notice.</a>
   </p>

   <form action="book_form.php" method="post" class="book-form">
      <input type="hidden" name="csrf_token" value="<?= escapeOrderValue($_SESSION['order_token']) ?>">

      <div class="flex">
        <div class="inputbox">
            <span>name :</span>
            <input type="text" placeholder="Enter your name" name="name" value="<?= escapeOrderValue($orderValues['name'] ?? '') ?>" required maxlength="100" autocomplete="name">
        </div>
      <div class="inputbox">
            <span>email :</span>
            <input type="email" placeholder="Enter your email" name="email" value="<?= escapeOrderValue($orderValues['email'] ?? '') ?>" required maxlength="254" autocomplete="email">
        </div>
        <div class="inputbox">
            <span>phone :</span>
            <input type="tel" placeholder="Enter your phone number" name="phone" value="<?= escapeOrderValue($orderValues['phone'] ?? '') ?>" required maxlength="10" pattern="[0-9]{7,10}" autocomplete="tel">
        </div>
        <div class="inputbox">
            <span>address :</span>
            <input type="text" placeholder="Enter your address" name="address" value="<?= escapeOrderValue($orderValues['address'] ?? '') ?>" required maxlength="255" autocomplete="street-address">
        </div>
        <div class="inputbox">
            <span>Type of Coffee :</span>
            <input type="text" placeholder="Enter your coffee choice" name="coffee_name" value="<?= escapeOrderValue($orderValues['coffee_name'] ?? '') ?>" required maxlength="100">
        </div>
        <div class="inputbox">
            <span>Special instructions (optional):</span>
            <input type="text" placeholder="Any special instructions?" name="special_instructions" value="<?= escapeOrderValue($orderValues['special_instructions'] ?? '') ?>" maxlength="255">
        </div>
        <div class="inputbox">
            <span>Order method:</span>
            <select name="method_name" required>
                <option value="">Choose an order method</option>
                <option value="Take Away" <?= ($orderValues['method_name'] ?? '') === 'Take Away' ? 'selected' : '' ?>>Take Away</option>
                <option value="Dine-in" <?= ($orderValues['method_name'] ?? '') === 'Dine-in' ? 'selected' : '' ?>>Dine-in</option>
            </select>
        </div>
        <div class="inputbox">
            <span>Delivery address (optional for dine-in):</span>
            <input type="text" placeholder="Enter your delivery address" name="deliver_address" value="<?= escapeOrderValue($orderValues['deliver_address'] ?? '') ?>" maxlength="255" autocomplete="street-address">
        </div>
     </div>

     <input type="submit" value="Place order" class="btn">

   </form>


</section>

<!--booking section ends--->

<!-- Footer section starts -->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="index.php"> <i class="fas fa-angle-right"></i> home</a>
            <a href="about.php"> <i class="fas fa-angle-right"> </i> about</a>
            <a href="package.php"> <i class="fas fa-angle-right"> </i> package</a>
            <a href="book.php"> <i class="fas fa-angle-right"></i> book</a>
        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href="#"> <i class="fas fa-angle-right"></i> Ask Questions</a>
            <a href="#"> <i class="fas fa-angle-right"></i> About Us</a>
            <a href="privacy.php"> <i class="fas fa-angle-right"></i> Privacy Notice</a>
            <a href="#"> <i class="fas fa-angle-right"></i> Terms Of Use</a>
        </div>

        <div class="box">
            <h3>contact info</h3>
            <a href="privacy.php"> <i class="fas fa-phone"></i> Add a public phone number before launch</a>
            <a href="mailto:hello@example.com"> <i class="fas fa-envelope"></i> hello@example.com</a>
            <a href="#"> <i class="fas fa-map"></i>  Sri Lanka </a>
        </div>

        <div class="box">
            <h3>follow us</h3>
            <a href="#"> <i class="fab fa-facebook"></i> facebook</a>
            <a href="#"> <i class="fab fa-instagram"></i> instagram</a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter</a>
            <a href="#"> <i class="fab fa-linkedin"></i> linkedin</a>
        </div>
    </div>
    <div class="credit"> Created by <span>The Cafe Corner</span> | All rights reserved! </div>
</section>
<!-- Footer section ends -->

<!-- Swiper JS link -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Custom JS file link -->
<script src="script.js"></script>

</body>
</html>