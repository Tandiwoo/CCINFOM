<?php
// Deleting an item returns its stock (only if the transaction is Completed)
// and updates the transaction total.
require '../config/db.php';
require '../includes/functions.php';
$back = 'list.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['back'])) $back = 'list.php?transaction=' . urlencode($_POST['back']);
    $sep = strpos($back, '?') === false ? '?' : '&';
    try {
        $pdo->beginTransaction();
        $q = $pdo->prepare('SELECT d.productID, d.quantitySold, d.transactionID, t.transactionStatus
                            FROM salesdetails d JOIN salestransaction t ON t.transactionID = d.transactionID
                            WHERE d.salesDetailID = ? FOR UPDATE');
        $q->execute([$_POST['id']]);
        $old = $q->fetch();
        if (!$old) throw new Exception('Not found');

        if ($old['transactionStatus'] === 'Completed') {
            $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
                ->execute([$old['quantitySold'], $old['productID']]);
        }
        $pdo->prepare('DELETE FROM salesdetails WHERE salesDetailID = ?')->execute([$_POST['id']]);
        recalcTransaction($pdo, $old['transactionID']);
        $pdo->commit();
        header('Location: ' . $back . $sep . 'msg=' . urlencode('Item deleted and stock returned.'));
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        header('Location: ' . $back . $sep . 'err=' . urlencode('Could not delete this item.'));
    }
}
exit;
