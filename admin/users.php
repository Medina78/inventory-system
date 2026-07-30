<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';


$pdo = getDB();



$totalUsers = $pdo->query("
    SELECT COUNT(*) 
    FROM users
")->fetchColumn();



$totalAdmins = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role='admin'
")->fetchColumn();



$totalClients = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role='client'
")->fetchColumn();



$stmt = $pdo->query("
    SELECT id,name,email,role,created_at
    FROM users
    ORDER BY created_at DESC
");


$users = $stmt->fetchAll();



?>



<section class="products-hero fade-in">

<div>

<span class="dashboard-badge">
👥 User Management
</span>


<h1>
Users
</h1>


<p>
Manage accounts registered inside NovaTech.
</p>

</div>

</section>

<div class="dashboard-grid">


<div class="stat-card">

<h3>
Total Users
</h3>

<p>
<?php echo $totalUsers; ?>
</p>

</div>

<div class="stat-card">

<h3>
Admins
</h3>

<p>
<?php echo $totalAdmins; ?>
</p>

</div>

<div class="stat-card">

<h3>
Clients
</h3>

<p>
<?php echo $totalClients; ?>
</p>

</div>


</div>


<div class="card table-wrap">


<table id="usersTable">


<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Role</th>

<th>Created</th>

<th>Status</th>


</tr>

</thead>




<tbody>



<?php foreach($users as $user): ?>


<tr>


<td>
#<?php echo $user['id']; ?>
</td>




<td>


<div class="user-box">


<div class="user-avatar">

<?php echo strtoupper(substr($user['name'],0,1)); ?>

</div>


<span>
<?php echo htmlspecialchars($user['name']); ?>
</span>


</div>


</td>





<td>

<?php echo htmlspecialchars($user['email']); ?>

</td>






<td>


<?php if($user['role']=="admin"): ?>


<span class="role-admin">

👑 Admin

</span>


<?php else: ?>


<span class="role-client">

👤 Client

</span>


<?php endif; ?>


</td>






<td>

<?php echo date("M d, Y",strtotime($user['created_at'])); ?>

</td>






<td>

<span class="status-active">

● Active

</span>


</td>




</tr>



<?php endforeach; ?>



</tbody>



</table>



</div>


<style>


.dashboard-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:25px;

margin:35px 0;

}



.dashboard-grid .stat-card{


position:relative;

overflow:hidden;

background:white;

border-radius:28px;

padding:30px;

border:1px solid rgba(123,94,248,.12);

box-shadow:
0 15px 35px rgba(31,40,81,.08);

transition:.35s ease;


}


.dashboard-grid .stat-card:hover{


transform:translateY(-8px);


box-shadow:
0 25px 50px rgba(123,94,248,.18);


}

.dashboard-grid .stat-card::before{


content:"";

position:absolute;

top:0;

left:0;

width:100%;

height:6px;

background:linear-gradient(
90deg,
#7b5ef8,
#a78bfa
);


}

.dashboard-grid .stat-card h3{


margin-top:10px;

font-size:15px;

font-weight:600;

color:#73789c;

text-transform:uppercase;

letter-spacing:1px;


}





.dashboard-grid .stat-card p{


margin-top:15px;

font-size:45px;

font-weight:800;

color:#1f2851;


}

.dashboard-grid .stat-card:nth-child(1)::after{


content:"👥";

position:absolute;

right:25px;

top:25px;

font-size:45px;

background:#ede9fe;

width:75px;

height:75px;

border-radius:22px;

display:flex;

align-items:center;

justify-content:center;


}



.dashboard-grid .stat-card:nth-child(2)::after{


content:"👑";

position:absolute;

right:25px;

top:25px;

font-size:45px;

background:#fff4cc;

width:75px;

height:75px;

border-radius:22px;

display:flex;

align-items:center;

justify-content:center;


}




.dashboard-grid .stat-card:nth-child(3)::after{


content:"🛒";

position:absolute;

right:25px;

top:25px;

font-size:45px;

background:#dcfce7;

width:75px;

height:75px;

border-radius:22px;

display:flex;

align-items:center;

justify-content:center;


}




@media(max-width:900px){

.dashboard-grid{

grid-template-columns:1fr;

}

}


.user-box{

display:flex;
align-items:center;
gap:12px;
font-weight:600;

}



.user-avatar{

width:42px;
height:42px;

border-radius:50%;

background:#eee9ff;

color:#7b5ef8;

display:flex;

align-items:center;

justify-content:center;

font-weight:bold;

}



.role-admin{


background:#fff1c7;

color:#9a6700;

padding:8px 16px;

border-radius:30px;

font-weight:700;

}




.role-client{


background:#ece9ff;

color:#6846f5;

padding:8px 16px;

border-radius:30px;

font-weight:700;

}




.status-active{


background:#dcfce7;

color:#15803d;

padding:7px 14px;

border-radius:20px;

font-size:13px;

font-weight:bold;

}




#usersTable tbody tr{

transition:.25s ease;

}




#usersTable tbody tr:hover{

background:#faf8ff;

transform:translateX(5px);

}



.table-actions{

margin-bottom:20px;

}


</style>


<script>


const searchInput = document.getElementById("userSearch");


searchInput.addEventListener("keyup",function(){


let value=this.value.toLowerCase();



document.querySelectorAll("#usersTable tbody tr").forEach(row=>{


row.style.display =
row.innerText.toLowerCase().includes(value)
?
""
:
"none";


});



});


</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>