<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getDB();

$totalRevenue = 0;
$totalSales = 0;
$totalProductsSold = 0;
$averageSale = 0;
$sales = [];
$chartLabels = [];
$chartValues = [];
$bestProducts = [];
try {

    $totalRevenue = $pdo->query("
        SELECT COALESCE(SUM(total_amount),0)
        FROM sales
    ")->fetchColumn();

    $totalSales = $pdo->query("
        SELECT COUNT(*)
        FROM sales
    ")->fetchColumn();

    $totalProductsSold = $pdo->query("
        SELECT COALESCE(SUM(quantity),0)
        FROM sale_items
    ")->fetchColumn();

    $averageSale = $pdo->query("
        SELECT COALESCE(AVG(total_amount),0)
        FROM sales
    ")->fetchColumn();

    $stmt = $pdo->query("
        SELECT *
        FROM sales
        ORDER BY created_at DESC
        LIMIT 10
    ");

    $sales = $stmt->fetchAll();
    $stmt = $pdo->query("
    SELECT 
        DATE(created_at) AS sale_date,
        SUM(total_amount) AS total
    FROM sales
    GROUP BY DATE(created_at)
    ORDER BY sale_date ASC
");

$chartData = $stmt->fetchAll();

foreach($chartData as $row){

    $chartLabels[] = $row['sale_date'];
    $chartValues[] = $row['total'];

}
$stmt = $pdo->query("
    SELECT 
        products.name,
        SUM(sale_items.quantity) AS sold
    FROM sale_items
    JOIN products
    ON sale_items.product_id = products.id
    GROUP BY products.id
    ORDER BY sold DESC
    LIMIT 5
");

$bestProducts = $stmt->fetchAll();

} catch(Exception $e){

    $sales = [];

}

?>

<style>

.sales-dashboard{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:24px;
    margin:35px 0;
}


.sales-card{
    background:white;
    border-radius:24px;
    padding:25px;
    box-shadow:0 15px 40px rgba(43,34,104,.08);
    border:1px solid rgba(123,94,248,.1);
    position:relative;
    overflow:hidden;
    transition:.3s ease;
}


.sales-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    height:5px;
    width:100%;
    background:linear-gradient(90deg,#7b5ef8,#4f8cff);
}


.sales-card:hover{
    transform:translateY(-6px);
    box-shadow:0 25px 45px rgba(43,34,104,.15);
}


.sales-title{
    color:#7d86a8;
    font-size:15px;
    font-weight:600;
}


.sales-value{
    margin-top:12px;
    font-size:32px;
    font-weight:800;
    color:#1f2851;
}


.sales-table{
    background:white;
    border-radius:24px;
    border:2px dashed rgb(62, 42, 152);
    padding:30px;
    box-shadow:0 15px 40px rgba(43,34,104,.08);
}


.sales-table h2{
    color:#1f2851;
    margin-bottom:20px;
}


.sales-table table{
    width:100%;
    border-collapse:collapse;
}


.sales-table th{
    text-align:left;
    padding:15px;
    color:#7d86a8;
    border-bottom:1px solid #eee;
}


.sales-table td{
    padding:15px;
    color:#39415f;
    border-bottom:1px solid #f1eff8;
}


.sales-table tr:hover{
    background:#faf8ff;
}
.chart-box{
    background:white;
    border-radius:24px;
    border:3px solid rgb(62, 42, 152);
    padding:30px;
    margin-top:35px;
    box-shadow:0 15px 40px rgba(43,34,104,.08);
}

.chart-box h2{
    color:#1f2851;
    margin-bottom:20px;
}

.best-products{
    background:white;
    border-radius:24px;
    border:2px dotted rgb(62, 42, 152);
    padding:30px;
    margin-top:35px;
    box-shadow:0 15px 40px rgba(43,34,104,.08);
}


.best-products h2{
    color:#1f2851;
    margin-bottom:20px;
}


.best-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px;
    border-bottom:1px solid #eee;
    color:#39415f;
}


.best-item:last-child{
    border-bottom:none;
}


.best-number{
    background:#f1edff;
    color:#7b5ef8;
    padding:8px 14px;
    border-radius:20px;
    font-weight:700;
}


</style>


<section class="products-hero fade-in">

    <div>
        <span class="dashboard-badge">💰 Sales Center</span>

        <h1>Sales</h1>

        <p>
            Track your sales performance, revenue,
            and generate detailed reports.
        </p>
    </div>

    <a class="btn btn-primary"
       href="<?php echo rtrim(BASE_URL,'/'); ?>/includes/sales-report.php">
        📄 Download PDF Report
    </a>

</section>



<div class="sales-dashboard">


<div class="sales-card">

<div class="sales-title">
💰 Total Revenue
</div>

<div class="sales-value">
$<?php echo number_format($totalRevenue,2); ?>
</div>

</div>



<div class="sales-card">

<div class="sales-title">
🧾 Total Sales
</div>

<div class="sales-value">
<?php echo $totalSales; ?>
</div>

</div>



<div class="sales-card">

<div class="sales-title">
📦 Products Sold
</div>

<div class="sales-value">
<?php echo $totalProductsSold; ?>
</div>

</div>



<div class="sales-card">

<div class="sales-title">
📊 Average Sale
</div>

<div class="sales-value">
$<?php echo number_format($averageSale,2); ?>
</div>

</div>


</div>




<div class="sales-table">

<h2>
Recent Sales
</h2>


<table>

<thead>

<tr>
<th>ID</th>
<th>Total</th>
<th>Date</th>
</tr>

</thead>


<tbody>


<?php if($sales): ?>

<?php foreach($sales as $sale): ?>

<tr>

<td>
<?php echo $sale['id']; ?>
</td>


<td>
$<?php echo number_format($sale['total_amount'],2); ?>
</td>


<td>
<?php echo date('M d, Y',strtotime($sale['created_at'])); ?>
</td>


</tr>


<?php endforeach; ?>


<?php else: ?>

<tr>

<td colspan="3">
No sales found.
</td>

</tr>

<?php endif; ?>


</tbody>

</table>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="chart-box">

<h2>
📈 Sales Overview
</h2>

<canvas id="salesChart"></canvas>

</div>

<div class="best-products">

<h2>
🏆 Best Selling Products
</h2>


<?php if($bestProducts): ?>

<?php foreach($bestProducts as $product): ?>

<div class="best-item">

<span>
<?php echo htmlspecialchars($product['name']); ?>
</span>


<span class="best-number">
<?php echo $product['sold']; ?> sold
</span>


</div>

<?php endforeach; ?>


<?php else: ?>

<p>No sales data yet.</p>

<?php endif; ?>


</div>


<script>

const ctx = document.getElementById('salesChart');


new Chart(ctx, {

type:'line',

data:{

labels: <?php echo json_encode($chartLabels); ?>,

datasets:[{

label:'Revenue',

data: <?php echo json_encode($chartValues); ?>,

borderColor:'#7b5ef8',

backgroundColor:'rgba(123,94,248,.15)',

fill:true,

tension:.4

}]

},

options:{

responsive:true

}

});

</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>