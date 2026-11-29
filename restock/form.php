<?php
// ADD and EDIT restock. Also updates product.stockQuantity.
require '../config/db.php';
$id = $_GET['id'] ?? null;
$error = null;

// Defaults (add mode)
$r = ['supplierID'=>'', 'productID'=>'', 'restockDate'=>date('Y-m-d'), 'quantityReceived'=>'',
      'unitCost'=>'', 'invoiceNumber'=>'', 'receivedBy'=>'', 'paymentStatus'=>'Unpaid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r = array_merge($r, $_POST);          // keep what the user typed if there is an error
    $qty     = (int)$_POST['quantityReceived'];
    $cost    = (float)$_POST['unitCost'];
    $total   = round($qty * $cost, 2);     // totalCost = quantity x unit cost
    $product = (int)$_POST['productID'];

    if ($qty <= 0) {
        $error = 'Quantity received must be greater than 0.';
    } else {
        try {
            $pdo->beginTransaction();
            $vals = [$_POST['supplierID'], $product, $_POST['restockDate'], $qty, $cost, $total,
                     $_POST['invoiceNumber'], $_POST['receivedBy'], $_POST['paymentStatus']];

            if ($id) {
                // EDIT: undo the old stock effect, then apply the new one
                $q = $pdo->prepare('SELECT productID, quantityReceived FROM restock WHERE restockID = ? FOR UPDATE');
                $q->execute([$id]);
                $old = $q->fetch();
                if (!$old) throw new Exception('Restock record not found.');

                if ((int)$old['productID'] === $product) {
                    // same product: apply only the difference
                    $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
                        ->execute([$qty - $old['quantityReceived'], $product]);
                } else {
                    // product changed: remove from old product, add to new product
                    $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity - ? WHERE productID = ?')
                        ->execute([$old['quantityReceived'], $old['productID']]);
                    $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
                        ->execute([$qty, $product]);
                }
                $vals[] = $id;
                $pdo->prepare('UPDATE restock SET supplierID=?, productID=?, restockDate=?, quantityReceived=?,
                               unitCost=?, totalCost=?, invoiceNumber=?, receivedBy=?, paymentStatus=?
                               WHERE restockID=?')->execute($vals);
                $msg = 'Restock updated and stock adjusted.';
            } else {
                // ADD: insert, then increase stock
                $pdo->prepare('INSERT INTO restock (supplierID, productID, restockDate, quantityReceived,
                               unitCost, totalCost, invoiceNumber, receivedBy, paymentStatus)
                               VALUES (?,?,?,?,?,?,?,?,?)')->execute($vals);
                $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
                    ->execute([$qty, $product]);
                $msg = 'Restock added and stock increased.';
            }
            $pdo->commit();
            header('Location: list.php?msg=' . urlencode($msg));
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();   // undo everything
            $error = 'Could not save. Stock cannot go below 0, and all fields must be valid.';
        }
    }
} elseif ($id) {
    $q = $pdo->prepare('SELECT * FROM restock WHERE restockID = ?');
    $q->execute([$id]);
    $r = $q->fetch() ?: $r;
}

$suppliers = $pdo->query('SELECT supplierID, supplierName FROM supplier ORDER BY supplierName')->fetchAll();
$products  = $pdo->query('SELECT productID, productName, unitCost FROM product ORDER BY productName')->fetchAll();

$title = $id ? 'Edit Restock' : 'Add Restock';
require '../includes/header.php';
?>
<h2><?= $title ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
  <div class="col-md-6"><label class="form-label">Supplier</label>
    <select class="form-select" name="supplierID" required>
      <option value="">-- choose --</option>
      <?php foreach ($suppliers as $s): ?>
        <option value="<?= $s['supplierID'] ?>" <?= $r['supplierID'] == $s['supplierID'] ? 'selected' : '' ?>>
          <?= h($s['supplierName']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-6"><label class="form-label">Product</label>
    <select class="form-select" name="productID" id="product" required>
      <option value="">-- choose --</option>
      <?php foreach ($products as $p): ?>
        <option value="<?= $p['productID'] ?>" data-cost="<?= h($p['unitCost']) ?>"
          <?= $r['productID'] == $p['productID'] ? 'selected' : '' ?>><?= h($p['productName']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-4"><label class="form-label">Restock Date</label>
    <input class="form-control" type="date" name="restockDate" required value="<?= h($r['restockDate']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Quantity Received</label>
    <input class="form-control" type="number" min="1" name="quantityReceived" id="qty" required value="<?= h($r['quantityReceived']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Unit Cost</label>
    <input class="form-control" type="number" step="0.01" min="0" name="unitCost" id="cost" required value="<?= h($r['unitCost']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Total Cost (auto)</label>
    <input class="form-control" id="total" readonly></div>
  <div class="col-md-4"><label class="form-label">Invoice Number</label>
    <input class="form-control" name="invoiceNumber" value="<?= h($r['invoiceNumber']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Received By</label>
    <input class="form-control" name="receivedBy" value="<?= h($r['receivedBy']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Payment Status</label>
    <select class="form-select" name="paymentStatus">
      <?php foreach (['Paid','Unpaid'] as $o): ?>
        <option <?= $r['paymentStatus'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-12">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="list.php">Cancel</a>
  </div>
</form>

<script>
// Show total cost live, and fill unit cost when a product is picked
const qty = document.getElementById('qty'), cost = document.getElementById('cost'),
      total = document.getElementById('total'), product = document.getElementById('product');
function updateTotal() { total.value = ((+qty.value || 0) * (+cost.value || 0)).toFixed(2); }
product.addEventListener('change', () => {
  const c = product.options[product.selectedIndex].dataset.cost;
  if (c) cost.value = c;
  updateTotal();
});
qty.addEventListener('input', updateTotal);
cost.addEventListener('input', updateTotal);
updateTotal();
</script>
<?php require '../includes/footer.php'; ?>
