<?php
include 'db.php';
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=product.csv");

$output = fopen("php://output","w");
fputcsv($output,array("Product Name,Price,Quantity"));
$result = $conn -> query("select * from product");
while($row = $result -> fetch_assoc()){
    fputcsv($output,$row);
}
?>