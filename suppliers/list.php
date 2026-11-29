<?php
require '../config/db.php';
$title = 'Suppliers';

// Build the query depending on which filters the user picked
$where = []; $params = [];
if (!empty($_GET['status'])) { $where[] = 'status = ?';       $params[] = $_GET['status']; }
if (!empty($_GET['type']))   { $where[] = 'supplierType = ?'; $params[] = $_GET['type']; }

$sql = 'SELECT * FROM supplier';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= (($_GET['sort'] ?? '') === 'alpha') ? ' ORDER BY supplierName' : ' ORDER BY supplierID';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require '../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Suppliers</h2>
  <a class="btn btn-success" href="form.php">+ Add Supplier</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-auto">
    <select name="status" class="form-select">
      <option value="">All status</option>
      <?php foreach (['Active','Inactive'] as $o): ?>
        <option <?= (($_GET['status'] ?? '') === $o) ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select name="type" class="form-select">
      <option value="">All types</option>
      <?php foreach (['Distributor','Wholesaler','Direct Supplier','Individual'] as $o): ?>
        <option <?= (($_GET['type'] ?? '') === $o) ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select name="sort" class="form-select">
      <option value="">Sort by ID</option>
      <option value="alpha" <?= (($_GET['sort'] ?? '') === 'alpha') ? 'selected' : '' ?>>Alphabetical (name)</option>
    </select>
  </div>
  <div class="col-auto"><button class="btn btn-primary">Filter</button>
    <a class="btn btn-secondary" href="list.php">Reset</a></div>
</form>

<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Contact</th><th>Number</th><th>City</th><th>Type</th><th>Terms</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= h($r['supplierID']) ?></td>
      <td><?= h($r['supplierName']) ?></td>
      <td><?= h($r['contactPerson']) ?></td>
      <td><?= h($r['contactNumber']) ?></td>
      <td><?= h($r['city']) ?></td>
      <td><?= h($r['supplierType']) ?></td>
      <td><?= h($r['paymentTerms']) ?></td>
      <td><?= h($r['status']) ?></td>
      <td>
        <a class="btn btn-sm btn-warning" href="form.php?id=<?= $r['supplierID'] ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this supplier?')">
          <input type="hidden" name="id" value="<?= $r['supplierID'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="9" class="text-center">No records found.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php require '../includes/footer.php'; ?>
