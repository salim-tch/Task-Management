<?php require_once 'Controleur/UserController.php'; ?>
<?php require_once 'security.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/manage_tasks/">Gestion des Tâches</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/manage_tasks/login">Connexion</a></li>
                    <li class="nav-item"><a class="nav-link" href="/manage_tasks/register">Inscription</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 text-center">
    <?php require_once 'Controleur/UserController.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    

    <?php require_once 'security.php'; ?>

<div class="container mt-5 text-center">
    <?php if (isAuthenticated()): ?>
        <h1 class="display-4">Bienvenue <?php echo htmlspecialchars($_SESSION['utilisateur']['username'] ?? ''); ?> !</h1>
        <p class="lead">Accédez à vos tâches et gérez-les en toute sécurité.</p>
        <a href="/manage_tasks/tasks" class="btn btn-primary">Voir mes tâches</a>
    <?php else: ?>
        <h1 class="display-4">Bienvenue</h1>
        <p class="lead">Connectez-vous pour gérer vos tâches efficacement.</p>
        <a href="/manage_tasks/login" class="btn btn-outline-primary">Connexion</a>
        <a href="/manage_tasks/register" class="btn btn-outline-secondary ms-2">Inscription</a>
    <?php endif; ?>
</div>

</body>
</html>

</body>
</html>
