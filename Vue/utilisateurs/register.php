<?php require 'Vue/Partials/header.php'; ?>
<?php require_once 'security.php'; ?>
<?php displayFlash(); ?>

<h1 class="mb-4">Créer un compte</h1>
<form action="/manage_tasks/register" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
        <label for="mot_de_passe" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
    </div>
    <button type="submit" class="btn btn-primary">S'inscrire</button>
</form>

<?php require 'Vue/Partials/footer.php'; ?>
