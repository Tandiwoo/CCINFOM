<?php
require '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->prepare('DELETE FROM supplier WHERE supplierID = ?')->execute([$_POST['id']]);
        header('Location: list.php?msg=' . urlencode('Supplier deleted.'));
    } catch (PDOException $e) {
        // Happens when products/restocks still use this supplier (foreign key)
        header('Location: list.php?err=' . urlencode('Cannot delete: this supplier is still used by products or restocks.'));
    }
}
exit;
