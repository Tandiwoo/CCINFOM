<?php
require '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->prepare('DELETE FROM product WHERE productID = ?')->execute([$_POST['id']]);
        header('Location: list.php?msg=' . urlencode('Product deleted.'));
    } catch (PDOException $e) {
<<<<<<< HEAD
<<<<<<< HEAD
=======
        // Happens when restock or sales details rows still use this product (foreign key)
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
=======
        // Happens when restock or sales details rows still use this product (foreign key)
>>>>>>> 7d8de0e637ebe793bc11b2d318b5cc0e5441d5bf
        header('Location: list.php?err=' . urlencode('Cannot delete: this product is still used by restock or sales records. Set its status to Discontinued instead.'));
    }
}
exit;
