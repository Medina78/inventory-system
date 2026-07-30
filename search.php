<?php

require_once __DIR__ . '/config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__ . '/includes/db.php';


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

        WHERE 
            products.name LIKE ?
            OR products.brand LIKE ?
            OR products.description LIKE ?
            OR products.specifications LIKE ?

        ORDER BY products.name ASC

    ");


    $term = "%".$search."%";


    $stmt->execute([

        $term,
        $term,
        $term,
        $term

    ]);


    $products = $stmt->fetchAll();

}



require_once __DIR__ . '/includes/header.php';

?>


<section class="search-hero">


<span>
🔍 NovaTech Search
</span>


<h1>
Search results for:
<?php echo htmlspecialchars($search); ?>
</h1>


<p>
Find the technology products you are looking for.
</p>


</section>



<div class="search-results-grid">


<?php if(!empty($products)): ?>


<?php foreach($products as $product): ?>


<div class="search-product-card">



<div class="search-image-box">


<?php if(!empty($product['image'])): ?>


<img 
src="<?php echo BASE_URL . '/assets/uploads/products/' . htmlspecialchars($product['image']); ?>"
alt="<?php echo htmlspecialchars($product['name']); ?>"
>


<?php else: ?>


<div class="search-no-image">
No Image
</div>


<?php endif; ?>


</div>




<div class="search-product-info">


<h2>
<?php echo htmlspecialchars($product['name']); ?>
</h2>



<?php if(!empty($product['category_name'])): ?>

<span class="category-badge">
📂 <?php echo htmlspecialchars($product['category_name']); ?>
</span>

<?php endif; ?>



<?php if(!empty($product['brand'])): ?>

<p>
🏷️ <?php echo htmlspecialchars($product['brand']); ?>
</p>

<?php endif; ?>



<p>
💰 $<?php echo number_format($product['price'],2); ?>
</p>



<p>
📦 <?php echo htmlspecialchars($product['stock']); ?> available
</p>



<a 
href="<?php echo BASE_URL; ?>/client/shop.php"
class="view-product-btn"
>
View Shop
</a>



</div>


</div>


<?php endforeach; ?>


<?php else: ?>


<div class="empty-search">


<h2>
😕 No products found
</h2>


<p>
Try searching for another product name, brand, or category.
</p>


<a href="<?php echo BASE_URL; ?>/client/shop.php">
Back to Shop
</a>


</div>


<?php endif; ?>


</div>





<style>


.search-hero{

padding:55px 60px;

margin-bottom:40px;

border-radius:35px;

background:
radial-gradient(circle at top right,rgba(123,94,248,.35),transparent 35%),
linear-gradient(135deg,#ffffff,#f3efff);

border:1px solid rgba(123,94,248,.2);

box-shadow:
0 30px 80px rgba(59,84,214,.15);

}



.search-hero span{

display:inline-block;

padding:10px 20px;

border-radius:50px;

background:#eee8ff;

color:#7047ef;

font-weight:800;

}



.search-hero h1{

font-size:45px;

color:#1f2851;

margin:25px 0 15px;

}



.search-hero p{

font-size:18px;

color:#59658b;

}




.search-results-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:25px;

}



.search-product-card{

background:white;

border-radius:25px;

padding:20px;

border:2px solid #3b54d6;

box-shadow:
0 15px 40px rgba(59,84,214,.12);

transition:.3s;

}



.search-product-card:hover{

transform:translateY(-7px);

box-shadow:
0 25px 60px rgba(59,84,214,.2);

}



.search-image-box{

height:200px;

}



.search-image-box img{

width:100%;

height:100%;

object-fit:cover;

border-radius:20px;

}



.search-no-image{

height:100%;

display:flex;

align-items:center;

justify-content:center;

background:#f3efff;

border-radius:20px;

color:#7b5ef8;

font-weight:800;

}



.search-product-info h2{

color:#1f2851;

font-size:22px;

margin-top:20px;

}



.search-product-info p{

color:#66739a;

}



.category-badge{

display:inline-block;

padding:7px 15px;

background:#f1edff;

border-radius:30px;

color:#7b5ef8;

font-size:13px;

font-weight:800;

}



.view-product-btn{

display:block;

margin-top:20px;

text-align:center;

padding:12px;

border-radius:15px;

background:linear-gradient(90deg,#7b5ef8,#3b54d6);

color:white;

text-decoration:none;

font-weight:800;

}



.empty-search{

grid-column:1/-1;

background:white;

padding:60px;

text-align:center;

border-radius:30px;

border:2px dashed #7b5ef8;

}



.empty-search h2{

color:#1f2851;

}



.empty-search p{

color:#66739a;

}



.empty-search a{

display:inline-block;

margin-top:20px;

padding:12px 30px;

background:#7b5ef8;

color:white;

border-radius:20px;

text-decoration:none;

font-weight:800;

}




@media(max-width:900px){

.search-results-grid{

grid-template-columns:repeat(2,1fr);

}

}



@media(max-width:600px){

.search-results-grid{

grid-template-columns:1fr;

}


.search-hero{

padding:35px;

}


.search-hero h1{

font-size:32px;

}

}


</style>



<?php require_once __DIR__ . '/includes/footer.php'; ?>