<?php
require '../config/db.php';
$title = 'Reports';
require '../includes/header.php';
?>
<h2>Reports</h2>
<div class="list-group" style="max-width:500px">
  <a class="list-group-item" href="product_sales.php">Product Sales Report</a>
  <a class="list-group-item" href="supplier_product.php">Supplier Product Report</a>
  <a class="list-group-item" href="product_inventory.php">Product Inventory Report</a>
  <a class="list-group-item" href="sales_transaction.php">Sales Transaction Report</a>
</div>
<?php require '../includes/footer.php'; ?>
