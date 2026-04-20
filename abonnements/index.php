<?php
require_once '../config/db.php';

$abonnements_list = [];
if ($pdo) {
    try {
        $sql = "SELECT a.Id_Abonnement, m.nom, m.prenom, a.type, a.prix, a.date_debut, a.date_fin
                FROM abonnement a
                JOIN membre m ON a.Id_Membre = m.Id_Membre
                ORDER BY a.date_fin ASC";
        $result = $pdo->query($sql);
        $abonnements_list = $result->fetchAll();
    } catch (Exception $e) {}
}

include '../include/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Abonnements</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-dark mb-0">Suivi des Abonnements</h1>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="add.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-shield-plus me-2"></i>Ajouter un contrat
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-bold text-muted" style="width: 80px;">ID</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Adhérent</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Formule</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Tarif</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Validité</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($abonnements_list) > 0):
                        $aujourdhui = date('Y-m-d');
                    ?>
                        <?php foreach($abonnements_list as $row):
                            $expire = ($row['date_fin'] < $aujourdhui);
                            $statut_texte = $expire ? 'Expiré' : 'Actif';
                            $badge_classe = $expire ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle';
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="text-muted small">#<?php echo htmlspecialchars($row['Id_Abonnement']); ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nom'] . " " . $row['prenom']); ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border fw-normal px-3 py-2 rounded-pill">
                                        <?php echo htmlspecialchars($row['type']); ?>
                                    </span>
                                </td>
                                <td class="text-center fw-bold text-dark">
                                    <?php echo htmlspecialchars($row['prix']); ?> €
                                </td>
                                <td class="text-center">
                                    <div class="small">
                                        <div class="text-muted">du <?php echo date('d/m/Y', strtotime($row['date_debut'])); ?></div>
                                        <div class="fw-medium text-dark">au <?php echo date('d/m/Y', strtotime($row['date_fin'])); ?></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge border px-3 py-2 rounded-pill <?php echo $badge_classe; ?>">
                                        <?php echo $statut_texte; ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="delete.php?id=<?php echo $row['Id_Abonnement']; ?>"
                                       class="btn btn-outline-danger btn-sm rounded-circle shadow-sm"
                                       onclick="return confirm('Supprimer définitivement cet abonnement ?');"
                                       title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-shield-x fs-1 opacity-25"></i>
                                </div>
                                <h5 class="text-muted">Aucun abonnement</h5>
                                <p class="text-muted small">
                                    <?php echo isset($conn_error) ? "Erreur de connexion : " . $conn_error : "Les contrats de vos membres s'afficheront ici."; ?>
                                </p>
                                <a href="add.php" class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-2">
                                    Créer un abonnement
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div> <!-- Fin container principal -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
