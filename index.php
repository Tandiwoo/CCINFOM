<?php
require 'config/db.php';
$title = 'Home';
require 'includes/header.php';
?>
<h1>Sari-Sari Store Inventory and Sales Management System</h1>
<p class="lead">CCINFOM S40E Group 5</p>
<div class="row g-3">
  <div class="col-md-4"><a class="btn btn-outline-success w-100 py-4" href="products/list.php">Products</a></div>
  <div class="col-md-4"><a class="btn btn-outline-success w-100 py-4" href="suppliers/list.php">Suppliers</a></div>
  <div class="col-md-4"><a class="btn btn-outline-success w-100 py-4" href="restock/list.php">Restock</a></div>
  <div class="col-md-4"><a class="btn btn-outline-success w-100 py-4" href="sales/list.php">Sales Transactions</a></div>
  <div class="col-md-4"><a class="btn btn-outline-success w-100 py-4" href="salesdetails/list.php">Sales Details</a></div>
  <div class="col-md-4"><a class="btn btn-outline-primary w-100 py-4" href="reports/index.php">Reports</a></div>
</div>
<?php require 'includes/footer.php'; ?>
