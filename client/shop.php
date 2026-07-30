<?php

require_once __DIR__ . '/../config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$user_id = $_SESSION['user_id'] ?? 0;

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if($conn->connect_error){
    die("Database connection failed");
}


$selected_category = $_GET['category'] ?? null;

$fav_ids = [];

if(!empty($_SESSION['user_id'])){

    $fav_query = $conn->prepare("
        SELECT product_id 
        FROM favorites 
        WHERE user_id=?
    ");

    $fav_query->bind_param("i", $_SESSION['user_id']);

    $fav_query->execute();

    $fav_result = $fav_query->get_result();


    while($fav = $fav_result->fetch_assoc()){

        $fav_ids[] = $fav['product_id'];

    }

}


$categories = $conn->query("
    SELECT *
    FROM categories
    ORDER BY name ASC
");


if($selected_category){

    $stmt = $conn->prepare("
        SELECT 
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories 
        ON products.category_id = categories.id
        WHERE products.category_id = ?
        ORDER BY products.created_at DESC
    ");

    $stmt->bind_param("i",$selected_category);
    $stmt->execute();

    $products = $stmt->get_result();

}else{

    $products = $conn->query("
        SELECT 
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories 
        ON products.category_id = categories.id
        ORDER BY products.created_at DESC
    ");

}

require_once __DIR__ . '/../includes/header.php';

?>


<div class="shop-page">


<section class="shop-hero">

<div class="shop-hero-content">

<span class="shop-badge">
⚡ NovaTech Store
</span>


<h1>
💻 Premium technology for your everyday life
</h1>


<p>
Discover powerful laptops, accessories and components designed for performance, quality and reliability.
</p>


</div>

</section>



<div class="shop-category-wrapper">


<a href="shop.php" 
class="category-btn <?php echo !$selected_category ? 'active':''; ?>">
All Products
</a>


<?php while($category = $categories->fetch_assoc()): ?>


<a 
href="shop.php?category=<?php echo $category['id']; ?>"
class="category-btn <?php echo ($selected_category == $category['id']) ? 'active':''; ?>">

<?php echo htmlspecialchars($category['name']); ?>

</a>


<?php endwhile; ?>


</div>




<div class="products-grid">


<?php while($product = $products->fetch_assoc()): ?>


<div class="shop-product-card">


<button
class="favorite-button <?php echo in_array($product['id'], $fav_ids) ? 'active' : ''; ?>"
data-product="<?php echo $product['id']; ?>">

<?php echo in_array($product['id'], $fav_ids) ? '♥' : '♡'; ?>

</button>


<div class="product-image-box">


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



<p class="product-description">

<?php echo !empty($product['description']) 
? htmlspecialchars($product['description']) 
: 'High quality technology product designed for performance, reliability and everyday use.'; ?>

</p>




<?php if(!empty($product['specifications'])): ?>

<div class="product-specifications">

<?php echo nl2br(htmlspecialchars($product['specifications'])); ?>

</div>

<?php endif; ?>

<div class="product-bottom">

<div class="product-price">
$<?php echo number_format($product['price'],2); ?>
</div>


<div class="product-stock">
<?php echo $product['stock']; ?> available
</div>

</div>



<div class="quantity-cart">


<div class="quantity-control">

<button class="minus">
−
</button>


<input 
type="number"
value="1"
min="1"
max="<?php echo $product['stock']; ?>"
>


<button class="plus">
+
</button>


</div>


<button 
class="add-cart-button"
data-product="<?php echo $product['id']; ?>">

Add to Cart

</button>


</div>


</div>


<?php endwhile; ?>


</div>


</div>



<style>

.shop-page{
    padding:40px 0 80px;
}


.shop-hero{
    padding:60px;
    border-radius:35px;

    background:
    radial-gradient(circle at top right,rgba(123,94,248,.35),transparent 35%),
    linear-gradient(135deg,#ffffff,#f4f1ff);

    border:1px solid rgba(123,94,248,.18);

    box-shadow:
    0 30px 80px rgba(59,84,214,.15);

    margin-bottom:40px;
}


.shop-hero-content{
    max-width:700px;
}


.shop-badge{

    display:inline-block;

    padding:10px 22px;

    border-radius:50px;

    background:#eee8ff;

    color:#7047ef;

    font-weight:800;

}


.shop-hero h1{

    font-size:48px;

    color:#1f2851;

    margin:25px 0 15px;

}


.shop-hero p{

    font-size:18px;

    line-height:1.7;

    color:#59658b;

}



.shop-category-wrapper{

    display:flex;

    justify-content:center;

    flex-wrap:wrap;

    gap:15px;

    margin:40px 0;

}



.category-btn{

    padding:13px 28px;

    border-radius:50px;

    text-decoration:none;

    border:2px solid #3b54d6;

    color:#3b54d6;

    background:white;

    font-weight:800;

    transition:.3s;

}



.category-btn:hover,
.category-btn.active{

    background:#3b54d6;

    color:white;

    transform:translateY(-3px);

}



.products-grid{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:25px;

}



.shop-product-card{

    position:relative;

    background:white;

    border-radius:25px;

    padding:20px;

    border:2px solid #3b54d6;

    box-shadow:
    0 15px 40px rgba(59,84,214,.12);

    transition:.3s;

}



.shop-product-card:hover{

    transform:translateY(-8px);

    box-shadow:
    0 25px 60px rgba(59,84,214,.2);

}



.favorite-button{

    position:absolute;

    right:15px;

    top:15px;

    width:40px;

    height:40px;

    border-radius:50%;

    border:none;

    background:white;

    color:#7b5ef8;

    font-size:22px;

    cursor:pointer;

    box-shadow:0 8px 20px rgba(0,0,0,.12);

}



.favorite-button.active{

    background:#7b5ef8;

    color:white;

}



.product-image-box{

    height:180px;

    display:flex;

    justify-content:center;

    align-items:center;

    margin-bottom:15px;

}



.product-image-box img{

    width:100%;

    height:100%;

    object-fit:cover;

    border-radius:20px;

}



.no-image{

    width:100%;

    height:100%;

    display:flex;

    justify-content:center;

    align-items:center;

    background:#f3efff;

    color:#7b5ef8;

    border-radius:20px;

}



.product-category{

    display:inline-block;

    padding:6px 12px;

    background:#f1edff;

    color:#7b5ef8;

    border-radius:30px;

    font-size:12px;

    font-weight:800;

}



.shop-product-card h2{

    font-size:20px;

    color:#1f2851;

    margin:12px 0 5px;

}



.shop-product-card h3{

    font-size:14px;

    color:#7b83a8;

}



.product-description{

    color:#59658b;

    font-size:14px;

    line-height:1.6;

    height:65px;

    overflow:hidden;

}



.product-specifications{

    background:#f7f4ff;

    padding:12px;

    border-radius:15px;

    color:#59658b;

    font-size:13px;

    height:70px;

    overflow:hidden;

}



.product-bottom{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-top:20px;

}



.product-price{

    font-size:23px;

    font-weight:900;

    color:#1f2851;

}



.product-stock{

    color:#7b83a8;

    font-size:13px;

}



.quantity-control{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:10px;

    margin:15px 0;

}



.quantity-control button{

    width:35px;

    height:35px;

    border:none;

    border-radius:12px;

    background:#7b5ef8;

    color:white;

    font-size:20px;

    cursor:pointer;

}



.quantity-control input{

    width:55px;

    text-align:center;

    padding:8px;

    border-radius:12px;

    border:1px solid #ddd;

}



.add-cart-button{

    width:100%;

    padding:13px;

    border:none;

    border-radius:15px;

    background:linear-gradient(90deg,#7b5ef8,#3b54d6);

    color:white;

    font-weight:800;

    cursor:pointer;

}



@media(max-width:1200px){

.products-grid{

grid-template-columns:repeat(3,1fr);

}

}


@media(max-width:900px){

.products-grid{

grid-template-columns:repeat(2,1fr);

}

.shop-hero{

padding:40px;

}

.shop-hero h1{

font-size:38px;

}

}


@media(max-width:600px){

.products-grid{

grid-template-columns:1fr;

}


.shop-category-wrapper{

flex-direction:column;

}


.category-btn{

text-align:center;

}

}

</style>


<script>


document.querySelectorAll(".quantity-control").forEach(control=>{


let minus=control.querySelector(".minus");

let plus=control.querySelector(".plus");

let input=control.querySelector("input");



plus.onclick=()=>{

let value=parseInt(input.value);

let max=parseInt(input.max);


if(value < max){

input.value=value+1;

}

};



minus.onclick=()=>{

let value=parseInt(input.value);


if(value>1){

input.value=value-1;

}

};


});

document.querySelectorAll(".favorite-button").forEach(button=>{

button.addEventListener("click",function(){

const product = this.dataset.product;

fetch("../api/favorite.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"product_id="+product

})

.then(response=>response.json())

.then(data=>{

if(data.success){

if(data.favorite){

this.classList.add("active");
this.innerHTML="♥";

}else{

this.classList.remove("active");
this.innerHTML="♡";

}

}else{

alert(data.message);

}

});

});

});

document.querySelectorAll(".add-cart-button").forEach(button=>{


button.addEventListener("click",()=>{


let product = button.dataset.product;


fetch("../api/cart.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"product_id="+product


})


.then(res=>res.json())


.then(data=>{


if(data.success){

button.innerHTML="Added ✓";

button.style.background="#3b54d6";


}


});


});


});

</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>