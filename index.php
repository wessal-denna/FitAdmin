<?php
// importer une seule fois le fichier de connexion à la base de données 
require_once 'config/db.php';
// calcul de dates ( aujourd + date d'ici dans 7 jours )
$aujourdhui = date('Y-m-d');
$dans_7_jours = date('Y-m-d', strtotime('+7 days'));

$count_membres = 0;
$count_cours = 0;
$count_complet = 0;
$count_alerte_cours = 0;
$count_inscriptions = 0;
$count_abonnements = 0;
$count_exp = 0;
$count_alerte_abo = 0;
$count_actifs = 0;

if ($pdo) {
    try {
        // 1. Membres
        $res_membres = $pdo->query("SELECT COUNT(*) as total FROM membre");
        $count_membres = $res_membres->fetch()['total'];

        // 2. Cours
        $res_cours = $pdo->query("SELECT COUNT(*) as total FROM cours");
        $count_cours = $res_cours->fetch()['total'];

        // Cours complets
        $sql_complet = "SELECT COUNT(*) as total FROM (
            SELECT c.Id_Cours FROM cours c
            JOIN inscription i ON c.Id_Cours = i.Id_Cours
            GROUP BY c.Id_Cours, c.capacite
            HAVING COUNT(i.Id_Inscription) >= c.capacite
        ) as t";
        $res_complet = $pdo->query($sql_complet);
        $count_complet = $res_complet->fetch()['total'];

        // Cours presque complets (>= 80%)
        $sql_alerte_cours = "SELECT COUNT(*) as total FROM (
            SELECT c.Id_Cours FROM cours c
            JOIN inscription i ON c.Id_Cours = i.Id_Cours
            GROUP BY c.Id_Cours, c.capacite
            HAVING COUNT(i.Id_Inscription) >= (c.capacite * 0.8) AND COUNT(i.Id_Inscription) < c.capacite
        ) as t";
        $res_alerte_cours = $pdo->query($sql_alerte_cours);
        $count_alerte_cours = $res_alerte_cours->fetch()['total'];

        // 3. Inscriptions
        $res_inscriptions = $pdo->query("SELECT COUNT(*) as total FROM inscription");
        $count_inscriptions = $res_inscriptions->fetch()['total'];

        // 4. Abonnements
        $res_abonnements = $pdo->query("SELECT COUNT(*) as total FROM abonnement");
        $count_abonnements = $res_abonnements->fetch()['total'];

        // Abonnements expirés
        $stmt_exp = $pdo->prepare("SELECT COUNT(*) as total FROM abonnement WHERE date_fin < ?");
        $stmt_exp->execute([$aujourdhui]);
        $count_exp = $stmt_exp->fetch()['total'];

        // Abonnements expirant bientôt (7 jours)
        $stmt_alerte_abo = $pdo->prepare("SELECT COUNT(*) as total FROM abonnement WHERE date_fin >= ? AND date_fin <= ?");
        $stmt_alerte_abo->execute([$aujourdhui, $dans_7_jours]);
        $count_alerte_abo = $stmt_alerte_abo->fetch()['total'];

        $count_actifs = $count_abonnements - $count_exp;
    } catch (Exception $e) {}
}

include 'include/header.php';
?>

<div class="row align-items-center mb-5">
    <div class="col-md-8">
        <h1 class="fw-bold text-dark mb-1">Centre de Contrôle</h1>
        <p class="text-muted">Vue d'ensemble de votre établissement FitLife.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <?php if(isset($conn_status)): ?>
            <span class="badge bg-info-subtle text-info border border-info-subtle py-2 px-3">
                <i class="bi bi-database-check me-1"></i> <?php echo $conn_status; ?>
            </span>
        <?php else: ?>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-3">
                <i class="bi bi-exclamation-triangle me-1"></i> <?php echo $conn_error; ?>
            </span>
        <?php endif; ?>
    </div>
</div>

<!-- Section Alertes -->
<?php if ($count_alerte_abo > 0 || $count_alerte_cours > 0 || $count_exp > 0): ?>
<div class="row mb-5">
    <div class="col-md-12">
        <div class="card bg-white border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-danger text-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="bi bi-bell-fill me-2"></i> Alertes de Gestion</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if ($count_exp > 0): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger-subtle text-danger rounded-circle p-2 me-3">
                                    <i class="bi bi-x-circle-fill"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Abonnements expirés</h6>
                                    <small class="text-muted">Action immédiate requise pour ces membres.</small>
                                </div>
                            </div>
                            <span class="badge bg-danger fs-6 rounded-pill px-3"><?php echo $count_exp; ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($count_alerte_abo > 0): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning-subtle text-warning rounded-circle p-2 me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Fin de contrat proche</h6>
                                    <small class="text-muted">Abonnements expirant dans moins de 7 jours.</small>
                                </div>
                            </div>
                            <span class="badge bg-warning text-dark fs-6 rounded-pill px-3"><?php echo $count_alerte_abo; ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($count_alerte_cours > 0): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info-subtle text-info rounded-circle p-2 me-3">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Saturation des cours</h6>
                                    <small class="text-muted">Cours ayant atteint plus de 80% de capacité.</small>
                                </div>
                            </div>
                            <span class="badge bg-info text-dark fs-6 rounded-pill px-3"><?php echo $count_alerte_cours; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Section Statistiques -->
<div class="row g-4 text-center">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm hover-lift py-3">
            <div class="card-body">
                <div class="bg-primary-subtle text-primary rounded-3 py-2 px-3 d-inline-block mb-3">
                    <i class="bi bi-person-badge fs-3"></i>
                </div>
                <h5 class="text-muted small fw-bold text-uppercase mb-2">Membres</h5>
                <h2 class="display-6 fw-bold mb-3"><?php echo $count_membres; ?></h2>
                <a href="membres/index.php" class="btn btn-primary btn-sm rounded-pill px-4">Gérer</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm hover-lift py-3">
            <div class="card-body">
                <div class="bg-info-subtle text-info rounded-3 py-2 px-3 d-inline-block mb-3">
                    <i class="bi bi-calendar3 fs-3"></i>
                </div>
                <h5 class="text-muted small fw-bold text-uppercase mb-2">Cours</h5>
                <h2 class="display-6 fw-bold mb-3"><?php echo $count_cours; ?></h2>
                <div class="text-muted small mb-3">
                    <span class="text-danger fw-bold"><?php echo $count_complet; ?></span> complets /
                    <span class="text-success fw-bold"><?php echo ($count_cours - $count_complet); ?></span> dispos
                </div>
                <a href="cours/index.php" class="btn btn-info text-white btn-sm rounded-pill px-4">Voir</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm hover-lift py-3">
            <div class="card-body">
                <div class="bg-warning-subtle text-warning rounded-3 py-2 px-3 d-inline-block mb-3">
                    <i class="bi bi-journal-check fs-3"></i>
                </div>
                <h5 class="text-muted small fw-bold text-uppercase mb-2">Inscriptions</h5>
                <h2 class="display-6 fw-bold mb-3"><?php echo $count_inscriptions; ?></h2>
                <p class="text-muted small mb-3">Réservations validées</p>
                <a href="inscriptions/index.php" class="btn btn-warning text-white btn-sm rounded-pill px-4">Suivi</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm hover-lift py-3">
            <div class="card-body">
                <div class="bg-success-subtle text-success rounded-3 py-2 px-3 d-inline-block mb-3">
                    <i class="bi bi-shield-check fs-3"></i>
                </div>
                <h5 class="text-muted small fw-bold text-uppercase mb-2">Abonnements</h5>
                <h2 class="display-6 fw-bold mb-3"><?php echo $count_abonnements ; ?></h2>
                <div class="text-muted small mb-3">
                    <span class="text-success fw-bold"><?php echo $count_actifs; ?></span> actifs /
                    <span class="text-danger fw-bold"><?php echo $count_exp; ?></span> expirés
                </div>
                <a href="abonnements/index.php" class="btn btn-success btn-sm rounded-pill px-4">Bilan</a>
            </div>
        </div>
    </div>
</div>

    </div> <!-- Fin container principal -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
