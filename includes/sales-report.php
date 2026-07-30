<?php

ob_start();

require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;


$pdo = getDB();


$totalRevenue = $pdo->query("
    SELECT COALESCE(SUM(total_amount),0)
    FROM sales
")->fetchColumn();


$totalSales = $pdo->query("
    SELECT COUNT(*)
    FROM sales
")->fetchColumn();


$bestProducts = $pdo->query("
    SELECT 
        products.name,
        COUNT(sale_items.product_id) AS sold
    FROM sale_items
    JOIN products
    ON products.id = sale_items.product_id
    GROUP BY products.id
    ORDER BY sold DESC
    LIMIT 5
")->fetchAll();



$html = '

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    color:#1f2851;
}


.header{
    background:#7b5ef8;
    color:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
}


.header h1{
    font-size:28px;
    margin:0;
}


.header p{
    margin-top:8px;
    font-size:14px;
}


.cards{
    width:100%;
    margin-top:25px;
}


.card{
    width:30%;
    display:inline-block;
    background:#f5f2ff;
    padding:18px;
    margin-right:10px;
    border-radius:12px;
    text-align:center;
}


.card-title{
    color:#777;
    font-size:12px;
}


.card-value{
    font-size:24px;
    font-weight:bold;
    color:#7b5ef8;
    margin-top:8px;
}


h2{
    color:#1f2851;
    margin-top:30px;
}


table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}


th{
    background:#7b5ef8;
    color:white;
    padding:12px;
    text-align:left;
}


td{
    padding:10px;
    border-bottom:1px solid #eee;
}


.footer{
    margin-top:40px;
    text-align:center;
    color:#888;
    font-size:12px;
}


</style>



<div class="header">

<h1>
Inventory Sales Report
</h1>

<p>
Generated on '.date("F d, Y").'
</p>

</div>



<div class="cards">


<div class="card">

<div class="card-title">
Total Sales
</div>

<div class="card-value">
'.$totalSales.'
</div>

</div>



<div class="card">

<div class="card-title">
Revenue
</div>

<div class="card-value">
$'.number_format($totalRevenue, 2).'
</div>

</div>



<div class="card">

<div class="card-title">
Report Status
</div>

<div class="card-value">
Active
</div>

</div>


</div>




<h2>
Best Selling Products
</h2>


<table>


<tr>

<th>
Product
</th>

<th>
Times Sold
</th>

</tr>


';



foreach($bestProducts as $product){

$html .= '

<tr>

<td>
'.htmlspecialchars($product['name']).'
</td>


<td>
'.$product['sold'].'
</td>


</tr>

';

}



$html .= '


</table>



<div class="footer">

Inventory Management System
<br>
Sales Analytics Report

</div>

';



$pdf = new Dompdf();

$pdf->loadHtml($html);

$pdf->setPaper('A4','portrait');

$pdf->render();

ob_clean();

$pdf->stream(
    "inventory-sales-report.pdf",
    [
        "Attachment"=>true
    ]
);
