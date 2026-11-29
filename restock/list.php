<?php
require '../config/db.php';
$title = 'Restock';

// Filters: date range, supplier, payment status
$where = []; $params = [];
if (!empty($_GET['date_from'])) { $where[] = 'r.restockDate >= ?';  $params[] = $_GET['date_from']; }
if (!empty($_GET['date_to']))   { $where[] = 'r.restockDate <= ?';  $params[] = $_GET['date_to']; }
if (!empty($_GET['supplier']))  { $where[] = 'r.supplierID = ?';    $params[] = $_GET['supplier']; }
if (!empty($_GET['payment']))   { $where[] = 'r.paymentStatus = ?'; $params[] = $_GET['payment']; }

$sql = 'SELECT r.*, s.supplierName, p.productName
        FROM restock r
        JOIN supplier s ON s.supplierID = r.supplierID
        JOIN product  p ON p.productID  = r.productID';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY r.restockDate DESC, r.restockID DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$suppliers = $pdo->query('SELECT supplierID, supplierName FROM supplier ORDER BY supplierName')->fetchAll();

require '../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Restock Inventory</h2>
  <a class="btn btn-success" href="form.php">+ Add Restock</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-auto"><label class="form-label mb-0 small">From</label>
    <input type="date" name="date_from" class="form-control" value="<?= h($_GET['date_from'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">To</label>
    <input type="date" name="date_to" class="form-control" value="<?= h($_GET['date_to'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">Supplier</label>
    <select name="supplier" class="form-select">
      <option value="">All suppliers</option>
      <?php foreach ($suppliers as $s): ?>
        <option value="<?= $s['supplierID'] ?>" <?= (($_GET['supplier'] ?? '') == $s['supplierID']) ? 'selected' : '' ?>>
          <?= h($s['supplierName']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto"><label class="form-label mb-0 small">Payment</label>
    <select name="payment" class="form-select">
      <option value="">All</option>
      <?php foreach (['Paid','Unpaid'] as $o): ?>
        <option <?= (($_GET['payment'] ?? '') === $o) ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto align-self-end">
    <button class="btn btn-primary">Filter</button>
    <a class="btn btn-secondary" href="list.php">Reset</a></div>
</form>

<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Date</th><th>Supplier</th><th>Product</th><th>Qty</th><th>Unit Cost</th>
    <th>Total</th><th>Invoice</th><th>Received By</th><th>Payment</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= h($r['restockID']) ?></td>
      <td><?= h($r['restockDate']) ?></td>
      <td><?= h($r['supplierName']) ?></td>
      <td><?= h($r['productName']) ?></td>
      <td><?= h($r['quantityReceived']) ?></td>
      <td><?= h($r['unitCost']) ?></td>
      <td><?= h($r['totalCost']) ?></td>
      <td><?= h($r['invoiceNumber']) ?></td>
      <td><?= h($r['receivedBy']) ?></td>
      <td><?= h($r['paymentStatus']) ?></td>
      <td>
        <a class="btn btn-sm btn-warning" href="form.php?id=<?= $r['restockID'] ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this restock? Stock will be reduced.')">
          <input type="hidden" name="id" value="<?= $r['restockID'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="11" class="text-center">No records found.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php require '../includes/footer.php'; ?>
