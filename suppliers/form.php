<?php
// One file for both ADD and EDIT. If ?id=.. is present -> edit mode.
require '../config/db.php';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        $_POST['supplierName'], $_POST['contactPerson'], $_POST['contactNumber'],
        $_POST['email'], $_POST['address'], $_POST['city'], $_POST['supplierType'],
        $_POST['paymentTerms'], $_POST['status'], $_POST['dateRegistered'],
    ];
    if ($id) {
        $sql = 'UPDATE supplier SET supplierName=?, contactPerson=?, contactNumber=?, email=?,
                address=?, city=?, supplierType=?, paymentTerms=?, status=?, dateRegistered=?
                WHERE supplierID=?';
        $data[] = $id;
        $msg = 'Supplier updated.';
    } else {
        $sql = 'INSERT INTO supplier (supplierName, contactPerson, contactNumber, email, address,
                city, supplierType, paymentTerms, status, dateRegistered)
                VALUES (?,?,?,?,?,?,?,?,?,?)';
        $msg = 'Supplier added.';
    }
    $pdo->prepare($sql)->execute($data);
    header('Location: list.php?msg=' . urlencode($msg));
    exit;
}

// Load existing record for edit mode (or blanks for add mode)
$s = ['supplierName'=>'','contactPerson'=>'','contactNumber'=>'','email'=>'','address'=>'',
      'city'=>'','supplierType'=>'Distributor','paymentTerms'=>'','status'=>'Active',
      'dateRegistered'=>date('Y-m-d')];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM supplier WHERE supplierID = ?');
    $stmt->execute([$id]);
    $s = $stmt->fetch() ?: $s;
}

$title = $id ? 'Edit Supplier' : 'Add Supplier';
require '../includes/header.php';
?>
<h2><?= $title ?></h2>
<form method="post" class="row g-3" style="max-width:700px">
  <div class="col-12"><label class="form-label">Supplier Name</label>
    <input class="form-control" name="supplierName" required value="<?= h($s['supplierName']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Contact Person</label>
    <input class="form-control" name="contactPerson" value="<?= h($s['contactPerson']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Contact Number</label>
    <input class="form-control" name="contactNumber" value="<?= h($s['contactNumber']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Email</label>
    <input class="form-control" type="email" name="email" value="<?= h($s['email']) ?>"></div>
  <div class="col-md-6"><label class="form-label">City</label>
    <input class="form-control" name="city" value="<?= h($s['city']) ?>"></div>
  <div class="col-12"><label class="form-label">Address</label>
    <input class="form-control" name="address" value="<?= h($s['address']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Type</label>
    <select class="form-select" name="supplierType">
      <?php foreach (['Distributor','Wholesaler','Direct Supplier','Individual'] as $o): ?>
        <option <?= $s['supplierType'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-4"><label class="form-label">Payment Terms</label>
    <input class="form-control" name="paymentTerms" value="<?= h($s['paymentTerms']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Status</label>
    <select class="form-select" name="status">
      <?php foreach (['Active','Inactive'] as $o): ?>
        <option <?= $s['status'] === $o ? 'selected' : '' ?>><?= $o ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="col-md-4"><label class="form-label">Date Registered</label>
    <input class="form-control" type="date" name="dateRegistered" required value="<?= h($s['dateRegistered']) ?>"></div>
  <div class="col-12">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="list.php">Cancel</a>
  </div>
</form>
<?php require '../includes/footer.php'; ?>
