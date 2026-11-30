<?php
// Supplier Product Report (Dwayne)
// Shows which products each supplier delivered (restocked) in a chosen month/year.
// Tables joined: restock + supplier + product
require '../config/db.php';
$title = 'Supplier Product Report';

$months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
           7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];

// Read the form (year is required, month is optional)
$year  = (int)($_GET['year']  ?? date('Y'));
$month = (int)($_GET['month'] ?? 0);   // 0 = whole year

$sql = "SELECT s.supplierID, s.supplierName, s.supplierType,
               p.productID, p.productName,
               COUNT(r.restockID)       AS deliveries,
               SUM(r.quantityReceived)  AS totalQty,
               SUM(r.totalCost)         AS totalCost
        FROM restock r
        JOIN supplier s ON s.supplierID = r.supplierID
        JOIN product p  ON p.productID  = r.productID
        WHERE YEAR(r.restockDate) = ?";
$params = [$year];
if ($month >= 1 && $month <= 12) {
    $sql .= " AND MONTH(r.restockDate) = ?";
    $params[] = $month;
}
$sql .= " GROUP BY s.supplierID, s.supplierName, s.supplierType, p.productID, p.productName
          ORDER BY s.supplierName, p.productName";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Grand totals
$sumQty = $sumCost = 0;
foreach ($rows as $r) {
    $sumQty  += $r['totalQty'];
    $sumCost += $r['totalCost'];
}

$periodText = ($month >= 1 && $month <= 12 ? $months[$month] . ' ' : 'Year ') . $year;

require '../includes/header.php';
?>
<div class="container">
  <h2>Supplier Product Report</h2>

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

  <h5 class="mb-3">Products supplied during: <?= h($periodText) ?></h5>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Supplier</th><th>Type</th><th>Product</th>
        <th class="text-end">Deliveries</th>
        <th class="text-end">Qty Received</th>
        <th class="text-end">Total Cost</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['supplierName']) ?></td>
        <td><?= h($r['supplierType']) ?></td>
        <td><?= h($r['productName']) ?></td>
        <td class="text-end"><?= (int)$r['deliveries'] ?></td>
        <td class="text-end"><?= (int)$r['totalQty'] ?></td>
        <td class="text-end"><?= number_format($r['totalCost'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
      <tr><td colspan="6" class="text-center">No deliveries found for this period.</td></tr>
    <?php else: ?>
      <tr class="table-success fw-bold">
        <td colspan="4" class="text-end">TOTAL</td>
        <td class="text-end"><?= (int)$sumQty ?></td>
        <td class="text-end"><?= number_format($sumCost, 2) ?></td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>
