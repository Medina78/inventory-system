<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getDB();

$totalCategories = 0;
$totalProducts = 0;
$latestCategory = 'None';

try {

    $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

    $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

    $latestCategory = $pdo->query("
        SELECT name
        FROM categories
        ORDER BY created_at DESC
        LIMIT 1
    ")->fetchColumn() ?: 'None';

    $stmt = $pdo->query("
        SELECT
            c.*,
            COUNT(p.id) AS total_products
        FROM categories c
        LEFT JOIN products p
        ON p.category_id = c.id
        GROUP BY c.id
        ORDER BY c.name
    ");

    $items = $stmt->fetchAll();

} catch (Exception $e) {
    $items = [];
}
?>

<style>


.categories-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:24px;
    margin-top:28px;
}

.category-card{
    background:#fff;
    border-radius:24px;
    padding:24px;
    box-shadow:0 15px 40px rgba(43,34,104,.08);
    border:1px solid rgba(123,94,248,.08);
    transition:.3s ease;
    position:relative;
    overflow:hidden;
}

.category-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(90deg,#7b5ef8,#4f8cff);
}

.category-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 45px rgba(43,34,104,.18);
}

.category-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.category-header h3{
    font-size:22px;
    color:#1f2851;
    font-weight:700;
}

.category-meta{
    color:#6d769d;
    margin:10px 0;
    font-size:15px;
}

.category-actions{
    display:flex;
    gap:10px;
}

.action-link{
    text-decoration:none;
    padding:8px 14px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.action-link.edit{
    background:#ece8ff;
    color:#6f4ff2;
}

.action-link.edit:hover{
    background:#7b5ef8;
    color:white;
}

.action-link.delete{
    background:#ffe9ec;
    color:#d44b5f;
}

.action-link.delete:hover{
    background:#d44b5f;
    color:white;
}

.cards{
    margin:28px 0;
}

.card .title{
    color:#7d86a8;
    font-size:15px;
}

.card .value{
    margin-top:10px;
    font-size:32px;
    font-weight:700;
    color:#1f2851;
}

.empty-state{
    background:white;
    border-radius:24px;
    padding:70px 30px;
    text-align:center;
    margin-top:30px;
    box-shadow:0 15px 35px rgba(43,34,104,.08);
}

.empty-state p{
    font-size:18px;
    color:#7b82a7;
}

.empty-state a{
    color:#7b5ef8;
    text-decoration:none;
    font-weight:700;
}

.empty-state a:hover{
    text-decoration:underline;
}

</style>

<section class="products-hero fade-in">

    <div>
        <span class="dashboard-badge">🏷️ Category Center</span>

        <h1>Categories</h1>

        <p>
            Organize your inventory into categories,
            making your products easier to manage and find.
        </p>
    </div>

    <a class="btn btn-primary product-add-btn"
       href="<?php echo rtrim(BASE_URL,'/'); ?>/includes/add-category.php">
        + Add Category
    </a>

</section>

<div class="cards">

    <div class="card">
        <div class="title">Total Categories</div>
        <div class="value"><?php echo $totalCategories; ?></div>
    </div>

    <div class="card">
        <div class="title">Products in Inventory</div>
        <div class="value"><?php echo $totalProducts; ?></div>
    </div>

    <div class="card">
        <div class="title">Latest Category</div>
        <div class="value"><?php echo htmlspecialchars($latestCategory); ?></div>
    </div>

</div>

	<?php if ($items): ?>
		<div class="categories-grid">
		<?php foreach ($items as $item): ?>
			<div class="category-card">

    <div class="category-header">

        <h3><?php echo htmlspecialchars($item['name']); ?></h3>

        <div class="category-actions">
            <a href="#" class="action-link edit">Edit</a>
            <a href="#" class="action-link delete">Delete</a>
        </div>

    </div>

    <div style="margin-top:16px;">
        <span style="
            background:#f3efff;
            color:#6f4ff2;
            padding:8px 14px;
            border-radius:30px;
            font-size:14px;
            font-weight:700;
            display:inline-block;">
            📦 <?php echo $item['total_products']; ?>
            Product<?php echo $item['total_products'] != 1 ? 's' : ''; ?>
        </span>
    </div>

    <p class="category-meta">
        📅 Created:
        <?php echo date('M d, Y', strtotime($item['created_at'])); ?>
    </p>

    <p class="category-meta">
        🔄 Updated:
        <?php echo date('M d, Y', strtotime($item['updated_at'])); ?>
    </p>

</div>
		<?php endforeach; ?>
		</div>
	<?php else: ?>
		<div class="empty-state">
			<p>No categories found. <a href="#">Create your first category</a></p>
		</div>
	<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

