<?php
require_once '../config/db.php';

$cours_list = [];
if ($pdo) {
    try {
        // Requête avec jointure pour compter les inscriptions
        $sql = "SELECT c.Id_Cours, c.libelle, c.type, c.duree_minutes, c.horaire, c.capacite, COUNT(i.Id_Inscription) as inscrits
                FROM cours c
                LEFT JOIN inscription i ON c.Id_Cours = i.Id_Cours
                GROUP BY c.Id_Cours, c.libelle, c.type, c.duree_minutes, c.horaire, c.capacite";
        $result = $pdo->query($sql);
        $cours_list = $result->fetchAll();
    } catch (Exception $e) {}
}

include '../include/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cours</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-dark mb-0">Planning des Cours</h1>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-bold text-muted" style="width: 80px;">ID</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Cours</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Durée</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Horaire</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Occupation</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($cours_list) > 0): ?>
                        <?php foreach($cours_list as $row):
                            $complet = ($row['inscrits'] >= $row['capacite']);
                            $presque_complet = (!$complet && $row['inscrits'] >= ($row['capacite'] * 0.8));

                            $statut_texte = $complet ? 'Complet' : ($presque_complet ? 'Presque plein' : 'Disponible');
                            $badge_classe = $complet ? 'bg-danger-subtle text-danger border-danger-subtle' :
                                           ($presque_complet ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-success-subtle text-success border-success-subtle');
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="text-muted small">#<?php echo htmlspecialchars($row['Id_Cours']); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-calendar-event-fill"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['libelle']); ?></div>
                                            <div class="text-muted small"><?php echo htmlspecialchars($row['type']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="text-muted"><?php echo htmlspecialchars($row['duree_minutes']); ?> min</span>
                                </td>
                                <td class="text-center text-dark fw-medium">
                                    <?php echo htmlspecialchars($row['horaire']); ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-block" style="width: 100px;">
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span><?php echo $row['inscrits']; ?>/<?php echo $row['capacite']; ?></span>
                                            <span><?php echo round(($row['inscrits']/$row['capacite'])*100); ?>%</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar <?php echo $complet ? 'bg-danger' : ($presque_complet ? 'bg-warning' : 'bg-success'); ?>"
                                                 role="progressbar" style="width: <?php echo ($row['inscrits']/$row['capacite'])*100; ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge border px-3 py-2 rounded-pill <?php echo $badge_classe; ?>">
                                        <?php echo $statut_texte; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-calendar-x fs-1 opacity-25"></i>
                                </div>
                                <h5 class="text-muted">Aucun cours programmé</h5>
                                <p class="text-muted small">
                                    <?php echo isset($conn_error) ? "Erreur de connexion : " . $conn_error : "Ajoutez des séances de sport à votre planning."; ?>
                                </p>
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
