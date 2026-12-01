<?php
<<<<<<< HEAD
<<<<<<< HEAD
=======
// One file for both ADD and EDIT. If ?id=.. is present -> edit mode.
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
=======
// One file for both ADD and EDIT. If ?id=.. is present -> edit mode.
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
require '../config/db.php';
$id = $_GET['id'] ?? null;
$error = null;

$suppliers = $pdo->query('SELECT supplierID, supplierName FROM supplier ORDER BY supplierName')->fetchAll();

// Defaults for add mode
$p = ['productName'=>'','brandName'=>'','category'=>'','unitOfMeasure'=>'','unitPrice'=>'','unitCost'=>'',
      'initialStock'=>0,'stockQuantity'=>0,'reorderLevel'=>0,'supplierID'=>'','status'=>'Active',
      'dateAdded'=>date('Y-m-d')];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM product WHERE productID = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) { header('Location: list.php?err=' . urlencode('Product not found.')); exit; }
    $p = $existing;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
<<<<<<< HEAD
<<<<<<< HEAD
    $p = array_merge($p, array_intersect_key($_POST, $p));
=======
    $p = array_merge($p, array_intersect_key($_POST, $p)); // keep entered values if validation fails
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
=======
    $p = array_merge($p, array_intersect_key($_POST, $p)); // keep entered values if validation fails
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
    $price = $_POST['unitPrice']; $cost = $_POST['unitCost'];
    $init  = $_POST['initialStock']; $reorder = $_POST['reorderLevel'];

    if (!is_numeric($price) || $price < 0 || !is_numeric($cost) || $cost < 0) {
        $error = 'Unit price and unit cost must be zero or more.';
    } elseif (!ctype_digit((string)$init) || !ctype_digit((string)$reorder)) {
        $error = 'Initial stock and reorder level must be whole numbers (0 or more).';
    } else {
        try {
            if ($id) {
                // stockQuantity is only changed by sales and restock, EXCEPT when the
                // initial stock is corrected: then stock moves by the same difference.
                $pdo->beginTransaction();
                $cur = $pdo->prepare('SELECT initialStock, stockQuantity FROM product WHERE productID = ? FOR UPDATE');
                $cur->execute([$id]);
                $row = $cur->fetch();
                $newStock = $row['stockQuantity'] + ($init - $row['initialStock']);
                if ($newStock < 0) {
                    $pdo->rollBack();
                    $error = 'Cannot lower initial stock that far: current stock would go below zero.';
                } else {
                    $pdo->prepare('UPDATE product SET productName=?, brandName=?, category=?, unitOfMeasure=?,
                        unitPrice=?, unitCost=?, initialStock=?, stockQuantity=?, reorderLevel=?, supplierID=?,
                        status=?, dateAdded=? WHERE productID=?')
                        ->execute([$_POST['productName'], $_POST['brandName'], $_POST['category'], $_POST['unitOfMeasure'],
                                   $price, $cost, $init, $newStock, $reorder, $_POST['supplierID'],
                                   $_POST['status'], $_POST['dateAdded'], $id]);
                    $pdo->commit();
                    header('Location: list.php?msg=' . urlencode('Product updated.'));
                    exit;
                }
            } else {
                // New product: current stock starts equal to initial stock
                $pdo->prepare('INSERT INTO product (productName, brandName, category, unitOfMeasure, unitPrice,
                    unitCost, initialStock, stockQuantity, reorderLevel, supplierID, status, dateAdded)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$_POST['productName'], $_POST['brandName'], $_POST['category'], $_POST['unitOfMeasure'],
                               $price, $cost, $init, $init, $reorder, $_POST['supplierID'],
                               $_POST['status'], $_POST['dateAdded']]);
                header('Location: list.php?msg=' . urlencode('Product added.'));
                exit;
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Could not save the product. Check that all fields are valid.';
        }
    }
}

$categories = $pdo->query('SELECT DISTINCT category FROM product ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

$title = $id ? 'Edit Product' : 'Add Product';
require '../includes/header.php';
?>
<h2><?= $title ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
  <div class="col-md-8"><label class="form-label">Product Name</label>
    <input class="form-control" name="productName" required value="<?= h($p['productName']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Brand</label>
    <input class="form-control" name="brandName" value="<?= h($p['brandName']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Category</label>
    <input class="form-control" name="category" list="cats" required value="<?= h($p['category']) ?>">
    <datalist id="cats"><?php foreach ($categories as $c): ?><option value="<?= h($c) ?>"><?php endforeach; ?></datalist></div>
  <div class="col-md-4"><label class="form-label">Unit of Measure</label>
    <input class="form-control" name="unitOfMeasure" placeholder="pack, bottle, can..." required value="<?= h($p['unitOfMeasure']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Supplier</label>
    <select class="form-select" name="supplierID" required>
      <option value="">-- choose --</option>
      <?php foreach ($suppliers as $s): ?>
        <option value="<?= $s['supplierID'] ?>" <?= ($p['supplierID'] == $s['supplierID']) ? 'selected' : '' ?>><?= h($s['supplierName']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-3"><label class="form-label">Unit Price</label>
    <input class="form-control" type="number" step="0.01" min="0" name="unitPrice" required value="<?= h($p['unitPrice']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Unit Cost</label>
    <input class="form-control" type="number" step="0.01" min="0" name="unitCost" required value="<?= h($p['unitCost']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Initial Stock</label>
    <input class="form-control" type="number" min="0" name="initialStock" required value="<?= h($p['initialStock']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Reorder Level</label>
    <input class="form-control" type="number" min="0" name="reorderLevel" required value="<?= h($p['reorderLevel']) ?>"></div>
  <?php if ($id): ?>
  <div class="col-md-4"><label class="form-label">Current Stock</label>
    <input class="form-control" value="<?= h($p['stockQuantity']) ?>" disabled>
    <div class="form-text">Changed automatically by sales and restock.</div></div>
  <?php endif; ?>
  <div class="col-md-4"><label class="form-label">Status</label>
    <select class="form-select" name="status">
      <?php foreach (['Active','Discontinued'] as $o): ?>
        <option <?= $p['status'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-4"><label class="form-label">Date Added</label>
    <input class="form-control" type="date" name="dateAdded" required value="<?= h($p['dateAdded']) ?>"></div>
  <div class="col-12">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="list.php">Cancel</a>
  </div>
</form>
<?php require '../includes/footer.php'; ?>
