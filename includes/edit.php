<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

$pdo = getDB();
$errors = [];
$product = null;

$categories = $pdo->query("
    SELECT id, name 
    FROM categories
    ORDER BY name ASC
")->fetchAll();

$id = $_GET['id'] ?? null;
if (empty($id) || !ctype_digit((string)$id)) {
    header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?error=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');

    if ($name === '') $errors[] = 'Product name is required.';
    if ($price === '' || !is_numeric($price) || $price < 0) $errors[] = 'Enter a valid price.';
    if ($stock === '' || !ctype_digit($stock)) $errors[] = 'Enter a valid stock quantity.';
    if ($category_id === '') $errors[] = 'Please choose a category.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('
    UPDATE products
SET
    name = :name,
    price = :price,
    stock = :stock,
    category_id = :category_id,
    updated_at = CURRENT_TIMESTAMP
WHERE id = :id
');
            $stmt->execute([
                ':name' => $name,
                ':price' => $price,
                ':stock' => $stock,
                ':category_id' => $category_id,
                ':id' => $id,
            ]);
            header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?updated=1');
            exit;
        } catch (Exception $e) {
            $errors[] = 'Could not update product: ' . htmlspecialchars($e->getMessage());
        }
    }
}

try {
    $stmt = $pdo->prepare('SELECT id, name, price, stock, category_id 
FROM products 
WHERE id = :id 
LIMIT 1');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
    if (!$product) {
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?error=not_found');
        exit;
    }
} catch (Exception $e) {
    header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?error=not_found');
    exit;
}
?>

<?php require_once __DIR__ . '/header.php'; ?>

<div class="hero fade-in" style="padding:32px 28px;max-width:760px;margin:0 auto">
    <div style="width:100%;">
        <h1 style="font-size:34px;line-height:1.05;margin-bottom:12px;text-align:center;color:#1f144b">Edit product</h1>
        <p class="muted" style="text-align:center;max-width:620px;margin:0 auto 18px;">Update name, price or stock for this product.</p>

        <div class="form-card" style="max-width:720px;margin:0 auto;padding:28px;">
            <div class="accent-strip"></div>
            <?php if ($errors): ?>
                <div style="background:#fff0f6;color:#5a1b48;border:1px solid rgba(123,94,248,0.12);border-radius:12px;padding:12px;margin-bottom:14px;">
                    <strong>Fix these errors:</strong>
                    <ul style="margin:8px 0 0;padding-left:20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo rtrim(BASE_URL, '/'); ?>/includes/edit.php?id=<?php echo $product['id']; ?>" method="post" style="display:grid;gap:14px;">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

                <div class="field input-with-icon">
                    <label class="label">Product name</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                    </span>
                    <input class="input" name="name" type="text" value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>" required>
                </div>

                <div class="field input-with-icon">
                    <label class="label">Price</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </span>
                    <input class="input" name="price" type="number" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['price'] ?? $product['price']); ?>" required>
                </div>

                <div class="field input-with-icon">
                    <label class="label">Stock quantity</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
                    </span>
                    <input class="input" name="stock" type="number" min="0" value="<?php echo htmlspecialchars($_POST['stock'] ?? $product['stock']); ?>" required>
                </div>
                <div class="field input-with-icon">

    <label class="label">Category</label>

    <span class="icon">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="18"
         height="18"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M3 7h5l2 2h11v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"></path>
    </svg>
</span>

    <select class="input category-select" name="category_id" required>

        <option value="">
            Choose category
        </option>

        <?php foreach($categories as $category): ?>

            <option value="<?php echo $category['id']; ?>"
<?php echo (($category_id ?? $product['category_id']) == $category['id']) ? 'selected' : ''; ?>>
                
                <?php echo htmlspecialchars($category['name']); ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:8px;">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                    <a class="btn btn-ghost" href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/products.php">Back to products</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

<style>

.category-select{
    cursor:pointer;
    appearance:none;
    background:white;
}


.field.input-with-icon select{
    padding-left:48px;
}


.field.input-with-icon select:focus{
    outline:none;
    border-color:#7b5ef8;
    box-shadow:0 0 0 4px rgba(123,94,248,.12);
}

</style>