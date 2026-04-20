<?php
require_once '../config/db.php';

$inscriptions_list = [];
if ($pdo) {
    try {
        $sql = "SELECT 
            i.Id_Inscription, 
            m.nom, m.prenom, 
            c.libelle, 
            c.capacite,
            i.date_inscription, 
            i.statut,
            (SELECT COUNT(*) FROM inscription i2 WHERE i2.Id_Cours = c.Id_Cours) as total_inscrits
        FROM inscription i
        JOIN membre m ON i.Id_Membre = m.Id_Membre
        JOIN cours c ON i.Id_Cours = c.Id_Cours
        ORDER BY i.date_inscription DESC";
        $result = $pdo->query($sql);
        $inscriptions_list = $result->fetchAll();
    } catch (Exception $e) {
    }
}

include '../include/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Inscriptions</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-dark mb-0">Gestion des Inscriptions</h1>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="add.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i>Nouvelle inscription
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
                        <th class="py-3 text-uppercase small fw-bold text-muted">Membre</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Cours</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Date</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($inscriptions_list) > 0): ?>
                        <?php foreach ($inscriptions_list as $row):

                            $complet = ($row['total_inscrits'] >= $row['capacite']);

                            $statut_texte = $complet ? 'Cours complet' : 'Confirmé';

                            $badge_classe = $complet
                                ? 'bg-danger-subtle text-danger border-danger-subtle'
                                : 'bg-success-subtle text-success border-success-subtle';

                            $icon = $complet ? 'bi-x-circle-fill' : 'bi-check-circle-fill';

                        ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="text-muted small">#<?php echo htmlspecialchars($row['Id_Inscription']); ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nom'] . " " . $row['prenom']); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                        <?php echo htmlspecialchars($row['libelle']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo date('d/m/Y', strtotime($row['date_inscription'])); ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge border px-3 py-2 rounded-pill <?php echo $badge_classe; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1"></i>
                                        <?php echo $statut_texte; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-journal-x fs-1 opacity-25"></i>
                                </div>
                                <h5 class="text-muted">Aucune inscription</h5>
                                <p class="text-muted small">
                                    <?php echo isset($conn_error) ? "Erreur de connexion : " . $conn_error : "Les réservations aux cours apparaîtront ici."; ?>
                                </p>
                                <a href="add.php" class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-2">
                                    Inscrire un membre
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