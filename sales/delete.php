<?php
// Deleting a transaction also deletes its items (ON DELETE CASCADE).
// If the sale was Completed, the stock is returned first.
require '../config/db.php';
require '../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $q = $pdo->prepare('SELECT transactionStatus FROM salestransaction WHERE transactionID = ? FOR UPDATE');
        $q->execute([$_POST['id']]);
        $status = $q->fetchColumn();
        if ($status === false) throw new Exception('Not found');

        if ($status === 'Completed') adjustStockForTransaction($pdo, $_POST['id'], +1);
        $pdo->prepare('DELETE FROM salestransaction WHERE transactionID = ?')->execute([$_POST['id']]);
        $pdo->commit();
        header('Location: list.php?msg=' . urlencode('Transaction deleted and stock returned.'));
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        header('Location: list.php?err=' . urlencode('Could not delete this transaction.'));
    }
}
exit;
