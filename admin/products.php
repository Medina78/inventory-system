<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getDB();
try {
	$stmt = $pdo->query('
    SELECT 
        products.id,
        products.name,
        products.price,
        products.stock,
        products.image,
        products.created_at,
        products.updated_at,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    LIMIT 200
');
	$products = $stmt->fetchAll();
} catch (Exception $e) {
	$products = [];
}
?>

<section class="products-hero fade-in">

    <div>
        <span class="dashboard-badge">📦 Inventory Center</span>

        <h1>Products</h1>

        <p>
            Manage your inventory, update product details,
            and keep track of your stock levels easily.
        </p>
    </div>


    <a class="btn btn-primary product-add-btn"
       href="<?php echo rtrim(BASE_URL, '/'); ?>/includes/add.php">
        + Add Product
    </a>

</section>

<div class="card table-wrap">
	<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
		<div class="muted">Manage items in inventory</div>
		<div class="table-actions">

<a class="btn btn-ghost"
href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/products.php">
↻ Refresh
</a>


</div>
	</div>

		<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Created</th>
            <th>Updated</th>
            <th>Actions</th>
        </tr>
    </thead>


<tbody id="products-table-body">
		<?php if ($products): ?>
			<?php foreach ($products as $p): ?>
				<tr data-id="<?php echo $p['id']; ?>">

<td>
<?php if (!empty($p['image'])): ?>

    <img
        class="product-image"
        src="<?php echo rtrim(BASE_URL, '/'); ?>/assets/uploads/products/<?php echo htmlspecialchars($p['image']); ?>"
        alt="<?php echo htmlspecialchars($p['name']); ?>">

<?php else: ?>

    <div class="no-image">
        No Image
    </div>

<?php endif; ?>
</td>
					<td><?php echo $p['id']; ?></td>
					<td><?php echo htmlspecialchars($p['name']); ?></td>

<td>
    <?php echo htmlspecialchars($p['category_name'] ?? 'No category'); ?>
</td>

<td><?php echo htmlspecialchars($p['price']); ?></td>
					<td>
    📦 <?php echo htmlspecialchars($p['stock']); ?>
</td>

<td>
    <?php echo !empty($p['created_at']) ? date('M d, Y', strtotime($p['created_at'])) : '—'; ?>
</td>

<td>
    <?php echo !empty($p['updated_at']) ? date('M d, Y', strtotime($p['updated_at'])) : '—'; ?>
</td>
					<td>
						<button class="btn btn-ghost" onclick="editProduct(<?php echo $p['id']; ?>)">Edit</button>
						<button class="btn btn-ghost" onclick="deleteProduct(<?php echo $p['id']; ?>)">Delete</button>
					</td>
				</tr>
			<?php endforeach; ?>
		<?php else: ?>
			<tr><td colspan="9">No products or table missing.</td></tr>
		<?php endif; ?>
		</tbody>
	</table>
</div>

<script>
async function deleteProduct(id){
	if (!confirm('Delete this product?')) return;
	try{
		const form = new FormData();
		form.append('action','delete');
		form.append('id', id);
		const res = await fetch('<?php echo rtrim(BASE_URL, '/'); ?>/api/products.php', { method:'POST', body: form, credentials: 'same-origin' });
		const json = await res.json();
		if (json.success){
			const row = document.querySelector('tr[data-id="'+id+'"]');
			if (row) row.remove();
			alert('Deleted');
		} else {
			alert('Delete failed');
		}
	}catch(e){
		console.error(e);alert('Error');
	}
}
function editProduct(id){ window.location = '<?php echo rtrim(BASE_URL, '/'); ?>/includes/edit.php?id=' + id; }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

