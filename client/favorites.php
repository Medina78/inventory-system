<?php

require_once __DIR__ . '/../config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(empty($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if($conn->connect_error){
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];

$query = $conn->prepare("
SELECT
products.*,
categories.name AS category_name
FROM favorites
INNER JOIN products
ON favorites.product_id = products.id
INNER JOIN categories
ON products.category_id = categories.id
WHERE favorites.user_id=?
ORDER BY favorites.created_at DESC
");

$query->bind_param("i",$user_id);
$query->execute();

$favorites = $query->get_result();

require_once __DIR__ . '/../includes/header.php';

?>

<div class="favorites-page">

<section class="favorites-hero">

<span class="favorites-badge">
❤️ Your Favorites
</span>

<h1>
Your saved technology
</h1>

<p>
Keep your favorite products here and come back anytime to purchase them.
</p>

</section>


<?php if($favorites->num_rows === 0): ?>

<div class="empty-favorites">

<h2>
💔 No favorites yet
</h2>

<p>
You haven't added any products to your favorites.
</p>

<a href="shop.php">
Browse Products
</a>

</div>


<?php else: ?>


<div class="favorites-grid">


<?php while($product = $favorites->fetch_assoc()): ?>


<div class="favorite-card" data-id="<?php echo $product['id']; ?>">


<div class="favorite-image">

<?php if(!empty($product['image'])): ?>

<img 
src="<?php echo BASE_URL . '/assets/uploads/products/' . htmlspecialchars($product['image']); ?>"
alt="<?php echo htmlspecialchars($product['name']); ?>"
>

<?php else: ?>

<div class="no-image">
No Image
</div>

<?php endif; ?>

</div>



<div class="product-category">

<?php echo htmlspecialchars($product['category_name']); ?>

</div>



<h2>
<?php echo htmlspecialchars($product['name']); ?>
</h2>



<?php if(!empty($product['brand'])): ?>

<h3>
<?php echo htmlspecialchars($product['brand']); ?>
</h3>

<?php endif; ?>



<p class="favorite-description">

<?php echo htmlspecialchars($product['description']); ?>

</p>

<div class="favorite-specifications">

<?php echo nl2br(htmlspecialchars($product['specifications'])); ?>

</div>

<div class="favorite-bottom">

<strong>
$<?php echo number_format($product['price'],2); ?>
</strong>


<span>
<?php echo $product['stock']; ?> available
</span>


</div>



<div class="favorite-actions">


<button 
class="remove-favorite"
data-product="<?php echo $product['id']; ?>">
Remove ❤️
</button>



<button class="add-cart-button">
Add to Cart
</button>


</div>

</div>

<?php endwhile; ?>

</div>

<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>

.favorites-page{
    padding:40px 0 80px;
}


.favorites-hero{

    padding:60px;

    border-radius:35px;

    background:
    linear-gradient(135deg,#ffffff,#f3efff);

    border:1px solid rgba(123,94,248,.18);

    box-shadow:
    0 25px 70px rgba(59,84,214,.12);

    margin-bottom:45px;

}


.favorites-badge{

    display:inline-block;

    padding:10px 22px;

    border-radius:50px;

    background:#f1edff;

    color:#7b5ef8;

    font-weight:800;

}


.favorites-hero h1{

    font-size:48px;

    color:#1f2851;

    margin:25px 0 10px;

}


.favorites-hero p{

    color:#66739a;

    font-size:18px;

}



.favorites-grid{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:25px;

}



.favorite-card{

    background:white;

    padding:20px;

    border-radius:25px;

    border:2px solid #3b54d6;

    box-shadow:
    0 15px 40px rgba(59,84,214,.12);

}



.favorite-image{

    height:180px;

    margin-bottom:15px;

}



.favorite-image img{

    width:100%;

    height:100%;

    object-fit:cover;

    border-radius:20px;

}



.favorite-card h2{

    color:#1f2851;

    font-size:20px;

}



.favorite-card h3{

    color:#7b83a8;

    font-size:14px;

}



.favorite-description{

    color:#66739a;

    font-size:14px;

    height:60px;

    overflow:hidden;

}

.favorite-specifications{

    margin-top:15px;

    padding:12px;

    background:#f7f4ff;

    border-radius:15px;

    color:#59658b;

    font-size:13px;

    line-height:1.5;

    height:70px;

    overflow:hidden;

}

.favorite-bottom{

    display:flex;

    justify-content:space-between;

    margin:20px 0;

}

.favorite-bottom strong{

    font-size:22px;

    color:#1f2851;

}

.favorite-bottom span{

    color:#7b83a8;

}

.favorite-actions{

    display:flex;

    flex-direction:column;

    gap:10px;

}

.remove-favorite{

    padding:12px;

    border-radius:15px;

    border:none;

    background:#ffe8ee;

    color:#d33b62;

    font-weight:800;

    cursor:pointer;

}

.add-cart-button{

    padding:12px;

    border-radius:15px;

    border:none;

    background:linear-gradient(90deg,#7b5ef8,#3b54d6);

    color:white;

    font-weight:800;

    cursor:pointer;

}

.empty-favorites{

    text-align:center;

    padding:70px;

    background:white;

    border-radius:30px;

    border:2px solid #3b54d6;

}

.empty-favorites a{

    display:inline-block;

    margin-top:20px;

    padding:12px 25px;

    border-radius:30px;

    background:#3b54d6;

    color:white;

    text-decoration:none;

}

@media(max-width:1200px){

.favorites-grid{

grid-template-columns:repeat(3,1fr);

}

}

@media(max-width:900px){

.favorites-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:600px){

.favorites-grid{

grid-template-columns:1fr;

}

.favorites-hero{

padding:35px;

}

.favorites-hero h1{

font-size:34px;

}

}

</style>

<script>

document.querySelectorAll(".remove-favorite").forEach(button=>{

    button.addEventListener("click",()=>{

        let product = button.dataset.product;

        fetch("../api/favorite.php",{

            method:"POST",

            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },

            body:"product_id="+product

        })

        .then(response=>response.json())

        .then(data=>{

            if(data.success && data.favorite === false){

                button.closest(".favorite-card").remove();


                if(document.querySelectorAll(".favorite-card").length === 0){

                    location.reload();

                }

            }

        });


    });

});

</script>