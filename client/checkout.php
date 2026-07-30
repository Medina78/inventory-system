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

$items = $_GET['items'] ?? '';

if($items == ''){
    header("Location: cart.php");
    exit;
}

$cart_ids = array_map('intval', explode(',', $items));

$placeholders = implode(',', array_fill(0, count($cart_ids), '?'));

$sql = "
SELECT
cart.id AS cart_id,
cart.product_id,
cart.quantity,
products.*
FROM cart
INNER JOIN products
ON cart.product_id = products.id
WHERE cart.user_id = ?
AND cart.id IN ($placeholders)
";

$stmt = $conn->prepare($sql);

$types = "i" . str_repeat("i", count($cart_ids));

$params = array_merge([$user_id], $cart_ids);

$stmt->bind_param($types, ...$params);

$stmt->execute();

$products = $stmt->get_result();

$product_list = [];

$total = 0;

while($row = $products->fetch_assoc()){

    $product_list[] = $row;

    $total += $row['price'] * $row['quantity'];

}

$products->data_seek(0);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $payment = $_POST["payment"];

    $sale = $conn->prepare("
        INSERT INTO sales
        (user_id,total_amount)
        VALUES (?,?)
    ");

    $sale->bind_param(
        "id",
        $user_id,
        $total
    );

    $sale->execute();

    $sale_id = $conn->insert_id;

    foreach($product_list as $product){

        $sale_item = $conn->prepare("
            INSERT INTO sale_items
            (sale_id,product_id,quantity,price)
            VALUES (?,?,?,?)
        ");

        $sale_item->bind_param(
            "iiid",
            $sale_id,
            $product["product_id"],
            $product["quantity"],
            $product["price"]
        );

        $sale_item->execute();

        $delete = $conn->prepare("
            DELETE FROM cart
            WHERE id=?
        ");

        $delete->bind_param(
            "i",
            $product["cart_id"]
        );

        $delete->execute();
    }

    $title = "New Order";

    $message = $name .
    " placed an order worth $" .
    number_format($total,2);

    $notification = $conn->prepare("
        INSERT INTO notifications
        (user_id,title,message,type)
        VALUES (?,?,?,'order')
    ");

    $admin_id = 1;

    $notification->bind_param(
        "iss",
        $admin_id,
        $title,
        $message
    );

    $notification->execute();

    header("Location: order-success.php");

    exit;
}

require_once __DIR__ . '/../includes/header.php';

?>


<div class="checkout-page">


<section class="checkout-hero">

<span>
💳 NovaTech Checkout
</span>


<h1>
Complete your purchase
</h1>


<p>
Review your selected products before placing your order.
</p>


</section>



<div class="checkout-grid">



<div class="checkout-products">


<h2>
Your Products
</h2>


<?php while($product = $products->fetch_assoc()):

$product_list[] = $product; ?>


<?php 
$item_total = $product['price'] * $product['quantity'];
$total += $item_total;
?>


<div class="checkout-card">


<img src="<?php echo BASE_URL . '/assets/uploads/products/' . htmlspecialchars($product['image']); ?>">


<div>

<h3>
<?php echo htmlspecialchars($product['name']); ?>
</h3>


<p>
Quantity: <?php echo $product['quantity']; ?>
</p>


<p>
$<?php echo number_format($item_total,2); ?>
</p>


</div>


</div>



<?php endwhile; ?>


</div>




<div class="checkout-summary">


<h2>
Order Summary
</h2>


<h1>
$<?php echo number_format($total,2); ?>
</h1>



<form method="POST">


<input 
type="text"
name="name"
placeholder="Full Name"
required
>


<input 
type="email"
name="email"
placeholder="Email"
required
>


<input 
type="text"
name="address"
placeholder="Address"
required
>


<select id="payment-method" name="payment" required>

<option value="cash">
💵 Cash on Delivery
</option>

<option value="card">
💳 Card Payment
</option>

</select>


<div id="card-details" style="display:none;">


<input 
type="text"
name="card_number"
placeholder="Card Number"
maxlength="16"
>


<input 
type="text"
name="card_name"
placeholder="Card Holder Name"
>


<input 
type="text"
name="expiry"
placeholder="MM/YY"
>


<input 
type="password"
name="cvv"
placeholder="CVV"
maxlength="3"
>


</div>



<button>
Place Order
</button>


</form>


</div>


</div>


</div>



<style>

.checkout-page{
padding:40px 0 80px;
}


.checkout-hero{

padding:55px 60px;

border-radius:35px;

background:
radial-gradient(circle at top right,rgba(123,94,248,.35),transparent 35%),
linear-gradient(135deg,#fff,#f3efff);

margin-bottom:40px;

}


.checkout-hero span{

background:#eee8ff;

padding:10px 20px;

border-radius:50px;

color:#7047ef;

font-weight:800;

}


.checkout-hero h1{

font-size:48px;
color:#1f2851;

}


.checkout-hero p{

color:#59658b;

font-size:18px;

}



.checkout-grid{

display:grid;

grid-template-columns:2fr 1fr;

gap:30px;

}



.checkout-card{

display:flex;

gap:20px;

background:white;

padding:20px;

border-radius:25px;

border:2px solid #3b54d6;

margin-bottom:20px;

}


.checkout-card img{

width:120px;

height:120px;

object-fit:cover;

border-radius:20px;

}


.checkout-summary{

background:#f7f4ff;

padding:30px;

border-radius:30px;

height:max-content;

}


.checkout-summary h1{

color:#7b5ef8;

font-size:40px;

}


.checkout-summary input,
.checkout-summary select{

width:100%;

padding:12px;

margin:10px 0;

border-radius:15px;

border:1px solid #ddd;

}


.checkout-summary button{

width:100%;

padding:15px;

border:none;

border-radius:20px;

background:linear-gradient(90deg,#7b5ef8,#3b54d6);

color:white;

font-weight:900;

cursor:pointer;

}


@media(max-width:900px){

.checkout-grid{

grid-template-columns:1fr;

}

}

</style>

<script>

const payment = document.getElementById("payment-method");

const cardBox = document.getElementById("card-details");


payment.addEventListener("change",()=>{


if(payment.value === "card"){

cardBox.style.display="block";

}
else{

cardBox.style.display="none";

}


});


</script>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>