<?php
if (!defined('BASE_URL')) require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$unread_notifications = 0;

if(!empty($_SESSION['user_id']) && $_SESSION['role'] === 'admin'){

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    $result = $conn->query("
        SELECT COUNT(*) AS total
        FROM notifications
        WHERE user_id = ".$_SESSION['user_id']."
        AND is_read = 0
    ");

        if($result){

        $row = $result->fetch_assoc();

        $unread_notifications = $row['total'];

    }

}
$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$BASE_FULL = $proto . '://' . $host . rtrim(BASE_URL, '/');
$script = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>

    <link rel="stylesheet" href="<?php echo rtrim(BASE_URL, '/'); ?>/assets/css/style.css?v=2">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>const BASE_URL = '<?php echo rtrim(BASE_URL, '/'); ?>';</script>
</head>

<body>

<header class="navbar fade-in">
<button class="hamburger" onclick="toggleMenu()">
    ☰
</button>
    <div class="nav-left">
        <div class="brand">NovaTech</div>
        <nav class="nav-links">
             <?php if(!empty($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/">
Home
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/dashboard.php">
Dashboard
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/products.php">
Products
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/categories.php">
Categories
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/sales.php">
Sales
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/users.php">
Users
</a>


<?php elseif (!empty($_SESSION['user_id']) && $_SESSION['role'] === 'client'): ?>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/client/client-index.php">
Home
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/client/shop.php">
Shop
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/client/favorites.php">
Favorites
</a>

<a class="nav-link" href="<?php echo rtrim(BASE_URL,'/'); ?>/client/cart.php">
Cart
</a>

<?php endif; ?>
        </nav>
    </div>

    <div class="nav-right">
        <?php if (!empty($_SESSION['user_id'])): ?>
<?php if(!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>

<a class="notification-bell" 
href="<?php echo rtrim(BASE_URL,'/'); ?>/admin/notifications.php">

🔔

<?php if($unread_notifications > 0): ?>

<span class="notification-dot"></span>

<?php endif; ?>

</a>

<?php endif; ?>


            <?php if (!in_array($script, ['index.php','login.php','register.php'])): ?>
            <?php if(!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>

<form class="search-form" action="<?php echo rtrim(BASE_URL, '/'); ?>/admin/search.php" method="GET">

<input 
id="product-search"
class="search-input"
name="q"
type="text"
placeholder="Search inventory..."
required
>

<button type="submit" class="search-btn">
🔍
</button>

</form>


<?php elseif($_SESSION['role'] === 'client'): ?>


<form class="search-form" action="<?php echo rtrim(BASE_URL, '/'); ?>/search.php" method="GET">

<input 
id="product-search"
class="search-input"
name="q"
type="text"
placeholder="Search products..."
required
>

<button type="submit" class="search-btn">
🔍
</button>

</form>

<?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['name'])): ?>
                <div class="nav-user">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></div>
            <?php endif; ?>
            <a class="btn btn-ghost" href="<?php echo rtrim(BASE_URL, '/'); ?>/logout.php">Logout</a>
        <?php else: ?>
            <a class="btn btn-ghost nav-btn" href="<?php echo rtrim(BASE_URL, '/'); ?>/login.php">Login</a>
            <a class="btn btn-primary nav-btn" href="<?php echo rtrim(BASE_URL, '/'); ?>/register.php">Sign up</a>
        <?php endif; ?>
    </div>
</header>

<style>

.search-form{
    display:flex;
    align-items:center;
    gap:8px;
}


.search-input{
    width:220px;
    padding:10px 15px;
    border-radius:15px;
    border:1px solid rgba(123,94,248,.25);
    outline:none;

    background:#f8f6ff;
    color:#1f2851;

    transition:.3s ease;
}


.search-input::placeholder{
    color:#8b8bab;
}


.search-input:focus{
    background:white;
    border-color:#7b5ef8;
    box-shadow:0 0 15px rgba(123,94,248,.2);
}

.search-input:focus{
    border-color:#7b5ef8;
    box-shadow:0 0 15px rgba(123,94,248,.2);
}


.search-btn{
    border:none;
    background:#7b5ef8;
    color:white;
    width:42px;
    height:42px;
    border-radius:12px;
    cursor:pointer;
    transition:.3s ease;
}


.search-btn:hover{
    background:#6846f5;
    transform:translateY(-2px);
}

.search-results-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:20px;
    margin-top:30px;
}


.search-product-card{
    display:flex;
    align-items:center;
    gap:20px;

    background:white;
    padding:18px;

    border-radius:22px;

    border:2px solid rgba(84, 57, 205, 0.76);

    box-shadow:0 12px 30px rgba(43,34,104,.08);

    transition:.3s ease;
}


.search-product-card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 40px rgba(43,34,104,.15);
}


.search-product-image{
    width:110px;
    height:110px;

    object-fit:cover;

    border-radius:18px;

    flex-shrink:0;

    box-shadow:0 10px 25px rgba(123,94,248,.18);
}


.search-no-image{
    width:110px;
    height:110px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#f3efff;

    color:#7b5ef8;

    border-radius:18px;

    font-size:12px;
    font-weight:700;

    flex-shrink:0;
}


.search-product-info h3{
    margin:0 0 10px;

    color:#1f2851;

    font-size:20px;
}


.search-product-info p{
    margin:8px 0;

    color:#6d769d;
}


.category-badge{

    display:inline-block;

    background:#f1edff;

    color:#7b5ef8;

    padding:7px 12px;

    border-radius:30px;

    font-size:13px;

    font-weight:700;
}

.hamburger{
    display:none;
    background:rgba(255,255,255,.1);
    border:none;
    color:white;
    font-size:26px;
    width:45px;
    height:45px;
    border-radius:14px;
    cursor:pointer;
}

@media(max-width:600px){

.navbar{
    flex-wrap:wrap;
    padding:15px 20px;
}


.hamburger{
    display:flex;
    align-items:center;
    justify-content:center;
}


.nav-left{
    width:100%;
    justify-content:space-between;
}


.nav-links{
    display:none;
    width:100%;
    flex-direction:column;
    margin-top:20px;
    padding:20px;
    border-radius:25px;
    background:rgba(15,20,60,.95);
}


.nav-links.active{
    display:flex;
}


.nav-links .nav-link{
    width:100%;
    text-align:center;
}


.nav-right{
    display:none;
    width:100%;
    flex-direction:column;
    margin-top:15px;
}


.nav-right.active{
    display:flex;
}


.search-form{
    width:100%;
}


.search-input{
    width:100%;
}

}

.notification-bell{

position:relative;

font-size:25px;

text-decoration:none;

margin-right:15px;

transition:.3s ease;

}


.notification-bell:hover{

transform:translateY(-3px);

}

.notification-dot{

position:absolute;

top:2px;

right:-2px;

width:10px;

height:10px;

background:#ff3b6b;

border-radius:50%;

border:2px solid white;

}

</style>

<script>
function toggleMenu(){
    document.querySelector(".nav-links").classList.toggle("active");
    document.querySelector(".nav-right").classList.toggle("active");
}
</script>

<main class="page">