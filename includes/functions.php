<?php
// Shared helpers for sales + salesdetails. Use: require '../includes/functions.php';

// Recalculate totalAmount (sum of subtotals) and changeAmount of one transaction.
function recalcTransaction(PDO $pdo, $transactionID) {
    $pdo->prepare('UPDATE salestransaction t
                   SET t.totalAmount = (SELECT COALESCE(SUM(d.subtotal), 0)
                                        FROM salesdetails d WHERE d.transactionID = t.transactionID)
                   WHERE t.transactionID = ?')->execute([$transactionID]);
    $pdo->prepare("UPDATE salestransaction
                   SET changeAmount = IF(paymentMethod = 'Utang', 0, GREATEST(amountPaid - totalAmount, 0))
                   WHERE transactionID = ?")->execute([$transactionID]);
}

// Move stock for ALL items of a transaction.
// $direction = +1 -> return stock (cancel/delete a completed sale)
// $direction = -1 -> take stock again (re-complete a cancelled sale)
// Throws an Exception if stock is not enough. Call inside a DB transaction.
function adjustStockForTransaction(PDO $pdo, $transactionID, $direction) {
    $items = $pdo->prepare('SELECT productID, quantitySold FROM salesdetails WHERE transactionID = ?');
    $items->execute([$transactionID]);
    foreach ($items->fetchAll() as $it) {
        if ($direction < 0) {
            $st = $pdo->prepare('SELECT stockQuantity FROM product WHERE productID = ? FOR UPDATE');
            $st->execute([$it['productID']]);
            if ((int)$st->fetchColumn() < (int)$it['quantitySold']) {
                throw new Exception('Not enough stock.');
            }
        }
        $pdo->prepare('UPDATE product SET stockQuantity = stockQuantity + ? WHERE productID = ?')
            ->execute([$direction * $it['quantitySold'], $it['productID']]);
    }
}
