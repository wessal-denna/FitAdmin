<?php
require_once '../config/db.php';

$membres_list = [];
$cours_list = [];

if ($pdo) {
    try {
        $res_membres = $pdo->query("SELECT Id_Membre, nom, prenom FROM membre ORDER BY nom ASC");
        $membres_list = $res_membres->fetchAll();

        $sql_cours = "SELECT c.Id_Cours, c.libelle, c.capacite, COUNT(i.Id_Inscription) as inscrits
                      FROM cours c
                      LEFT JOIN inscription i ON c.Id_Cours = i.Id_Cours
                      GROUP BY c.Id_Cours, c.libelle, c.capacite
                      HAVING inscrits < c.capacite";
        $res_cours = $pdo->query($sql_cours);
        $cours_list = $res_cours->fetchAll();
    } catch (Exception $e) {}
}

include '../include/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Inscriptions</a></li>
                <li class="breadcrumb-item active">Nouvelle</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-5">
                    <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-calendar-plus fs-3"></i>
                    </div>
                    <h2 class="fw-bold">Réserver une Séance</h2>
                    <p class="text-muted">Associez un membre à un cours collectif disponible.</p>
                </div>

                <?php if (!$pdo): ?>
                    <div class="alert alert-warning border-0 shadow-sm">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        La base de données n'est pas accessible. Impossible de charger les listes.
                    </div>
                <?php endif; ?>

                <form action="insert.php" method="POST">
                    <div class="mb-4">
                        <label for="Id_Membre" class="form-label text-muted small fw-bold text-uppercase">Membre</label>
                        <select class="form-select form-select-lg bg-light border-0" id="Id_Membre" name="Id_Membre" required>
                            <option value="">Sélectionner l'adhérent...</option>
                            <?php foreach($membres_list as $m): ?>
                                <option value="<?php echo $m['Id_Membre']; ?>">
                                    <?php echo htmlspecialchars($m['nom'] . " " . $m['prenom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="Id_Cours" class="form-label text-muted small fw-bold text-uppercase">Cours Disponible</label>
                        <select class="form-select form-select-lg bg-light border-0" id="Id_Cours" name="Id_Cours" required>
                            <option value="">Sélectionner le cours...</option>
                            <?php foreach($cours_list as $c): ?>
                                <option value="<?php echo $c['Id_Cours']; ?>">
                                    <?php echo htmlspecialchars($c['libelle']); ?>
                                    (<?php echo ($c['capacite'] - $c['inscrits']); ?> places libres)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="date_inscription" class="form-label text-muted small fw-bold text-uppercase">Date de Séance</label>
                        <input type="date" class="form-control form-control-lg bg-light border-0" id="date_inscription" name="date_inscription" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mt-5 d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm py-3 fw-bold" <?php echo !$pdo ? 'disabled' : ''; ?>>
                            Enregistrer la réservation
                        </button>
                        <a href="index.php" class="btn btn-link link-secondary text-decoration-none py-2">
                            Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    </div> <!-- Fin container principal -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
