<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_membre = isset($_POST['Id_Membre']) ? intval($_POST['Id_Membre']) : 0;
    $id_cours = isset($_POST['Id_Cours']) ? intval($_POST['Id_Cours']) : 0;
    $date_ins = isset($_POST['date_inscription']) ? $_POST['date_inscription'] : date('Y-m-d');

    if ($id_membre > 0 && $id_cours > 0) {

        try {
            // 1. Vérifier si le membre a un abonnement actif
            $aujourdhui = date('Y-m-d');
            $stmt_abo = $pdo->prepare("SELECT * FROM abonnement WHERE Id_Membre = ? AND date_fin >= ?");
            $stmt_abo->execute([$id_membre, $aujourdhui]);

            if ($stmt_abo->rowCount() == 0) {
                header("Location: index.php?error=abo_expire");
                exit();
            }

            // 2. Vérifier si le membre est déjà inscrit à ce cours
            $stmt_deja = $pdo->prepare("SELECT * FROM inscription WHERE Id_Membre = ? AND Id_Cours = ?");
            $stmt_deja->execute([$id_membre, $id_cours]);

            if ($stmt_deja->rowCount() > 0) {
                header("Location: index.php?error=deja_inscrit");
                exit();
            }

            // 3. Vérifier si le cours est saturé
            $stmt_cap = $pdo->prepare("SELECT c.capacite, COUNT(i.Id_Inscription) as inscrits
                        FROM cours c
                        LEFT JOIN inscription i ON c.Id_Cours = i.Id_Cours
                        WHERE c.Id_Cours = ?
                        GROUP BY c.Id_Cours, c.capacite");
            $stmt_cap->execute([$id_cours]);
            $cap_data = $stmt_cap->fetch();

            if ($cap_data['inscrits'] >= $cap_data['capacite']) {
                header("Location: index.php?error=cours_complet");
                exit();
            }

            // 4. Insertion
            $stmt_insert = $pdo->prepare("INSERT INTO inscription (Id_Membre, Id_Cours, date_inscription, statut)
                           VALUES (?, ?, ?, 'Confirmé')");
            $stmt_insert->execute([$id_membre, $id_cours, $date_ins]);

            header("Location: index.php?success=1");
            exit();

        } catch (PDOException $e) {
            echo "Erreur SQL : " . $e->getMessage();
        }

    } else {
        header("Location: add.php");
        exit();
    }
} else {
    header("Location: add.php");
    exit();
}
?>
