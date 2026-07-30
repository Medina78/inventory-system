<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

$pdo = getDB();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $errors[] = "Category name is required.";
    }


    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO categories (name)
                VALUES (:name)
            ");

            $stmt->execute([
                ':name' => $name
            ]);


            header(
                'Location: ' . rtrim(BASE_URL,'/') . '/admin/categories.php?added=1'
            );
            exit;


        } catch(Exception $e){

            $errors[] = "Could not save category: " . $e->getMessage();

        }

    }
}

?>


<div class="hero fade-in" style="padding:32px 28px;max-width:760px;margin:0 auto">

<div style="width:100%">

<h1 style="
font-size:38px;
text-align:center;
color:#1f144b;
margin-bottom:12px;
">
Add Category
</h1>


<p class="muted"
style="text-align:center;margin-bottom:25px;">
Create a new category to organize your products.
</p>



<div class="form-card" style="padding:32px;">


<?php if($errors): ?>

<div style="
background:#ffe6f8;
color:#571e61;
border-radius:12px;
padding:14px;
margin-bottom:18px;
">

<ul>
<?php foreach($errors as $error): ?>

<li>
<?php echo htmlspecialchars($error); ?>
</li>

<?php endforeach; ?>
</ul>

</div>

<?php endif; ?>



<form method="post"
style="display:grid;gap:16px;">


<div class="field">

<label class="label">
Category Name
</label>


<input 
class="input"
type="text"
name="name"
placeholder="Example: Electronics"
value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
required>

</div>



<div style="
display:flex;
justify-content:center;
gap:12px;
margin-top:10px;
">


<button class="btn btn-primary">
Save Category
</button>


<a class="btn btn-ghost"
href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/categories.php">
Back
</a>


</div>


</form>


</div>

</div>

</div>


<?php require_once __DIR__ . '/footer.php'; ?>