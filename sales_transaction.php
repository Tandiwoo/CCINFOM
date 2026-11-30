<?php

require '../config/db.php';
$title = 'Sales Transaction Report';

$currentYear = (int) date('Y');
$firstYear = (int) $pdo->query('SELECT COALESCE(MIN(YEAR(transactionDate)), YEAR(CURDATE())) FROM salestransaction')->fetchColumn();
$firstYear = min($firstYear, $currentYear);

$monthNames = [1 => 'January', 'February', 'March', 'April', 'May', 'June','July', 'August', 'September', 'October', 'November', 'December'];

$month = (int) ($_GET['month'] ?? 0);
$year  = (int) ($_GET['year'] ?? 0);
$generated = ($month >= 1 && $month <= 12 && $year >= $firstYear && $year <= $currentYear);
$rows = [];
$grandTotal = 0.0;

if ($generated) 
{
    $start = sprintf('%04d-%02d-01', $year, $month);
    $end = date('Y-m-d', strtotime($start . ' +1 month'));

    $stmt = $pdo->prepare("
        SELECT transactionID, transactionDate, paymentMethod, transactionStatus, totalAmount
        FROM salestransaction
        WHERE transactionDate >= ? AND transactionDate < ?
        ORDER BY transactionDate, transactionTime, transactionID");
    $stmt->execute([$start, $end]);
    $rows = $stmt->fetchAll();

    foreach ($rows as $r) 
    {
        if ($r['transactionStatus'] !== 'Cancelled') 
        {
            $grandTotal += $r['totalAmount'];
        }
    }
}


require '../includes/header.php';
?>
<h2>Sales Transaction Report</h2>


<form class="row g-2 mb-4" method="get">
  <div class="col-auto">
    <select name="month" class="form-select" required>
      <option value="">Select month</option>
      <?php foreach ($monthNames as $num => $name): ?>
        <option value="<?= $num ?>" <?= $num === $month ? 'selected' : '' ?>><?= $name ?></option>
      <?php endforeach; ?>
    </select>
  </div>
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
  <p>Sales for <strong><?= h($monthNames[$month] . ' ' . $year) ?></strong></p>
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Transaction ID</th><th>Transaction Date</th><th>Payment Method</th>
        <th>Status</th><th class="text-end">Total Amount</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['transactionID']) ?></td>
        <td><?= h($r['transactionDate']) ?></td>
        <td><?= h($r['paymentMethod']) ?></td>
        <td><?= h($r['transactionStatus']) ?></td>
        <td class="text-end"><?= number_format($r['totalAmount'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="text-center">No transactions found for this period.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($rows): ?>
    <tfoot>
      <tr class="table-light fw-bold">
        <td colspan="4">Transactions: <?= count($rows) ?> &nbsp;|&nbsp; Grand total (excluding cancelled)</td>
        <td class="text-end"><?= number_format($grandTotal, 2) ?></td>
      </tr>
    </tfoot>
    <?php endif; ?>
  </table>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
