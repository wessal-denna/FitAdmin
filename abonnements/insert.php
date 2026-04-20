<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage basique
    $id_membre = isset($_POST['Id_Membre']) ? intval($_POST['Id_Membre']) : 0;
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    $prix = isset($_POST['prix']) ? floatval($_POST['prix']) : 0.0;
    $date_debut = isset($_POST['date_debut']) ? $_POST['date_debut'] : '';
    $date_fin = isset($_POST['date_fin']) ? $_POST['date_fin'] : '';

    // Validation simple
    if ($id_membre > 0 && !empty($type) && $prix >= 0 && !empty($date_debut) && !empty($date_fin)) {

        try {
            $stmt = $pdo->prepare("INSERT INTO abonnement (Id_Membre, type, prix, date_debut, date_fin)
                    VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$id_membre, $type, $prix, $date_debut, $date_fin]);

            header("Location: index.php?success=1");
            exit();
        } catch (PDOException $e) {
            echo "Erreur lors de l'enregistrement : " . $e->getMessage();
        }

    } else {
        header("Location: add.php?error=fields_required");
        exit();
    }
} else {
    header("Location: add.php");
    exit();
}
?>
