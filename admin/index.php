<?php
require_once __DIR__ . '/../includes/header.php';

?>

<main class="page">

<section class="hero full-bleed fade-in">
    <div class="hero-content">
        <h1>Inventory that works the way your business does</h1>

        <p>
            Keep stock balanced, sales visible, and restocking simple with a modern dashboard built for real businesses.
        </p>

        <div class="hero-actions">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="btn btn-primary" href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/dashboard.php">
                    Go to Dashboard
                </a>
            <?php else: ?>
                <a class="btn btn-primary" href="<?php echo rtrim(BASE_URL, '/'); ?>/login.php">
                    Login to Start
                </a>
            <?php endif; ?>
        </div>

        <div class="hero-badges">
            <span>📦 Real-time stock</span>
            <span>📊 Sales insights</span>
            <span>⚡ Fast updates</span>
        </div>
    </div>

    <div class="hero-image-wrapper">
        <img class="hero-image"
             src="<?php echo rtrim(BASE_URL, '/'); ?>/assets/img/img1.jpg"
             alt="Inventory dashboard">
    </div>
</section>

<section class="cards fade-in">

    <div class="card">
        <img class="card-icon" src="<?php echo rtrim(BASE_URL, '/'); ?>/assets/img/img2.jpg">

        <span class="badge">Inventory</span>
        <div class="title">Centralized Stock Control</div>

        <p>
            Manage products, suppliers, and locations from one clean dashboard with real-time updates and simple workflows.
        </p>
    </div>

    <div class="card">
        <img class="card-icon" src="<?php echo rtrim(BASE_URL, '/'); ?>/assets/img/img3.png">

        <span class="badge">Analytics</span>
        <div class="title">Sales & Performance</div>

        <p>
            Track sales trends, top products, and margins to make smarter business decisions every day.
        </p>
    </div>

    <div class="card">
        <img class="card-icon" src="<?php echo rtrim(BASE_URL, '/'); ?>/assets/img/img4.jpg">

        <span class="badge">Automation</span>
        <div class="title">Bulk Tools & Speed</div>

        <p>
            Import, export, and update products in bulk so you save hours of manual work every week.
        </p>
    </div>

</section>

<section class="section fade-in">

    <div class="section-head">
        <h2 class="section-title">Run your business with confidence</h2>
        <p class="section-intro">
            Everything you need to manage inventory, track sales, and scale your operations from one place.
        </p>
    </div>

    <div class="feature-grid">

        <div class="feature-card">
            <h3>Real-time stock tracking</h3>
            <p>Always know what’s available, what’s running low, and what needs restocking instantly.</p>
        </div>

        <div class="feature-card">
            <h3>Smart analytics</h3>
            <p>Understand what sells, what doesn’t, and how to improve your profit margins.</p>
        </div>

        <div class="feature-card">
            <h3>Organized system</h3>
            <p>Keep everything structured with categories, suppliers, and clean product data.</p>
        </div>

    </div>

</section>

<section class="stats-panel fade-in">

    <div class="stat-tile">
        <p class="stat-number">Unlimited+</p>
        <p class="stat-label">Products managed with ease</p>
    </div>

    <div class="stat-tile">
        <p class="stat-number">24/7</p>
        <p class="stat-label">Access from anywhere</p>
    </div>

    <div class="stat-tile">
        <p class="stat-number">Scalable</p>
        <p class="stat-label">Built for growing businesses</p>
    </div>

</section>

<section class="cta-section fade-in">

    <h2>Ready to take control of your inventory?</h2>

    <p>
        Join businesses using this system to save time, reduce errors, and grow faster.
    </p>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <a class="btn btn-primary" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/dashboard.php">
            Open Dashboard
        </a>
    <?php else: ?>
        <a class="btn btn-primary" href="<?php echo rtrim(BASE_URL,'/'); ?>/login.php">
            Get Started
        </a>
    <?php endif; ?>

</section>

</main>

<?php if (empty($_SESSION['user_id'])): ?>
    
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>