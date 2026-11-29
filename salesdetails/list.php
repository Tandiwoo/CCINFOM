<?php
require '../config/db.php';
$title = 'Sales Details';

// Filters: quantity range, product, transaction
$where = []; $params = [];
if (($_GET['qty_min'] ?? '') !== '') { $where[] = 'd.quantitySold >= ?'; $params[] = $_GET['qty_min']; }
if (($_GET['qty_max'] ?? '') !== '') { $where[] = 'd.quantitySold <= ?'; $params[] = $_GET['qty_max']; }
if (!empty($_GET['product']))        { $where[] = 'd.productID = ?';     $params[] = $_GET['product']; }
if (!empty($_GET['transaction']))    { $where[] = 'd.transactionID = ?'; $params[] = $_GET['transaction']; }

$sql = 'SELECT d.*, p.productName, t.transactionStatus
        FROM salesdetails d
        JOIN product p ON p.productID = d.productID
        JOIN salestransaction t ON t.transactionID = d.transactionID';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY d.transactionID, d.lineNumber';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$products     = $pdo->query('SELECT productID, productName FROM product ORDER BY productName')->fetchAll();
$transactions = $pdo->query('SELECT transactionID, transactionDate FROM salestransaction ORDER BY transactionID')->fetchAll();

$addLink = 'form.php' . (!empty($_GET['transaction']) ? '?transaction=' . urlencode($_GET['transaction']) : '');

require '../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Sales Details</h2>
  <a class="btn btn-success" href="<?= h($addLink) ?>">+ Add Item</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-auto"><label class="form-label mb-0 small">Qty from</label>
    <input type="number" min="0" name="qty_min" class="form-control" style="width:100px" value="<?= h($_GET['qty_min'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">Qty to</label>
    <input type="number" min="0" name="qty_max" class="form-control" style="width:100px" value="<?= h($_GET['qty_max'] ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">Product</label>
    <select name="product" class="form-select">
      <option value="">All products</option>
      <?php foreach ($products as $p): ?>
        <option value="<?= $p['productID'] ?>" <?= (($_GET['product'] ?? '') == $p['productID']) ? 'selected' : '' ?>>
          <?= h($p['productName']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto"><label class="form-label mb-0 small">Transaction</label>
    <select name="transaction" class="form-select">
      <option value="">All transactions</option>
      <?php foreach ($transactions as $t): ?>
        <option value="<?= $t['transactionID'] ?>" <?= (($_GET['transaction'] ?? '') == $t['transactionID']) ? 'selected' : '' ?>>
          #<?= $t['transactionID'] ?> (<?= h($t['transactionDate']) ?>)</option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-auto align-self-end">
    <button class="btn btn-primary">Filter</button>
    <a class="btn btn-secondary" href="list.php">Reset</a></div>
</form>

<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Trans.</th><th>Line</th><th>Product</th><th>Qty</th><th>Price</th>
    <th>Cost</th><th>Discount</th><th>Subtotal</th><th>Remarks</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= h($r['salesDetailID']) ?></td>
      <td>#<?= h($r['transactionID']) ?> <small class="text-muted">(<?= h($r['transactionStatus']) ?>)</small></td>
      <td><?= h($r['lineNumber']) ?></td>
      <td><?= h($r['productName']) ?></td>
      <td><?= h($r['quantitySold']) ?></td>
      <td><?= h($r['unitPriceAtSale']) ?></td>
      <td><?= h($r['unitCostAtSale']) ?></td>
      <td><?= h($r['itemDiscount']) ?></td>
      <td><?= h($r['subtotal']) ?></td>
      <td><?= h($r['remarks']) ?></td>
      <td>
        <a class="btn btn-sm btn-warning" href="form.php?id=<?= $r['salesDetailID'] ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this item? Stock will be returned.')">
          <input type="hidden" name="id" value="<?= $r['salesDetailID'] ?>">
          <input type="hidden" name="back" value="<?= h($_GET['transaction'] ?? '') ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="11" class="text-center">No records found.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php require '../includes/footer.php'; ?>
