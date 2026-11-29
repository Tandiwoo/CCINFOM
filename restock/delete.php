<?php
// Deleting a restock removes that quantity from the product's stock.
require '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $q = $pdo->prepare('SELECT productID, quantityReceived FROM restock WHERE restockID = ? FOR UPDATE');
        $q->execute([$_POST['id']]);
        $old = $q->fetch();
        if (!$old) throw new Exception('Not found');

        $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity - ? WHERE productID = ?')
            ->execute([$old['quantityReceived'], $old['productID']]);   // fails if stock would go below 0
        $pdo->prepare('DELETE FROM restock WHERE restockID = ?')->execute([$_POST['id']]);
        $pdo->commit();
        header('Location: list.php?msg=' . urlencode('Restock deleted and stock reduced.'));
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        header('Location: list.php?err=' . urlencode('Cannot delete: stock would go below 0 (items already sold).'));
    }
}
exit;
