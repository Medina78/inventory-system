<?php

require_once __DIR__ . '/../config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}


if(empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}


$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);


if($conn->connect_error){
    die("Database connection failed");
}


$admin_id = $_SESSION['user_id'];


// mark notification as read

if(isset($_GET['read'])){

    $id = $_GET['read'];

    $stmt = $conn->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ?
        AND user_id = ?
    ");

    $stmt->bind_param(
        "ii",
        $id,
        $admin_id
    );

    $stmt->execute();


    header("Location: notifications.php");
    exit;

}



// mark all read

if(isset($_GET['read_all'])){


    $stmt = $conn->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE user_id = ?
    ");


    $stmt->bind_param(
        "i",
        $admin_id
    );


    $stmt->execute();


    header("Location: notifications.php");
    exit;

}




$stmt = $conn->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
");


$stmt->bind_param(
    "i",
    $admin_id
);


$stmt->execute();


$notifications = $stmt->get_result();



require_once __DIR__ . '/../includes/header.php';

?>



<div class="notifications-page">


<div class="notification-header">

<div>

<span>
🔔 Admin Center
</span>

<h1>
Notifications
</h1>

<p>
Manage your store updates and customer activity.
</p>

</div>


<a href="notifications.php?read_all=1">
Mark all as read
</a>


</div>




<div class="notification-list">


<?php if($notifications->num_rows > 0): ?>


<?php while($n = $notifications->fetch_assoc()): ?>


<div class="notification-card 
<?php echo $n['is_read'] ? '' : 'unread'; ?>">



<div class="notification-icon">

<?php

if($n['type']=="order"){
    echo "🛒";
}
elseif($n['type']=="contact"){
    echo "📩";
}
else{
    echo "🔔";
}

?>

</div>



<div class="notification-content">


<h3>
<?php echo htmlspecialchars($n['title']); ?>
</h3>


<p>
<?php echo htmlspecialchars($n['message']); ?>
</p>


<small>
<?php echo $n['created_at']; ?>
</small>



</div>



<?php if(!$n['is_read']): ?>

<a class="read-btn"
href="notifications.php?read=<?php echo $n['id']; ?>">

Mark read

</a>


<?php endif; ?>



</div>


<?php endwhile; ?>


<?php else: ?>


<div class="empty-notifications">

🔕
<h2>
No notifications yet
</h2>

<p>
Everything is up to date.
</p>

</div>


<?php endif; ?>


</div>


</div>



<style>

.notifications-page{

padding:40px 0 80px;

}



.notification-header{

background:
linear-gradient(135deg,#ffffff,#f3efff);

padding:45px;

border-radius:35px;

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:35px;

}



.notification-header span{

background:#eee8ff;

color:#7b5ef8;

padding:10px 20px;

border-radius:30px;

font-weight:800;

}


.notification-header h1{

font-size:45px;

color:#1f2851;

margin:20px 0 10px;

}


.notification-header p{

color:#69749b;

}



.notification-header a{

background:#7b5ef8;

color:white;

padding:15px 25px;

border-radius:18px;

text-decoration:none;

font-weight:700;

}




.notification-card{

display:flex;

align-items:center;

gap:20px;

background:white;

padding:25px;

border-radius:25px;

margin-bottom:20px;

box-shadow:0 10px 30px rgba(0,0,0,.08);

border:2px solid transparent;

transition:.3s;

}



.notification-card:hover{

transform:translateY(-5px);

}



.notification-card.unread{

border-color:#7b5ef8;

background:#faf8ff;

}



.notification-icon{

width:60px;

height:60px;

border-radius:20px;

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

background:#eee8ff;

}



.notification-content{

flex:1;

}



.notification-content h3{

margin:0;

color:#1f2851;

}



.notification-content p{

color:#66708d;

}



.notification-content small{

color:#999;

}



.read-btn{

background:#7b5ef8;

color:white;

padding:10px 18px;

border-radius:15px;

text-decoration:none;

}



.empty-notifications{

text-align:center;

padding:70px;

background:white;

border-radius:30px;

font-size:20px;

}


@media(max-width:700px){

.notification-header{

flex-direction:column;

gap:20px;

align-items:flex-start;

}

.notification-card{

flex-direction:column;

align-items:flex-start;

}

}

</style>



<?php require_once __DIR__ . '/../includes/footer.php'; ?>