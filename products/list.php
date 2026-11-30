<?php
require '../config/db.php';
$title = 'Products';

// ---- Filters (all optional, can be combined) ----
$where = []; $params = [];
if (!empty($_GET['category']))   { $where[] = 'p.category = ?';   $params[] = $_GET['category']; }
if (!empty($_GET['supplierID'])) { $where[] = 'p.supplierID = ?'; $params[] = $_GET['supplierID']; }
if (($_GET['minPrice'] ?? '') !== '' && is_numeric($_GET['minPrice'])) {
    $where[] = 'p.unitPrice >= ?'; $params[] = $_GET['minPrice'];
}
if (($_GET['maxPrice'] ?? '') !== '' && is_numeric($_GET['maxPrice'])) {
    $where[] = 'p.unitPrice <= ?'; $params[] = $_GET['maxPrice'];
}

$sql = 'SELECT p.*, s.supplierName
        FROM product p JOIN supplier s ON s.supplierID = p.supplierID';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= (($_GET['sort'] ?? '') === 'alpha') ? ' ORDER BY p.productName' : ' ORDER BY p.productID';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Dropdown options
$categories = $pdo->query('SELECT DISTINCT category FROM product ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$suppliers  = $pdo->query('SELECT supplierID, supplierName FROM supplier ORDER BY supplierName')->fetchAll();

require '../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Products</h2>
  <a class="btn btn-success" href="form.php">+ Add Product</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-auto">
    <select name="category" class="form-select">
      <option value="">All categories</option>
      <?php foreach ($categories as $c): ?>
        <option <?= (($_GET['category'] ?? '') === $c) ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select name="supplierID" class="form-select">
      <option value="">All suppliers</option>
      <?php foreach ($suppliers as $s): ?>
        <option value="<?= $s['supplierID'] ?>" <?= (($_GET['supplierID'] ?? '') == $s['supplierID']) ? 'selected' : '' ?>><?= h($s['supplierName']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <input type="number" step="0.01" min="0" name="minPrice" class="form-control" placeholder="Min price"
           value="<?= h($_GET['minPrice'] ?? '') ?>">
  </div>
  <div class="col-auto">
    <input type="number" step="0.01" min="0" name="maxPrice" class="form-control" placeholder="Max price"
           value="<?= h($_GET['maxPrice'] ?? '') ?>">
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
  <thead><tr>
    <th>ID</th><th>Name</th><th>Brand</th><th>Category</th><th>Unit</th>
    <th>Price</th><th>Cost</th><th>Stock</th><th>Reorder</th><th>Supplier</th><th>Status</th><th>Actions</th>
  </tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $low = $r['stockQuantity'] <= $r['reorderLevel']; ?>
    <tr>
      <td><?= h($r['productID']) ?></td>
      <td><?= h($r['productName']) ?></td>
      <td><?= h($r['brandName']) ?></td>
      <td><?= h($r['category']) ?></td>
      <td><?= h($r['unitOfMeasure']) ?></td>
      <td class="text-end"><?= number_format($r['unitPrice'], 2) ?></td>
      <td class="text-end"><?= number_format($r['unitCost'], 2) ?></td>
      <td class="text-end <?= $low ? 'text-danger fw-bold' : '' ?>">
        <?= h($r['stockQuantity']) ?><?= $low ? ' <span class="badge bg-danger">Low</span>' : '' ?>
      </td>
      <td class="text-end"><?= h($r['reorderLevel']) ?></td>
      <td><?= h($r['supplierName']) ?></td>
      <td><?= h($r['status']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-warning" href="form.php?id=<?= $r['productID'] ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this product?')">
          <input type="hidden" name="id" value="<?= $r['productID'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="12" class="text-center">No records found.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php require '../includes/footer.php'; ?>
