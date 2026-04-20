<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sexe = isset($_POST['sexe']) ? $_POST['sexe'] : '';

    // Validation
    if (!empty($nom) && !empty($prenom) && !empty($email)) {

        try {
            $stmt = $pdo->prepare("INSERT INTO membre (nom, prenom, email, sexe) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $sexe]);
            //Redériger
            header("Location: index.php?success=1");
            exit();
        } catch (PDOException $e) {
            echo "Erreur lors de l'insertion : " . $e->getMessage();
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
