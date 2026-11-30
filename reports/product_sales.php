<?php
// Product Sales Report (Dwayne)
// Shows how much of each product was sold in a chosen month/year.
// Tables joined: salesdetails + salestransaction + product
require '../config/db.php';
$title = 'Product Sales Report';

$months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
           7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];

// Read the form (year is required, month is optional)
$year  = (int)($_GET['year']  ?? date('Y'));
$month = (int)($_GET['month'] ?? 0);   // 0 = whole year

// Cancelled transactions are not counted as sales
$sql = "SELECT p.productID, p.productName, p.category,
               SUM(d.quantitySold)                    AS totalQty,
               SUM(d.quantitySold * d.unitPriceAtSale) AS grossSales,
               SUM(d.itemDiscount)                    AS totalDiscount,
               SUM(d.subtotal)                        AS netSales
        FROM salesdetails d
        JOIN salestransaction t ON t.transactionID = d.transactionID
        JOIN product p          ON p.productID = d.productID
        WHERE t.transactionStatus = 'Completed'
          AND YEAR(t.transactionDate) = ?";
$params = [$year];
if ($month >= 1 && $month <= 12) {
    $sql .= " AND MONTH(t.transactionDate) = ?";
    $params[] = $month;
}
$sql .= " GROUP BY p.productID, p.productName, p.category
          ORDER BY netSales DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Grand totals
$sumQty = $sumGross = $sumDisc = $sumNet = 0;
foreach ($rows as $r) {
    $sumQty   += $r['totalQty'];
    $sumGross += $r['grossSales'];
    $sumDisc  += $r['totalDiscount'];
    $sumNet   += $r['netSales'];
}

$periodText = ($month >= 1 && $month <= 12 ? $months[$month] . ' ' : 'Year ') . $year;

require '../includes/header.php';
?>
<div class="container">
  <h2>Product Sales Report</h2>

  <form class="row g-2 mb-3" method="get">
    <div class="col-auto">
      <select name="month" class="form-select">
        <option value="0">Whole year</option>
        <?php foreach ($months as $num => $name): ?>
          <option value="<?= $num ?>" <?= $month === $num ? 'selected' : '' ?>><?= $name ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto">
      <select name="year" class="form-select">
        <?php for ($y = (int)date('Y') + 1; $y >= 2025; $y--): ?>
          <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">Generate Report</button>
      <a class="btn btn-secondary" href="index.php">Back</a>
    </div>
  </form>

  <h5 class="mb-3">Sales for: <?= h($periodText) ?></h5>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Product ID</th><th>Product</th><th>Category</th>
        <th class="text-end">Qty Sold</th>
        <th class="text-end">Gross Sales</th>
        <th class="text-end">Discount</th>
        <th class="text-end">Net Sales</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['productID']) ?></td>
        <td><?= h($r['productName']) ?></td>
        <td><?= h($r['category']) ?></td>
        <td class="text-end"><?= (int)$r['totalQty'] ?></td>
        <td class="text-end"><?= number_format($r['grossSales'], 2) ?></td>
        <td class="text-end"><?= number_format($r['totalDiscount'], 2) ?></td>
        <td class="text-end"><?= number_format($r['netSales'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
      <tr><td colspan="7" class="text-center">No sales found for this period.</td></tr>
    <?php else: ?>
      <tr class="table-success fw-bold">
        <td colspan="3" class="text-end">TOTAL</td>
        <td class="text-end"><?= (int)$sumQty ?></td>
        <td class="text-end"><?= number_format($sumGross, 2) ?></td>
        <td class="text-end"><?= number_format($sumDisc, 2) ?></td>
        <td class="text-end"><?= number_format($sumNet, 2) ?></td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>
