<?php include '../include/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Membres</a></li>
                <li class="breadcrumb-item active">Nouveau</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-5">
                    <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>
                    <h2 class="fw-bold">Ajouter un Membre</h2>
                    <p class="text-muted">Enregistrez un nouvel adhérent dans votre base FitLife.</p>
                </div>

                <?php if (isset($conn_error)): ?>
                    <div class="alert alert-warning border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Note: La base de données est hors-ligne. L'enregistrement échouera.
                    </div>
                <?php endif; ?>

                <form action="insert.php" method="POST">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="nom" class="form-label text-muted small fw-bold text-uppercase">Nom</label>
                            <input type="text" class="form-control form-control-lg bg-light border-0" id="nom" name="nom" required placeholder="Ex: Martin">
                        </div>
                        <div class="col-sm-6">
                            <label for="prenom" class="form-label text-muted small fw-bold text-uppercase">Prénom</label>
                            <input type="text" class="form-control form-control-lg bg-light border-0" id="prenom" name="prenom" required placeholder="Ex: Jean">
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label text-muted small fw-bold text-uppercase">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control form-control-lg bg-light border-0" id="email" name="email" required placeholder="jean.martin@email.com">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="sexe" class="form-label text-muted small fw-bold text-uppercase">Sexe</label>
                            <select class="form-select form-select-lg bg-light border-0" id="sexe" name="sexe">
                                <option value="H">Homme</option>
                                <option value="F">Femme</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm py-3 fw-bold" <?php echo isset($conn_error) ? 'disabled' : ''; ?>>
                            Confirmer l'inscription
                        </button>
                        <a href="index.php" class="btn btn-link link-secondary text-decoration-none py-2">
                            Retour à la liste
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
