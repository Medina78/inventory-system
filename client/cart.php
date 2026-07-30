<?php

require_once __DIR__ . '/../config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}


if(empty($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}


$conn = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);


if($conn->connect_error){
    die("Database connection failed");
}



$user_id = $_SESSION['user_id'];



$cart = $conn->prepare("
SELECT 
cart.id AS cart_id,
cart.quantity,
products.*
FROM cart
INNER JOIN products
ON cart.product_id = products.id
WHERE cart.user_id = ?
");


$cart->bind_param("i",$user_id);

$cart->execute();

$products = $cart->get_result();

$cart_count = $products->num_rows;



require_once __DIR__ . '/../includes/header.php';

?>


<div class="cart-page">


<section class="cart-hero">

<span>
🛒 NovaTech Cart
</span>


<h1>
Your selected technology, ready to go
</h1>


<p>
Review your products and choose exactly what you want to purchase.
</p>


</section>


<div class="cart-grid">


<?php if($cart_count == 0): ?>


<div class="empty-cart">


<h1>
🛒 Your cart is empty
</h1>


<p>
No products have been added to your cart yet.
</p>


<a href="shop.php">
Continue Shopping
</a>


</div>


<?php else: ?>


<?php while($product = $products->fetch_assoc()): ?>


<div 
class="cart-card"
data-cart="<?php echo $product['cart_id']; ?>"
data-price="<?php echo $product['price'] * $product['quantity']; ?>">



<div class="select-circle">

✓

</div>



<img 
src="<?php echo BASE_URL . '/assets/uploads/products/' . htmlspecialchars($product['image']); ?>"
>



<div class="cart-info">


<h2>
<?php echo htmlspecialchars($product['name']); ?>
</h2>



<p>
Quantity:
<?php echo $product['quantity']; ?>
</p>



<p>
Price:
$<?php echo number_format($product['price'],2); ?>
</p>



<h3>
$<?php echo number_format($product['price'] * $product['quantity'],2); ?>
</h3>


<button 
class="remove-cart"
data-cart="<?php echo $product['cart_id']; ?>">
Remove
</button>


</div>



</div>


<?php endwhile; ?>


<?php endif; ?>


</div>


<?php if($cart_count > 0): ?>


<div class="cart-message">

<p>
Don't want to purchase everything in your cart?
</p>

<span>
Select the products you want to continue with.
</span>

</div>



<div class="cart-summary">


<h2>

Selected Total:
<span id="selected-total">
$0.00
</span>

</h2>



<button id="checkout-btn" class="checkout-btn">

Proceed To Checkout

</button>


</div>


<?php endif; ?>



</div>





<style>


.cart-page{

padding:40px 0 80px;

}



.cart-hero{

padding:55px 60px;

border-radius:35px;

background:
radial-gradient(circle at top right,rgba(123,94,248,.35),transparent 35%),
linear-gradient(135deg,#ffffff,#f3efff);

border:1px solid rgba(123,94,248,.2);

box-shadow:
0 30px 80px rgba(59,84,214,.15);

margin-bottom:45px;

}



.cart-hero span{

background:#eee8ff;

padding:10px 20px;

border-radius:50px;

color:#7047ef;

font-weight:800;

}



.cart-hero h1{

font-size:48px;

color:#1f2851;

margin:25px 0 15px;

}



.cart-hero p{

color:#59658b;

font-size:18px;

}




.cart-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:25px;

}




.cart-card{

position:relative;

background:white;

padding:20px;

border-radius:25px;

border:2px solid #3b54d6;

box-shadow:
0 15px 40px rgba(59,84,214,.12);

cursor:pointer;

transition:.3s;

}



.cart-card:hover{

transform:translateY(-7px);

}



.cart-card.selected{

border-color:#7b5ef8;

box-shadow:
0 20px 50px rgba(123,94,248,.3);

}




.select-circle{

position:absolute;

top:20px;

right:20px;

width:38px;

height:38px;

border-radius:50%;

background:white;

border:3px solid #7b5ef8;

color:white;

display:flex;

justify-content:center;

align-items:center;

font-weight:900;

transition:.3s;

}



.cart-card.selected .select-circle{

background:#7b5ef8;

}



.cart-card img{

width:100%;

height:190px;

object-fit:cover;

border-radius:20px;

}



.cart-info h2{

color:#1f2851;

}



.cart-info p{

color:#66739a;

}



.cart-info h3{

color:#7b5ef8;

font-size:24px;

}




.cart-message{

margin-top:40px;

padding:25px;

background:#f7f4ff;

border-radius:25px;

text-align:center;

color:#59658b;

font-size:17px;

}



.cart-message span{

font-weight:800;

color:#7b5ef8;

}




.cart-summary{

margin-top:30px;

display:flex;

justify-content:space-between;

align-items:center;

background:white;

padding:30px;

border-radius:25px;

box-shadow:0 15px 40px rgba(0,0,0,.08);

}



.cart-summary h2{

color:#1f2851;

}



.checkout-btn{

padding:15px 35px;

border:none;

border-radius:20px;

background:linear-gradient(90deg,#7b5ef8,#3b54d6);

color:white;

font-weight:900;

cursor:pointer;

font-size:16px;

}



@media(max-width:1000px){

.cart-grid{

grid-template-columns:repeat(2,1fr);

}

}



@media(max-width:650px){

.cart-grid{

grid-template-columns:1fr;

}


.cart-summary{

flex-direction:column;

gap:20px;

}


.cart-hero h1{

font-size:35px;

}

}

.remove-cart{

margin-top:15px;

width:100%;

padding:10px;

border:none;

border-radius:15px;

background:#ff5c77;

color:white;

font-weight:800;

cursor:pointer;

transition:.3s;

}


.remove-cart:hover{

background:#e94360;

transform:translateY(-3px);

}

.empty-cart{

grid-column:1/-1;

background:white;

border-radius:30px;

padding:60px;

text-align:center;

border:2px dashed #7b5ef8;

box-shadow:0 20px 50px rgba(123,94,248,.15);

}


.empty-cart h1{

color:#1f2851;

font-size:35px;

margin-bottom:15px;

}


.empty-cart p{

color:#66739a;

font-size:18px;

margin-bottom:25px;

}


.empty-cart a{

display:inline-block;

padding:13px 30px;

border-radius:20px;

background:linear-gradient(90deg,#7b5ef8,#3b54d6);

color:white;

text-decoration:none;

font-weight:800;

}


</style>




<script>


let selectedTotal = 0;


document.querySelectorAll(".cart-card").forEach(card=>{


card.addEventListener("click",()=>{


card.classList.toggle("selected");



let price=parseFloat(card.dataset.price);



if(card.classList.contains("selected")){

selectedTotal += price;

}

else{

selectedTotal -= price;

}



document.getElementById("selected-total").innerHTML =
"$" + selectedTotal.toFixed(2);



});


});



document.getElementById("checkout-btn").onclick=()=>{


if(selectedTotal === 0){

alert("Please select products before checkout");

return;

}


let selectedItems = [];

document.querySelectorAll(".cart-card.selected").forEach(card=>{

    selectedItems.push(card.dataset.cart);

});


window.location.href =
"checkout.php?items=" + selectedItems.join(",");

};

document.querySelectorAll(".remove-cart").forEach(button=>{


button.addEventListener("click",(e)=>{


e.stopPropagation();


let cartId = button.dataset.cart;


fetch("../api/remove-cart.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"cart_id="+cartId


})

.then(res=>res.json())

.then(data=>{


if(data.success){


let card = button.closest(".cart-card");

if(card.classList.contains("selected")){

let price = parseFloat(card.dataset.price);

selectedTotal -= price;


let totalBox = document.getElementById("selected-total");

if(totalBox){

totalBox.innerHTML =
"$" + selectedTotal.toFixed(2);

}

}

card.remove();

let cards = document.querySelectorAll(".cart-card");


if(cards.length === 0){


document.querySelector(".cart-grid").innerHTML = `

<div class="empty-cart">

<h1>
🛒 Your cart is empty
</h1>

<p>
No products have been added to your cart yet.
</p>

<a href="shop.php">
Continue Shopping
</a>

</div>

`;



let message = document.querySelector(".cart-message");

let summary = document.querySelector(".cart-summary");


if(message){
message.remove();
}


if(summary){
summary.remove();
}



}


}else{

alert("Could not remove product");

}


});


});


});


</script>



<?php require_once __DIR__ . '/../includes/footer.php'; ?>