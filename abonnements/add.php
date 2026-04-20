<?php
require_once '../config/db.php';

$membres_list = [];
if ($pdo) {
    try {
        $res_membres = $pdo->query("SELECT Id_Membre, nom, prenom FROM membre ORDER BY nom ASC");
        $membres_list = $res_membres->fetchAll();
    } catch (Exception $e) {
    }
}

include '../include/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Abonnements</a></li>
                <li class="breadcrumb-item active">Nouveau contrat</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-5">
                    <div class="bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h2 class="fw-bold">Nouveau Contrat</h2>
                    <p class="text-muted">Définissez la formule et la durée de l'abonnement.</p>
                </div>

                <?php if (!$pdo): ?>
                    <div class="alert alert-warning border-0 shadow-sm">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        La base de données n'est pas accessible.
                    </div>
                <?php endif; ?>

                <form action="insert.php" method="POST">
                    <div class="mb-4">
                        <label for="Id_Membre" class="form-label text-muted small fw-bold text-uppercase">Adhérent</label>
                        <select class="form-select form-select-lg bg-light border-0" id="Id_Membre" name="Id_Membre" required>
                            <option value="">Sélectionner le membre...</option>
                            <?php foreach ($membres_list as $m): ?>
                                <option value="<?php echo $m['Id_Membre']; ?>">
                                    <?php echo htmlspecialchars($m['nom'] . " " . $m['prenom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label for="type" class="form-label text-muted small fw-bold text-uppercase">Formule</label>
                            <select class="form-select form-select-lg bg-light border-0" id="type" name="type" required>
                                <option value="">Choisir une formule...</option>
                                <option value="Mensuel">Mensuel</option>
                                <option value="Annuel">Annuel</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="prix" class="form-label text-muted small fw-bold text-uppercase">Prix (€)</label>
                            <input type="number" step="0.01"
                                class="form-control form-control-lg bg-light border-0"
                                id="prix" name="prix" required
                                placeholder="0.00" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="date_debut" class="form-label text-muted small fw-bold text-uppercase">Date de début</label>
                            <input type="date" class="form-control form-control-lg bg-light border-0" id="date_debut" name="date_debut" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="date_fin" class="form-label text-muted small fw-bold text-uppercase">Date de fin</label>
                            <input type="date" class="form-control form-control-lg bg-light border-0" id="date_fin" name="date_fin" required>
                        </div>
                    </div>

                    <div class="mt-5 d-grid gap-2">
                        <button type="submit" class="btn btn-warning text-white btn-lg rounded-pill shadow-sm py-3 fw-bold" <?php echo !$pdo ? 'disabled' : ''; ?>>
                            Activer l'abonnement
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
<script>
    document.getElementById('type').addEventListener('change', function() {
        const type = this.value;
        const prix = document.getElementById('prix');

        if (type === "Mensuel") {
            prix.value = 40.00;
        } else if (type === "Annuel") {
            prix.value = 350.00;
        } else {
            prix.value = "";
        }
    });
</script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>