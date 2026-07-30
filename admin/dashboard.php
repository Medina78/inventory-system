<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/header.php';
?>

<?php
require_once __DIR__ . '/../includes/db.php';

$pdo = getDB();
$totalProducts = 0; $totalStock = 0; $totalSales = 0;
try {
    $r = $pdo->query('SELECT COUNT(*) as c FROM products')->fetch();
    $totalProducts = $r['c'] ?? 0;
} catch (Exception $e) {}

$recentSales = [];
$recentProducts = [];
$lowStockItems = [];
try {
   $stmt = $pdo->query("
SELECT
id,
total_amount,
created_at
FROM sales
ORDER BY created_at DESC
LIMIT 6
");

$recentSales = $stmt->fetchAll();
} catch (Exception $e) {
try {
$stmt = $pdo->query("
SELECT 
sales.id,
sales.total_amount,
sales.created_at,
users.name
FROM sales
INNER JOIN users
ON sales.user_id = users.id
ORDER BY sales.created_at DESC
LIMIT 6
");

$recentSales = $stmt->fetchAll();

} catch (Exception $e) {}
    $recentProducts = $stmt->fetchAll();
} catch (Exception $e) {}
try {
    $stmt = $pdo->query("SELECT id, name, stock FROM products WHERE stock IS NOT NULL AND stock <= 5 ORDER BY stock ASC LIMIT 6");
    $lowStockItems = $stmt->fetchAll();
} catch (Exception $e) {}
try {
    $r = $pdo->query('SELECT SUM(stock) as s FROM products')->fetch();
    $totalStock = $r['s'] ?? 0;
} catch (Exception $e) {}
try {
    $r = $pdo->query('SELECT SUM(total_amount) as t FROM sales')->fetch();
    $totalSales = $r['t'] ?? 0;
} catch (Exception $e) {}
?>

<section class="dashboard-hero fade-in">

    <div>
        <span class="dashboard-badge">✨ Control Center</span>

        <h1>Admin Dashboard</h1>

        <p>
            Monitor inventory, track sales performance, and manage your products
            from one powerful workspace.
        </p>
    </div>

    <a class="btn btn-primary dashboard-btn"
       href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/products.php">
        Manage Products →
    </a>

</section>

        <div class="cards">
            <div class="card" id="card-products">
                <div class="title">Total Products</div>
                <div class="value"><?php echo intval($totalProducts); ?></div>
            </div>
            <div class="card" id="card-stock">
                <div class="title">Total Stock</div>
                <div class="value"><?php echo intval($totalStock); ?></div>
            </div>
            <div class="card" id="card-low">
                <div class="title">Low Stock Items</div>
                <div class="value"><?php echo count($lowStockItems); ?></div>
            </div>
            <div class="card">
                <div class="title">Total Sales</div>
                <div class="value">
                    $<?php echo number_format(floatval($totalSales),2); ?>
                </div>
            </div>
        </div>
        </div>

        <div class="dashboard-content-grid">
            <div>
                <div class="card table-wrap">
                    <h3 style="margin:0 0 10px">Sales</h3>
                    <canvas id="dashboard-chart" height="120"></canvas>
                    <table style="width:100%;margin-top:12px">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Sale ID</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($recentSales)): foreach ($recentSales as $s): ?>
                            <tr>
                               <tr>
    <td><?php echo date('Y-m-d', strtotime($s['created_at'])); ?></td>

    <td>#<?php echo $s['id']; ?></td>

    <td class="text-right">
        $<?php echo number_format($s['total_amount'],2); ?>
    </td>
</tr>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="3" class="muted">No recent sales</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

               <div class="card table-wrap" style="margin-top:14px">

<h3 style="margin:0 0 10px">Recent Products</h3>

<table>

<table style="width:100%">
<thead>
<tr>
<th>Product</th>
<th>Stock</th>
<th class="text-right">Price</th>
</tr>
</thead>

<tbody>

<?php if(count($recentProducts)): ?>

<?php foreach($recentProducts as $p): ?>

<tr>

<td>
<?php echo htmlspecialchars($p['name']); ?>
</td>

<td>
<?php echo intval($p['stock']); ?>
</td>

<td class="text-right">
$<?php echo number_format($p['price'],2); ?>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="3" class="muted">
No recent products
</td>
</tr>

<?php endif; ?>

</tbody>

</table>
</div>
</div>
            <aside>
                <div class="card">
                    <h4 style="margin:0 0 10px">Low Stock</h4>
                    <aside>

<div class="low-stock-card">

    <div class="low-stock-header">
        <div>
            <span class="stock-icon">⚠️</span>
            <h4>Low Stock Alert</h4>
        </div>

        <span class="stock-count">
            <?php echo count($lowStockItems); ?>
        </span>
    </div>


    <div id="low-stock-list">

    <?php if (count($lowStockItems)): ?>

        <?php foreach ($lowStockItems as $it): ?>

        <div class="stock-item">

            <div>
                <strong>
                <?php echo htmlspecialchars($it['name']); ?>
                </strong>

                <small>
                Remaining stock
                </small>
            </div>


            <span class="stock-number">
                <?php echo intval($it['stock']); ?>
            </span>

        </div>

        <?php endforeach; ?>


    <?php else: ?>

        <div class="empty-stock">
            ✅ Everything is stocked!
        </div>

    <?php endif; ?>

    </div>


    <div class="stock-actions">

        <a class="btn btn-primary"
        href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/products.php">
        Add Product
        </a>


        <a class="btn btn-ghost"
        href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/categories.php">
        Categories
        </a>

    </div>


</div>

</aside>
                    <?php if (count($lowStockItems)): ?>
                        <ul style="margin:0;padding-left:18px">
                        <?php foreach ($lowStockItems as $it): ?>
                            <li><?php echo htmlspecialchars($it['name']); ?> — <strong><?php echo intval($it['stock']); ?></strong></li>
                        <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="muted">No low-stock items</div>
                    <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

