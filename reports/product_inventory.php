<?php

require '../config/db.php';
$title = 'Product Inventory Report';

$currentYear = (int) date('Y');
$firstYear = (int) $pdo->query('SELECT COALESCE(MIN(YEAR(dateAdded)), YEAR(CURDATE())) FROM product')->fetchColumn();
$firstYear = min($firstYear, $currentYear);

$year = (int) ($_GET['year'] ?? 0);
$generated = ($year >= $firstYear && $year <= $currentYear);
$rows = [];
$totalValue = 0.0;
$asOf = '';



if ($generated) 
{
    $asOf = ($year === $currentYear) ? date('Y-m-d') : $year . '-12-31';

    $sql = "
        SELECT p.productID, p.productName, p.category, p.unitPrice,
               p.initialStock
               + COALESCE((SELECT SUM(r.quantityReceived)
                           FROM restock r
                           WHERE r.productID = p.productID
                             AND r.restockDate <= :asOfRestock), 0)
               - COALESCE((SELECT SUM(sd.quantitySold)
                           FROM salesdetails sd
                           JOIN salestransaction st ON st.transactionID = sd.transactionID
                           WHERE sd.productID = p.productID
                             AND st.transactionDate <= :asOfSales
                             AND st.transactionStatus <> 'Cancelled'), 0) AS stockAsOf
        FROM product p
        WHERE p.dateAdded <= :asOfAdded
        ORDER BY p.productName";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':asOfRestock' => $asOf, ':asOfSales' => $asOf, ':asOfAdded' => $asOf]);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$r) 
    {
        $r['inventoryValue'] = $r['stockAsOf'] * $r['unitPrice'];
        $totalValue += $r['inventoryValue'];
    }
    unset($r);
}

require '../includes/header.php';
?>
<h2>Product Inventory Report</h2>



<form class="row g-2 mb-4" method="get">
  <div class="col-auto">
    <select name="year" class="form-select" required>
      <option value="">Select year</option>
      <?php for ($y = $currentYear; $y >= $firstYear; $y--): ?>
        <option value="<?= $y ?>" <?= $y === $year ? 'selected' : '' ?>><?= $y ?></option>
      <?php endfor; ?>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn btn-primary">Generate Report</button>
    <a class="btn btn-secondary" href="index.php">Back</a>
  </div>
</form>



<?php if ($generated): ?>
  <p>Stock and inventory value as of <strong><?= h($asOf) ?></strong></p>
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Product ID</th><th>Product Name</th><th>Category</th>
        <th class="text-end">Unit Price</th>
        <th class="text-end">Stock Quantity</th>
        <th class="text-end">Inventory Value</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['productID']) ?></td>
        <td><?= h($r['productName']) ?></td>
        <td><?= h($r['category']) ?></td>
        <td class="text-end"><?= number_format($r['unitPrice'], 2) ?></td>
        <td class="text-end"><?= (int) $r['stockAsOf'] ?></td>
        <td class="text-end"><?= number_format($r['inventoryValue'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="text-center">No products found for this year.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($rows): ?>
    <tfoot>
      <tr class="table-light fw-bold">
        <td colspan="5">Total Inventory Value</td>
        <td class="text-end"><?= number_format($totalValue, 2) ?></td>
      </tr>
    </tfoot>
    <?php endif; ?>
  </table>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
