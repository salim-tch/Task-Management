<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/manage_tasks/">Gestion des Tâches</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['utilisateur'])): // Si l'utilisateur est connecté ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/manage_tasks/profile">Mon Profil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/manage_tasks/logout">Déconnexion</a>
                        </li>
                    <?php else: // Si l'utilisateur n'est pas connecté ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/manage_tasks/login">Se connecter</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/manage_tasks/register">S'inscrire</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
