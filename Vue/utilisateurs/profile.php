<?php require 'Vue/Partials/header.php'; ?>
<?php require_once 'security.php'; ?>
<?php displayFlash(); ?>

<h1 class="mb-4">Mon Profil</h1>
<p><strong>Nom :</strong> <?= $utilisateur['username']; ?></p>
<p><strong>Email :</strong> <?= $utilisateur['email']; ?></p>
<p><strong>ID :</strong> <?= $utilisateur['id']; ?></p>

<div class="mt-3">
<a href="/manage_tasks/edit_profile/<?= $utilisateur['id']; ?>" class="btn btn-warning">Modifier mon profil</a>
<a href="/manage_tasks/tasks" class="btn btn-primary">Voir mes taches</a>
    
</div>

<?php require "Vue/Partials/footer.php"; ?>


