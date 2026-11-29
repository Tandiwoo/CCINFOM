<?php
// ADD and EDIT one item of a receipt. Updates product stock and the transaction total.
// Stock only changes when the transaction is 'Completed'.
require '../config/db.php';
require '../includes/functions.php';
$id = $_GET['id'] ?? null;
$error = null;

// Take stock from a product (rejects if not enough)
function deductStock(PDO $pdo, $productID, $qty) {
    $st = $pdo->prepare('SELECT stockQuantity FROM product WHERE productID = ? FOR UPDATE');
    $st->execute([$productID]);
    $stock = (int)$st->fetchColumn();
    if ($qty > $stock) throw new Exception("Not enough stock. Available: $stock.");
    $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity - ? WHERE productID = ?')
        ->execute([$qty, $productID]);
}

$d = ['transactionID'=>$_GET['transaction'] ?? '', 'productID'=>'', 'lineNumber'=>'', 'quantitySold'=>'',
      'unitPriceAtSale'=>'', 'unitCostAtSale'=>'', 'itemDiscount'=>'0', 'subtotal'=>'', 'remarks'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_merge($d, $_POST);
    $qty      = (int)$_POST['quantitySold'];
    $price    = (float)$_POST['unitPriceAtSale'];
    $cost     = (float)$_POST['unitCostAtSale'];
    $discount = (float)$_POST['itemDiscount'];
    $product  = (int)$_POST['productID'];
    $subtotal = round($qty * $price - $discount, 2);   // subtotal = (qty x price) - discount
    $remarks  = trim($_POST['remarks']) === '' ? null : trim($_POST['remarks']);

    if ($qty <= 0)          $error = 'Quantity must be greater than 0.';
    elseif ($subtotal < 0)  $error = 'Discount is bigger than the line amount.';
    else {
        try {
            $pdo->beginTransaction();
            if ($id) {
                // ---------- EDIT ----------
                $q = $pdo->prepare('SELECT d.productID, d.quantitySold, d.transactionID, t.transactionStatus
                                    FROM salesdetails d JOIN salestransaction t ON t.transactionID = d.transactionID
                                    WHERE d.salesDetailID = ? FOR UPDATE');
                $q->execute([$id]);
                $old = $q->fetch();
                if (!$old) throw new Exception('Item not found.');
                $tid = $old['transactionID'];

                if ($old['transactionStatus'] === 'Completed') {
                    // 1) return the old quantity, 2) take the new quantity
                    $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
                        ->execute([$old['quantitySold'], $old['productID']]);
                    deductStock($pdo, $product, $qty);
                }
                $pdo->prepare('UPDATE salesdetails SET productID=?, quantitySold=?, unitPriceAtSale=?,
                               unitCostAtSale=?, itemDiscount=?, subtotal=?, remarks=? WHERE salesDetailID=?')
                    ->execute([$product, $qty, $price, $cost, $discount, $subtotal, $remarks, $id]);
                $msg = 'Item updated.';
            } else {
                // ---------- ADD ----------
                $tid = (int)$_POST['transactionID'];
                $q = $pdo->prepare('SELECT transactionStatus FROM salestransaction WHERE transactionID = ? FOR UPDATE');
                $q->execute([$tid]);
                $status = $q->fetchColumn();
                if ($status === false) throw new Exception('Please choose a transaction.');

                if ($status === 'Completed') deductStock($pdo, $product, $qty);

                $ln = $pdo->prepare('SELECT COALESCE(MAX(lineNumber), 0) + 1 FROM salesdetails WHERE transactionID = ?');
                $ln->execute([$tid]);
                $line = (int)$ln->fetchColumn();

                $pdo->prepare('INSERT INTO salesdetails (transactionID, productID, lineNumber, quantitySold,
                               unitPriceAtSale, unitCostAtSale, itemDiscount, subtotal, remarks)
                               VALUES (?,?,?,?,?,?,?,?,?)')
                    ->execute([$tid, $product, $line, $qty, $price, $cost, $discount, $subtotal, $remarks]);
                $msg = 'Item added.';
            }
            recalcTransaction($pdo, $tid);   // update the receipt total and change
            $pdo->commit();
            header('Location: list.php?transaction=' . $tid . '&msg=' . urlencode($msg));
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = ($e instanceof PDOException) ? 'Could not save. Please check all fields.' : $e->getMessage();
        }
    }
} elseif ($id) {
    $q = $pdo->prepare('SELECT * FROM salesdetails WHERE salesDetailID = ?');
    $q->execute([$id]);
    $d = $q->fetch() ?: $d;
}

$transactions = $pdo->query('SELECT transactionID, transactionDate, customerName, transactionStatus
                             FROM salestransaction ORDER BY transactionID DESC')->fetchAll();
$ps = $pdo->prepare("SELECT productID, productName, unitPrice, unitCost, stockQuantity FROM product
                     WHERE status = 'Active' OR productID = ? ORDER BY productName");
$ps->execute([(int)$d['productID']]);
$products = $ps->fetchAll();

$title = $id ? 'Edit Item' : 'Add Item';
require '../includes/header.php';
?>
<h2><?= $title ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
  <div class="col-md-6"><label class="form-label">Transaction</label>
    <?php if ($id): ?>
      <input class="form-control" readonly value="#<?= h($d['transactionID']) ?>">
      <input type="hidden" name="transactionID" value="<?= h($d['transactionID']) ?>">
    <?php else: ?>
      <select class="form-select" name="transactionID" required>
        <option value="">-- choose --</option>
        <?php foreach ($transactions as $t): ?>
          <option value="<?= $t['transactionID'] ?>" <?= $d['transactionID'] == $t['transactionID'] ? 'selected' : '' ?>>
            #<?= $t['transactionID'] ?> - <?= h($t['transactionDate']) ?> - <?= h($t['customerName']) ?> (<?= h($t['transactionStatus']) ?>)</option>
        <?php endforeach; ?>
      </select>
    <?php endif; ?></div>
  <div class="col-md-6"><label class="form-label">Product</label>
    <select class="form-select" name="productID" id="product" required>
      <option value="">-- choose --</option>
      <?php foreach ($products as $p): ?>
        <option value="<?= $p['productID'] ?>" data-price="<?= h($p['unitPrice']) ?>" data-cost="<?= h($p['unitCost']) ?>"
          <?= $d['productID'] == $p['productID'] ? 'selected' : '' ?>>
          <?= h($p['productName']) ?> (stock: <?= h($p['stockQuantity']) ?>)</option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-3"><label class="form-label">Quantity</label>
    <input class="form-control" type="number" min="1" name="quantitySold" id="qty" required value="<?= h($d['quantitySold']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Unit Price</label>
    <input class="form-control" type="number" step="0.01" min="0" name="unitPriceAtSale" id="price" required value="<?= h($d['unitPriceAtSale']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Unit Cost</label>
    <input class="form-control" type="number" step="0.01" min="0" name="unitCostAtSale" id="cost" required value="<?= h($d['unitCostAtSale']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Item Discount</label>
    <input class="form-control" type="number" step="0.01" min="0" name="itemDiscount" id="disc" value="<?= h($d['itemDiscount']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Subtotal (auto)</label>
    <input class="form-control" id="subtotal" readonly></div>
  <div class="col-md-8"><label class="form-label">Remarks</label>
    <input class="form-control" name="remarks" value="<?= h($d['remarks']) ?>"></div>
  <div class="col-12">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="list.php<?= $d['transactionID'] ? '?transaction=' . h($d['transactionID']) : '' ?>">Cancel</a>
  </div>
</form>

<script>
// Live subtotal; picking a product fills price and cost (you can still change them)
const $ = id => document.getElementById(id);
function calc() { $('subtotal').value = ((+$('qty').value || 0) * (+$('price').value || 0) - (+$('disc').value || 0)).toFixed(2); }
$('product').addEventListener('change', () => {
  const o = $('product').options[$('product').selectedIndex];
  if (o.dataset.price) { $('price').value = o.dataset.price; $('cost').value = o.dataset.cost; }
  calc();
});
['qty','price','disc'].forEach(i => $(i).addEventListener('input', calc));
calc();
</script>
<?php require '../includes/footer.php'; ?>
