<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';


$pdo = getDB();

$search = trim($_GET['q'] ?? '');

$products = [];


if($search !== ''){

    $stmt = $pdo->prepare("
        SELECT 
            products.*,
            categories.name AS category_name
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id
        WHERE products.name LIKE ?
        ORDER BY products.name ASC
    ");

    $stmt->execute([
        "%$search%"
    ]);

    $products = $stmt->fetchAll();

}

?>


<section class="products-hero fade-in">

    <div>

        <span class="dashboard-badge">
            🔍 Search Results
        </span>

        <h1>
            <?php echo htmlspecialchars($search); ?>
        </h1>

        <p>
            Products matching your search.
        </p>

    </div>

</section>


<div class="search-results-grid">

<?php if($products): ?>

<?php foreach($products as $p): ?>

<div class="search-product-card">


<?php if(!empty($p['image'])): ?>

<img 
class="search-product-image"
src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/uploads/products/<?php echo htmlspecialchars($p['image']); ?>"
alt="<?php echo htmlspecialchars($p['name']); ?>">

<?php else: ?>

<div class="search-no-image">
No Image
</div>

<?php endif; ?>


<div class="search-product-info">

<h3>
<?php echo htmlspecialchars($p['name']); ?>
</h3>


<span class="category-badge">
📂 <?php echo htmlspecialchars($p['category_name'] ?? 'No category'); ?>
</span>


<p>
💰 $<?php echo htmlspecialchars($p['price']); ?>
</p>


<p>
📦 Stock:
<?php echo htmlspecialchars($p['stock']); ?>
</p>


<a class="btn btn-primary"
href="<?php echo rtrim(BASE_URL,'/'); ?>/includes/edit.php?id=<?php echo $p['id']; ?>">
Edit
</a>


</div>


</div>

<?php endforeach; ?>

<?php else: ?>

<div class="empty-state">
<p>No products found.</p>
</div>

<?php endif; ?>

</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>