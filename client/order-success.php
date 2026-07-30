<?php
require_once __DIR__ . '/../includes/header.php';
?>

<div class="success-page">

<div class="success-card">

<div class="success-icon">
✅
</div>

<h1>
Order Placed Successfully!
</h1>

<p>
Thank you for shopping with <strong>NovaTech</strong>.

<br><br>

Your order has been received and will be processed shortly.
</p>

<div class="success-buttons">

<a href="shop.php" class="shop-btn">
Continue Shopping
</a>

<a href="client-index.php" class="home-btn">
Back Home
</a>

</div>

</div>

</div>

<style>

body{

min-height:100vh;

display:flex;
flex-direction:column;

background:#f8f8fc;

}

.page{

flex:1;

width:100%;

}

.success-page{

min-height:75vh;

display:flex;
justify-content:center;
align-items:center;

padding:60px 20px;

}

.success-card{

background:white;

width:650px;
max-width:100%;

padding:55px;

border-radius:35px;

text-align:center;

box-shadow:0 20px 45px rgba(0,0,0,.08);

border:2px solid rgba(123,94,248,.2);

animation:pop .5s ease;

}

.success-icon{

width:110px;
height:110px;

margin:auto;

border-radius:50%;

display:flex;
justify-content:center;
align-items:center;

font-size:60px;

background:linear-gradient(135deg,#6ddf7b,#33b94c);

color:white;

box-shadow:0 15px 30px rgba(66,185,93,.3);

margin-bottom:30px;

}

.success-card h1{

font-size:40px;

color:#1f2851;

margin-bottom:20px;

}

.success-card p{

font-size:18px;

color:#66708d;

line-height:1.8;

margin-bottom:40px;

}

.success-buttons{

display:flex;

justify-content:center;

gap:20px;

flex-wrap:wrap;

}

.success-buttons a{

padding:15px 35px;

border-radius:15px;

font-weight:700;

text-decoration:none;

transition:.3s;

}

.shop-btn{

background:#7b5ef8;

color:white;

}

.shop-btn:hover{

transform:translateY(-4px);

box-shadow:0 12px 25px rgba(123,94,248,.35);

}

.home-btn{

background:white;

color:#7b5ef8;

border:2px solid #7b5ef8;

}

.home-btn:hover{

background:#7b5ef8;

color:white;

}

@keyframes pop{

from{

transform:scale(.8);
opacity:0;

}

to{

transform:scale(1);
opacity:1;

}

}

</style>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>