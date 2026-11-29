<?php
// ADD and EDIT a sales transaction (the receipt).
// totalAmount and changeAmount are NOT typed: they are calculated from the Sales Details.
require '../config/db.php';
require '../includes/functions.php';
$id = $_GET['id'] ?? null;
$error = null;

$r = ['transactionDate'=>date('Y-m-d'), 'transactionTime'=>date('H:i'), 'customerName'=>'Walk-in',
      'cashierName'=>'', 'paymentMethod'=>'Cash', 'referenceNumber'=>'', 'amountPaid'=>'0',
      'transactionStatus'=>'Completed', 'totalAmount'=>'0.00', 'changeAmount'=>'0.00'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r = array_merge($r, $_POST);
    $ref = trim($_POST['referenceNumber']) === '' ? null : trim($_POST['referenceNumber']);
    $cust = trim($_POST['customerName']) === '' ? 'Walk-in' : trim($_POST['customerName']);
    $paid = ($_POST['paymentMethod'] === 'Utang') ? 0 : (float)$_POST['amountPaid'];
    $newStatus = $_POST['transactionStatus'];

    try {
        $pdo->beginTransaction();
        if ($id) {
            $q = $pdo->prepare('SELECT transactionStatus FROM salestransaction WHERE transactionID = ? FOR UPDATE');
            $q->execute([$id]);
            $oldStatus = $q->fetchColumn();
            if ($oldStatus === false) throw new Exception('Not found');

            $pdo->prepare('UPDATE salestransaction SET transactionDate=?, transactionTime=?, customerName=?,
                           cashierName=?, paymentMethod=?, referenceNumber=?, amountPaid=?, transactionStatus=?
                           WHERE transactionID=?')
                ->execute([$_POST['transactionDate'], $_POST['transactionTime'], $cust, $_POST['cashierName'],
                           $_POST['paymentMethod'], $ref, $paid, $newStatus, $id]);

            // Status changed -> move stock
            if ($oldStatus === 'Completed' && $newStatus === 'Cancelled') {
                adjustStockForTransaction($pdo, $id, +1);   // cancel = return stock
            } elseif ($oldStatus === 'Cancelled' && $newStatus === 'Completed') {
                adjustStockForTransaction($pdo, $id, -1);   // re-complete = take stock again
            }
            recalcTransaction($pdo, $id);
            $msg = 'Transaction updated.';
        } else {
            $pdo->prepare('INSERT INTO salestransaction (transactionDate, transactionTime, customerName,
                           cashierName, paymentMethod, referenceNumber, totalAmount, amountPaid, changeAmount,
                           transactionStatus) VALUES (?,?,?,?,?,?,0,?,0,?)')
                ->execute([$_POST['transactionDate'], $_POST['transactionTime'], $cust, $_POST['cashierName'],
                           $_POST['paymentMethod'], $ref, $paid, $newStatus]);
            $msg = 'Transaction added. Now add the items (click Items).';
        }
        $pdo->commit();
        header('Location: list.php?msg=' . urlencode($msg));
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = 'Could not save. If you are re-completing a cancelled sale, there may not be enough stock.';
    }
} elseif ($id) {
    $q = $pdo->prepare('SELECT * FROM salestransaction WHERE transactionID = ?');
    $q->execute([$id]);
    $r = $q->fetch() ?: $r;
}

$title = $id ? 'Edit Transaction' : 'Add Transaction';
require '../includes/header.php';
?>
<h2><?= $title ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
  <div class="col-md-4"><label class="form-label">Date</label>
    <input class="form-control" type="date" name="transactionDate" required value="<?= h($r['transactionDate']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Time</label>
    <input class="form-control" type="time" name="transactionTime" required value="<?= h($r['transactionTime']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Status</label>
    <select class="form-select" name="transactionStatus">
      <?php foreach (['Completed','Cancelled'] as $o): ?>
        <option <?= $r['transactionStatus'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-6"><label class="form-label">Customer Name</label>
    <input class="form-control" name="customerName" value="<?= h($r['customerName']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Cashier Name</label>
    <input class="form-control" name="cashierName" required value="<?= h($r['cashierName']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Payment Method</label>
    <select class="form-select" name="paymentMethod">
      <?php foreach (['Cash','GCash','Maya','Utang'] as $o): ?>
        <option <?= $r['paymentMethod'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-4"><label class="form-label">Reference Number (GCash/Maya)</label>
    <input class="form-control" name="referenceNumber" value="<?= h($r['referenceNumber']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Amount Paid (0 for Utang)</label>
    <input class="form-control" type="number" step="0.01" min="0" name="amountPaid" value="<?= h($r['amountPaid']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Total Amount (auto from items)</label>
    <input class="form-control" readonly value="<?= h($r['totalAmount']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Change (auto)</label>
    <input class="form-control" readonly value="<?= h($r['changeAmount']) ?>"></div>
  <div class="col-12">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="list.php">Cancel</a>
  </div>
</form>
<?php require '../includes/footer.php'; ?>
