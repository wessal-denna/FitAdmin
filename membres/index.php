<?php
require_once '../config/db.php';

$membres = [];
if ($pdo) {
    try {
        $sql = "SELECT m.Id_Membre, m.nom, m.prenom, m.email, m.sexe, MAX(a.date_fin) as date_fin
        FROM membre m
        LEFT JOIN abonnement a ON m.Id_Membre = a.Id_Membre
        GROUP BY m.Id_Membre, m.nom, m.prenom, m.email, m.sexe
        ORDER BY m.nom ASC;";
        $result = $pdo->query($sql);
        $membres = $result->fetchAll();
    } catch (Exception $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
}

include '../include/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Membres</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-dark mb-0">Gestion des Membres</h1>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="add.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i>Ajouter un membre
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
                        <th class="py-3 text-uppercase small fw-bold text-muted">Identité</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Email</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Sexe</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($membres) > 0): ?>
                        <?php foreach ($membres as $row):
                            $aujourdhui = date('Y-m-d');

                            $expire = (!$row['date_fin'] || $row['date_fin'] < $aujourdhui);
                            $statut_texte = !$row['date_fin'] ? 'Aucun' : ($expire ? 'Expiré' : 'Actif');
                            $badge_classe = !$row['date_fin']
                                ? 'bg-secondary-subtle text-secondary border-secondary-subtle'
                                : ($expire
                                    ? 'bg-danger-subtle text-danger border-danger-subtle'
                                    : 'bg-success-subtle text-success border-success-subtle');
                            $icon = !$row['date_fin']
                                ? 'bi-dash-circle-fill'
                                : ($expire ? 'bi-x-circle-fill' : 'bi-check-circle-fill');
                        ?>

                            <tr>
                                <td class="ps-4">
                                    <span class="text-muted small">#<?php echo htmlspecialchars($row['Id_Membre']); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']); ?></div>
                                            <div class="text-muted small">Membre FitLife</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted"><?php echo htmlspecialchars($row['email']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        <?php echo htmlspecialchars($row['sexe']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge border px-3 py-2 rounded-pill <?php echo $badge_classe; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1"></i> <?php echo $statut_texte; ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li>
                                                <a class="dropdown-item text-danger"
                                                    href="delete.php?id=<?php echo $row['Id_Membre']; ?>"
                                                    onclick="return confirm('Supprimer ce membre ?');">
                                                    <i class="bi bi-trash me-2"></i> Supprimer
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-people fs-1 opacity-25"></i>
                                </div>
                                <h5 class="text-muted">Aucun membre trouvé</h5>
                                <p class="text-muted small">
                                    <?php echo isset($conn_error) ? "Erreur de connexion : " . $conn_error : "Commencez par ajouter votre premier membre à la base."; ?>
                                </p>
                                <a href="add.php" class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-2">
                                    Ajouter maintenant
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