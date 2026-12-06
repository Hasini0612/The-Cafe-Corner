
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>

    <!-- Swiper CSS link -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Custom CSS file -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Header section starts -->

<section class="header">
    <a href="home.php" class="logo">The Cafe Corner ☕🌿</a>
    <nav class="navbar">
        <a href="index.php">home</a>
        <a href="about.php">About</a>
        <a href="package.php">Offers</a>
        <a href="book.php">Book</a>
    </nav>
    <div id="menu-btn" class="fas fa-bars"></div>
</section>
<!-- Header section ends -->

<!-- Home section starts -->
<section class="home">
    <div class="home-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide slide" style="background: url(images/coffee-hero-morning.svg) no-repeat;">
                <div class="content">
                    <span>Morning Vibes☕</span>
                    <h3>"Start your day with the perfect brew!"</h3>
                    <a href="package.php" class="btn">Sip & Explore</a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background: url(images/coffee-hero-cozy.svg) no-repeat;">
                <div class="content">
                    <span>A Cozy Escape 🌿</span>
                    <h3>"Sip, relax, and unwind in our cozy café."</h3>
                    <a href="package.php" class="btn">Sip & Explore</a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background: url(images/coffee-hero-takeaway.svg) no-repeat;">
                <div class="content">
                    <span>our Coffee, Your Way 🏡</span>
                    <h3>"Dine in or take away – enjoy your coffee anytime!"</h3>
                    <a href="package.php" class="btn">Sip & Explore</a>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>
<!-- Home section ends -->

<!-- Services section starts -->

<section class="services">

    <h1 class="heading-title">Our Specialties</h1>

    <div class="box-container">

        <div class="box">
            <h3>Gourmet Brews</h3>
        </div>

        <div class="box">
            <h3>Distinctive Flavors</h3>
        </div>

        <div class="box">
            <h3>Artisan Roasts</h3>
        </div>

        <div class="box">
            <h3>Velvety Lattes</h3>
        </div>

        <div class="box">
            <h3>Handcrafted Brews</h3>
        </div>

        <div class="box">
            <h3>Exquisite Espresso</h3>
        </div>
    </div>

</section>

<!-- Services section ends -->

<!-- Home about section starts -->

<section class="home-about">

    <div class="image">
        <img src="images/coffee-product-latte.svg" alt="Illustration of a latte">
    </div>
    <div class="content">
        <h3>about us</h3>
        <p>☕ Welcome to The Cafe Corner!
Your perfect spot for handcrafted coffee, delicious treats, and a cozy ambiance! At The Cafe Corner, we are passionate about serving the finest brews made from carefully selected beans, ensuring every sip is a delightful experience.

Whether you're here for a quick morning boost, a relaxed afternoon break, or a warm gathering with friends, we’ve got something special just for you. Enjoy our signature blends, freshly baked pastries, and comforting flavors that will make every visit unforgettable.

Sit back, sip, and savor the moment—your coffee escape starts here! ☕✨.</p>
        <a href="about.php" class="btn">read more</a>
    </div>
</section>
<!-- Home about section ends -->

<!-- Home packages section starts -->

<section class="home-packages">

   <h1 class="heading-title"> Menu Highlights </h1>

   <div class="box-container">

        <div class="box">
            <div class="image">
                <img src="images/coffee-product-espresso.svg" alt="Espresso illustration">
            </div>
            <div class="content">
                <h3>Espresso Bliss</h3>
                <p>Bold, rich, and intense, this shot of espresso delivers a perfect kick. A must-try for true coffee lovers! Price: $4.00. Perfect for a quick, energizing moment of pure coffee satisfaction.</p>
                <a href="book.php" class="btn">Order now</a>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="images/coffee-product-latte.svg" alt="Cappuccino illustration">
            </div>
            <div class="content">
                <h3>Americano Classic</h3>
                <p>Price: $4.50
Smooth and lightly brewed, our Americano offers a clean, pure coffee taste. Perfect for those who enjoy their coffee simple and strong.
Vibe: Ideal for those who appreciate simplicity and strength in their coffee break</p>
                <a href="book.php" class="btn">Order now</a>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="images/coffee-product-iced.svg" alt="Iced coffee illustration">
            </div>
            <div class="content">
                <h3>Velvet Cappuccino</h3>
                <p>Price: $5.00
A creamy espresso topped with velvety foam, delivering a delightful balance. The perfect mix of bold and smooth in every sip.
Vibe: Cozy, comforting, and perfect for a relaxed, smooth experience.</p>
                <a href="book.php" class="btn">Order now</a>
            </div>
        </div>
    </div>

    <div class="load-more"> <a href="package.php" class="btn">load more</a> </div>

</section>

<!-- Home packages section ends -->

<!-- Home offer section starts -->

<section class="home-offer">

    <div class="content">

        <h3>upto 20% off</h3>
        <p>Only for first top online customers... order now!!!!</p>
        <a href="book.php" class="btn">Order now</a>
    </div>
</section>
<!-- Home offer section ends -->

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
