<?php
require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/db.php';

$pdo = getDB();

$categories = $pdo->query("
    SELECT id, name 
    FROM categories 
    ORDER BY name ASC
")->fetchAll();

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }
    if ($price === '' || !is_numeric($price) || $price < 0) {
        $errors[] = 'Enter a valid price.';
    }
    if ($stock === '' || !ctype_digit($stock)) {
        $errors[] = 'Enter a valid stock quantity.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('
    INSERT INTO products 
    (name, slug, price, stock, category_id)
    VALUES 
    (:name, :slug, :price, :stock, :category_id)
');
            $stmt->execute([
                ':name' => $name,
                ':slug' => $slug,
                ':price' => $price,
                ':stock' => $stock,
                ':category_id' => $category_id
            ]);
            header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?added=1');
            exit;
        } catch (Exception $e) {
            $errors[] = 'Could not save product: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<?php require_once __DIR__ . '/header.php'; ?>

<div class="hero fade-in" style="padding:32px 28px;max-width:760px;margin:0 auto">
    <div style="width:100%;">
        <h1 style="font-size:38px;line-height:1.05;margin-bottom:12px;text-align:center;color:#1f144b">Add a new product</h1>
        <p class="muted" style="text-align:center;max-width:620px;margin:0 auto 24px;">Give your inventory a new item with price and stock details. This form saves directly to the products table.</p>
        <div class="form-card" style="max-width:720px;margin:0 auto;padding:32px;">
            <div class="accent-strip"></div>
            <?php if ($errors): ?>
                <div style="background:#ffe6f8;color:#571e61;border:1px solid rgba(123,94,248,0.2);border-radius:12px;padding:14px;margin-bottom:18px;">
                    <strong>Fix these errors:</strong>
                    <ul style="margin:10px 0 0;padding-left:20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form action="<?php echo rtrim(BASE_URL, '/'); ?>/includes/add.php" method="post" style="display:grid;gap:16px;">
                <div class="field input-with-icon">
                    <label class="label">Product name</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                    </span>
                    <input class="input" name="name" type="text" placeholder="Example: Wireless Mouse" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="field input-with-icon">
                    <label class="label">Price</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </span>
                    <input class="input" name="price" type="number" step="0.01" min="0" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                </div>
                <div class="field input-with-icon">
                    <label class="label">Stock quantity</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
                    </span>
                    <input class="input" name="stock" type="number" min="0" placeholder="0" value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>" required>
                        </div>

<div class="field input-with-icon">

<label class="label">
Category
</label>

<span class="icon">
📂
</span>

<select class="input" name="category_id" required>

<option value="">
Choose category
</option>

<?php foreach($categories as $category): ?>

<option value="<?php echo $category['id']; ?>">
<?php echo htmlspecialchars($category['name']); ?>
</option>

<?php endforeach; ?>

</select>

</div>

                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:10px;">
                    <button class="btn btn-primary" type="submit">Save product</button>
                    <a class="btn btn-ghost" href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/products.php">Back to products</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php';
