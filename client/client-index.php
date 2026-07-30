<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

require_once __DIR__ . '/../includes/header.php';

?>

<main class="page">


<section class="hero full-bleed fade-in">

    <div class="hero-content">

        <span class="dashboard-badge">
            ⚡ NovaTech Store
        </span>


        <h1>
            Upgrade your setup with the latest technology
        </h1>


        <p>
            Discover powerful computers, premium accessories, and modern tech solutions designed for gaming, work, and everyday life.
        </p>


        <div class="hero-actions">

            <a class="btn btn-primary" href="<?php echo rtrim(BASE_URL,'/'); ?>/shop.php">
                Shop Now
            </a>


            <a class="btn btn-ghost" href="<?php echo rtrim(BASE_URL,'/'); ?>/contact.php">
                Contact Us
            </a>

        </div>


        <div class="hero-badges">

            <span>
                💻 Premium Technology
            </span>

            <span>
                🚚 Fast Delivery
            </span>

            <span>
                🔒 Secure Shopping
            </span>

        </div>


    </div>



    <div class="hero-image-wrapper">

        <img class="hero-image"
        src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/img01.jpg"
        alt="NovaTech products">

    </div>


</section>



<section class="cards fade-in">


<div class="card">

<img class="card-icon"
src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/gaming.jpg">


<span class="badge">
Gaming
</span>


<div class="title">
Build Your Ultimate Setup
</div>


<p>
Explore powerful hardware and accessories made for gamers who want the best experience.
</p>


</div>



<div class="card">


<img class="card-icon"
src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/computers.jpg">


<span class="badge">
Computers
</span>


<div class="title">
Technology For Everyone
</div>


<p>
Find reliable devices for studying, working, creating, and entertainment.
</p>


</div>



<div class="card">


<img class="card-icon"
src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/accessories.jpg">


<span class="badge">
Accessories
</span>


<div class="title">
Complete Your Setup
</div>


<p>
Discover keyboards, mice, monitors, and accessories that improve your daily workflow.
</p>


</div>


</section>




<section class="section fade-in">


<div class="section-head">

<h2 class="section-title">
Why Choose NovaTech?
</h2>


<p class="section-intro">
We make technology shopping simple, secure, and enjoyable.
</p>


</div>



<div class="feature-grid">


<div class="feature-card">

<h3>
Quality Products
</h3>

<p>
We provide carefully selected technology products for every type of user.
</p>

</div>



<div class="feature-card">

<h3>
Easy Shopping
</h3>

<p>
Browse products, save favorites, and manage your cart with a simple experience.
</p>

</div>



<div class="feature-card">

<h3>
Customer Support
</h3>

<p>
Need help choosing the right product? Our team is ready to assist.
</p>

</div>


</div>


</section>




<section class="stats-panel fade-in">


<div class="stat-tile">

<p class="stat-number">
100+
</p>

<p class="stat-label">
Technology Products
</p>

</div>



<div class="stat-tile">

<p class="stat-number">
Fast
</p>

<p class="stat-label">
Shopping Experience
</p>

</div>



<div class="stat-tile">

<p class="stat-number">
24/7
</p>

<p class="stat-label">
Customer Access
</p>

</div>


</section>




<section class="cta-section fade-in">


<h2>
Ready to upgrade your technology?
</h2>


<p>
Explore NovaTech and find the perfect products for your setup.
</p>


<a class="btn btn-primary"
href="<?php echo rtrim(BASE_URL,'/'); ?>/shop.php">

Start Shopping

</a>


</section>



</main>



<?php require_once __DIR__ . '/../includes/footer.php'; ?>