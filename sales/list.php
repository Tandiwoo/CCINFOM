<?php
require '../config/db.php';
$title = 'Sales Transactions';

// Filters: date range, payment method, status
$where = []; $params = [];
if (!empty($_GET['date_from'])) { $where[] = 'transactionDate >= ?';   $params[] = $_GET['date_from']; }
if (!empty($_GET['date_to']))   { $where[] = 'transactionDate <= ?';   $params[] = $_GET['date_to']; }
if (!empty($_GET['payment']))   { $where[] = 'paymentMethod = ?';     $params[] = $_GET['payment']; }
if (!empty($_GET['status']))    { $where[] = 'transactionStatus = ?'; $params[] = $_GET['status']; }

$sql = 'SELECT * FROM salestransaction';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY transactionDate DESC, transactionTime DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require '../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Sales Transactions</h2>
  <a class="btn btn-success" href="form.php">+ Add Transaction</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-auto"><label class="form-label mb-0 small">From</label>
    <input type="date" name="date_from" class="form-control" value="<?= h($_GET['date_from'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">To</label>
    <input type="date" name="date_to" class="form-control" value="<?= h($_GET['date_to'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">Payment</label>
    <select name="payment" class="form-select">
      <option value="">All</option>
      <?php foreach (['Cash','GCash','Maya','Utang'] as $o): ?>
        <option <?= (($_GET['payment'] ?? '') === $o) ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto"><label class="form-label mb-0 small">Status</label>
    <select name="status" class="form-select">
      <option value="">All</option>
      <?php foreach (['Completed','Cancelled'] as $o): ?>
        <option <?= (($_GET['status'] ?? '') === $o) ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto align-self-end">
    <button class="btn btn-primary">Filter</button>
    <a class="btn btn-secondary" href="list.php">Reset</a></div>
</form>

<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Date</th><th>Time</th><th>Customer</th><th>Cashier</th><th>Payment</th>
    <th>Ref #</th><th>Total</th><th>Paid</th><th>Change</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= h($r['transactionID']) ?></td>
      <td><?= h($r['transactionDate']) ?></td>
      <td><?= h($r['transactionTime']) ?></td>
      <td><?= h($r['customerName']) ?></td>
      <td><?= h($r['cashierName']) ?></td>
      <td><?= h($r['paymentMethod']) ?></td>
      <td><?= h($r['referenceNumber']) ?></td>
      <td><?= h($r['totalAmount']) ?></td>
      <td><?= h($r['amountPaid']) ?></td>
      <td><?= h($r['changeAmount']) ?></td>
      <td><?= h($r['transactionStatus']) ?></td>
      <td>
        <a class="btn btn-sm btn-info" href="../salesdetails/list.php?transaction=<?= $r['transactionID'] ?>">Items</a>
        <a class="btn btn-sm btn-warning" href="form.php?id=<?= $r['transactionID'] ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this transaction and its items?')">
          <input type="hidden" name="id" value="<?= $r['transactionID'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="12" class="text-center">No records found.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php require '../includes/footer.php'; ?>
