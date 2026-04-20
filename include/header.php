<?php
// include/header.php
$base_url = file_exists('config') ? '' : '../';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife Admin</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --bs-primary: #3b82f6; /* Modern Blue */
            --bs-body-bg: #f3f4f6; /* Light gray bg */
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bs-body-bg);
        }
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb;
        }
        .navbar-brand {
            color: #111827 !important;
        }
        .nav-link {
            color: #4b5563 !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: var(--bs-primary) !important;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        .badge {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 8px;
        }
        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top py-3 mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="<?php echo $base_url; ?>index.php">
                <i class="bi bi-lightning-charge-fill text-primary me-2"></i> FitAdmin
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo $base_url; ?>index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo $base_url; ?>membres/index.php">Membres</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo $base_url; ?>cours/index.php">Cours</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo $base_url; ?>inscriptions/index.php">Inscriptions</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo $base_url; ?>abonnements/index.php">Abonnements</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container pb-5">
    <?php
    // Système de messages global
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div><strong>Succès !</strong> L\'opération a été réalisée avec succès.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
    if (isset($_GET['error'])) {
        $msg = "Une erreur est survenue.";
        if($_GET['error'] == 'abo_expire') $msg = "L'abonnement du membre est expiré.";
        if($_GET['error'] == 'deja_inscrit') $msg = "Le membre est déjà inscrit à ce cours.";
        if($_GET['error'] == 'cours_complet') $msg = "Ce cours est saturé.";

        echo '<div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div><strong>Erreur !</strong> ' . htmlspecialchars($msg) . '</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
    ?>    
