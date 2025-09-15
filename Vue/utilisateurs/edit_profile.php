<?php require_once 'Vue/Partials/header.php'; ?>
<?php require_once 'security.php'; ?>
<?php displayFlash(); ?>

<?php
if (!isset($user)) {
    echo "<p style='color: red;'>Erreur : utilisateur non trouvé.</p>";
    exit();
}
?>

<h1 class="mb-4">Modifier mon Profil</h1>

<form action="/manage_tasks/edit_profile/<?= $user['id']; ?>" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
    <div class="form-group">
        <label for="username">Nom d'utilisateur :</label>
    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email :</label>
    <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Mot de passe (laisser vide si inchangé) :</label>
        <input type="password" name="password" id="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-success mt-3">Enregistrer</button>
    <a href="/manage_tasks/profile" class="btn btn-secondary mt-3">Annuler</a>
</form>

<?php require_once 'Vue/Partials/footer.php'; ?>
