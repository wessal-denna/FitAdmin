<?php
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM abonnement WHERE Id_Abonnement = ?");
        $stmt->execute([$id]);

        header("Location: index.php?success=1");
        exit();
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
